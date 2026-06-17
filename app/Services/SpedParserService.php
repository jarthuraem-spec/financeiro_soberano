<?php

namespace App\Services;

class SpedParserService
{
    /**
     * Lê as primeiras linhas de um arquivo SPED/MANAD e extrai os dados do cabeçalho.
     * Retorna array com: tipo, cnpj, nome_empresa, periodo_inicio, periodo_fim, versao, total_linhas, cabecalho.
     */
    public function parse(string $caminhoAbsoluto): array
    {
        if (!file_exists($caminhoAbsoluto)) {
            return $this->erro('Arquivo não encontrado.');
        }

        $handle = fopen($caminhoAbsoluto, 'r');
        if (!$handle) {
            return $this->erro('Não foi possível abrir o arquivo.');
        }

        $linhas       = 0;
        $primeiraLinha = null;
        $segundaLinha  = null;

        while (!feof($handle)) {
            $linha = fgets($handle);
            if ($linha === false) break;
            $linha = trim($linha);
            if ($linha === '') continue;
            $linhas++;
            if ($linhas === 1) $primeiraLinha = $linha;
            if ($linhas === 2) $segundaLinha  = $linha;
        }
        fclose($handle);

        if ($primeiraLinha === null) {
            return $this->erro('Arquivo vazio.');
        }

        // Detecta o formato pelo primeiro caractere / delimitador
        if ($primeiraLinha[0] === '|' || substr_count($primeiraLinha, '|') > 3) {
            return $this->parseSped($primeiraLinha, $linhas);
        }

        // Tenta formato MANAD (pipe sem | inicial, ou espaço fixo)
        if (substr_count($primeiraLinha, '|') > 0) {
            return $this->parseManad($primeiraLinha, $segundaLinha, $linhas);
        }

        return $this->erro('Formato não reconhecido. Esperado SPED (|0000|) ou MANAD.');
    }

    // ─────────────────────────────────────────────────────────────────────────
    // SPED: |0000|COD_VER|COD_FIN|DT_INI|DT_FIN|NOME|CNPJ|CPF|UF|IE|...
    // ─────────────────────────────────────────────────────────────────────────
    private function parseSped(string $linha, int $totalLinhas): array
    {
        // Remove | inicial e final
        $linha = trim($linha, '|');
        $campos = explode('|', $linha);

        if (count($campos) < 2 || $campos[0] !== '0000') {
            return $this->erro('Registro 0000 não encontrado na primeira linha do arquivo SPED.');
        }

        // Layout do 0000 varia ligeiramente entre SPED modules.
        // Índices padrão (maioria dos leiautes):
        // 0=REG 1=COD_VER 2=COD_FIN 3=DT_INI 4=DT_FIN 5=NOME 6=CNPJ 7=CPF
        $codVer   = $campos[1] ?? '';
        $dtIni    = $campos[3] ?? '';
        $dtFim    = $campos[4] ?? '';
        $nome     = $campos[5] ?? '';
        $cnpj     = $campos[6] ?? '';

        $tipo = $this->detectarTipoSped($codVer);

        return [
            'ok'             => true,
            'tipo'           => $tipo,
            'versao_leiaute' => $codVer,
            'cnpj'           => $this->formatarCnpj($cnpj),
            'nome_empresa'   => $nome,
            'periodo_inicio' => $this->parseDateDdmmaaaa($dtIni),
            'periodo_fim'    => $this->parseDateDdmmaaaa($dtFim),
            'total_linhas'   => $totalLinhas,
            'cabecalho'      => $campos,
            'mensagem'       => null,
        ];
    }

    // ─────────────────────────────────────────────────────────────────────────
    // MANAD: formato da Secretaria de Inspeção do Trabalho / INSS
    // Linha 1 geralmente: IDENTIFICACAO DO ARQUIVO|...
    // Linha HEA: HEA|CNPJ|NOME|PERIODO...
    // ─────────────────────────────────────────────────────────────────────────
    private function parseManad(string $linha1, ?string $linha2, int $totalLinhas): array
    {
        // Tenta primeiro com pipe
        $campos = explode('|', trim($linha1, '|'));
        $tipo   = 'MANAD';

        $cnpj    = '';
        $nome    = '';
        $dtIni   = '';
        $dtFim   = '';
        $versao  = '';

        // Formato comum do MANAD: primeiro campo = tipo de registro
        $reg = strtoupper(trim($campos[0]));

        if ($reg === 'HEA' || $reg === '0000') {
            // HEA|CNPJ|NOME|INICIO|FIM|VERSAO
            $cnpj   = $campos[1] ?? '';
            $nome   = $campos[2] ?? '';
            $dtIni  = $campos[3] ?? '';
            $dtFim  = $campos[4] ?? '';
            $versao = $campos[5] ?? '';
        } elseif (count($campos) >= 3) {
            // Tenta heurística: procura campo com 14 dígitos (CNPJ)
            foreach ($campos as $c) {
                $c = preg_replace('/\D/', '', $c);
                if (strlen($c) === 14) { $cnpj = $c; break; }
            }
            $nome = $campos[1] ?? '';
        }

        return [
            'ok'             => true,
            'tipo'           => $tipo,
            'versao_leiaute' => $versao,
            'cnpj'           => $this->formatarCnpj($cnpj),
            'nome_empresa'   => $nome,
            'periodo_inicio' => $this->parseDateFlexivel($dtIni),
            'periodo_fim'    => $this->parseDateFlexivel($dtFim),
            'total_linhas'   => $totalLinhas,
            'cabecalho'      => $campos,
            'mensagem'       => null,
        ];
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────────────────────────────────────

    private function detectarTipoSped(string $codVer): string
    {
        $v = strtoupper($codVer);
        // A versão do leiaute costuma conter sigla do módulo
        if (strpos($v, 'ECD') !== false)                                              return 'ECD';
        if (strpos($v, 'ECF') !== false)                                              return 'ECF';
        if (strpos($v, 'REINF') !== false)                                            return 'EFD_REINF';
        if (strpos($v, 'PIS') !== false || strpos($v, 'COFINS') !== false || strpos($v, 'CONTRIB') !== false) return 'EFD_PIS_COFINS';
        if (strpos($v, 'ICMS') !== false || strpos($v, 'IPI') !== false)             return 'EFD_ICMS_IPI';
        if (strpos($v, 'ESOCIAL') !== false)                                          return 'ESOCIAL';
        if (strpos($v, 'MANAD') !== false)                                            return 'MANAD';
        // Número de versão numérico puro → tenta pelo número de campos do 0000
        return 'ECD'; // padrão mais comum
    }

    private function parseDateDdmmaaaa(string $val): ?string
    {
        $val = trim($val);
        if (strlen($val) === 8 && is_numeric($val)) {
            // DDMMAAAA
            $d = substr($val, 0, 2);
            $m = substr($val, 2, 2);
            $a = substr($val, 4, 4);
            return "{$a}-{$m}-{$d}";
        }
        return null;
    }

    private function parseDateFlexivel(string $val): ?string
    {
        $val = trim($val);
        if ($val === '') return null;

        // DDMMAAAA
        if (strlen($val) === 8 && is_numeric($val)) {
            return $this->parseDateDdmmaaaa($val);
        }

        // AAAAMM ou MMAAAA (competência mensal)
        if (strlen($val) === 6 && is_numeric($val)) {
            $a = substr($val, 0, 4);
            $m = substr($val, 4, 2);
            if ((int)$a > 1900) return "{$a}-{$m}-01";
            $m = substr($val, 0, 2);
            $a = substr($val, 2, 4);
            return "{$a}-{$m}-01";
        }

        // Tenta strtotime
        $ts = strtotime($val);
        if ($ts !== false) return date('Y-m-d', $ts);

        return null;
    }

    private function formatarCnpj(string $cnpj): string
    {
        $cnpj = preg_replace('/\D/', '', $cnpj);
        if (strlen($cnpj) === 14) {
            return substr($cnpj, 0, 2) . '.' .
                   substr($cnpj, 2, 3) . '.' .
                   substr($cnpj, 5, 3) . '/' .
                   substr($cnpj, 8, 4) . '-' .
                   substr($cnpj, 12, 2);
        }
        return $cnpj;
    }

    private function erro(string $msg): array
    {
        return [
            'ok'             => false,
            'tipo'           => 'OUTRO',
            'versao_leiaute' => null,
            'cnpj'           => null,
            'nome_empresa'   => null,
            'periodo_inicio' => null,
            'periodo_fim'    => null,
            'total_linhas'   => 0,
            'cabecalho'      => [],
            'mensagem'       => $msg,
        ];
    }
}
