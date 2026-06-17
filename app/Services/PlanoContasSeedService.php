<?php

namespace App\Services;

use App\Models\PlanoContas;
use Illuminate\Support\Facades\DB;

class PlanoContasSeedService
{
    public function importar(int $teamId): void
    {
        DB::transaction(function () use ($teamId) {
            $mapa = [];

            foreach ($this->estrutura() as $item) {
                $parentId = isset($item['pai']) ? ($mapa[$item['pai']] ?? null) : null;
                $nivel    = $parentId ? (PlanoContas::find($parentId)->nivel + 1) : 1;

                $conta = PlanoContas::create([
                    'team_id'          => $teamId,
                    'parent_id'        => $parentId,
                    'codigo'           => $item['codigo'],
                    'nome'             => $item['nome'],
                    'tipo'             => $item['tipo'],
                    'natureza'         => PlanoContas::$naturezaPorTipo[$item['tipo']],
                    'nivel'            => $nivel,
                    'aceita_lancamento'=> $item['aceita'] ?? false,
                    'ativo'            => true,
                ]);

                $mapa[$item['codigo']] = $conta->id;
            }
        });
    }

    private function estrutura(): array
    {
        return [
            // ── 1 ATIVO ──────────────────────────────────────────────────────
            ['codigo' => '1',       'nome' => 'ATIVO',                              'tipo' => 'ATIVO'],
            ['codigo' => '1.1',     'nome' => 'ATIVO CIRCULANTE',                   'tipo' => 'ATIVO', 'pai' => '1'],
            ['codigo' => '1.1.1',   'nome' => 'Caixa e Equivalentes de Caixa',      'tipo' => 'ATIVO', 'pai' => '1.1'],
            ['codigo' => '1.1.1.1', 'nome' => 'Caixa Geral',                        'tipo' => 'ATIVO', 'pai' => '1.1.1', 'aceita' => true],
            ['codigo' => '1.1.1.2', 'nome' => 'Banco Conta Movimento',              'tipo' => 'ATIVO', 'pai' => '1.1.1', 'aceita' => true],
            ['codigo' => '1.1.1.3', 'nome' => 'Aplicações Financeiras',             'tipo' => 'ATIVO', 'pai' => '1.1.1', 'aceita' => true],
            ['codigo' => '1.1.2',   'nome' => 'Contas a Receber',                   'tipo' => 'ATIVO', 'pai' => '1.1'],
            ['codigo' => '1.1.2.1', 'nome' => 'Clientes — Duplicatas a Receber',    'tipo' => 'ATIVO', 'pai' => '1.1.2', 'aceita' => true],
            ['codigo' => '1.1.2.2', 'nome' => 'Adiantamentos a Clientes',           'tipo' => 'ATIVO', 'pai' => '1.1.2', 'aceita' => true],
            ['codigo' => '1.1.3',   'nome' => 'Estoques',                           'tipo' => 'ATIVO', 'pai' => '1.1'],
            ['codigo' => '1.1.3.1', 'nome' => 'Estoque de Mercadorias',             'tipo' => 'ATIVO', 'pai' => '1.1.3', 'aceita' => true],
            ['codigo' => '1.1.3.2', 'nome' => 'Estoque de Matéria-Prima',           'tipo' => 'ATIVO', 'pai' => '1.1.3', 'aceita' => true],
            ['codigo' => '1.1.4',   'nome' => 'Outros Créditos Circulantes',        'tipo' => 'ATIVO', 'pai' => '1.1'],
            ['codigo' => '1.1.4.1', 'nome' => 'Impostos a Recuperar',               'tipo' => 'ATIVO', 'pai' => '1.1.4', 'aceita' => true],
            ['codigo' => '1.1.4.2', 'nome' => 'Adiantamentos a Fornecedores',       'tipo' => 'ATIVO', 'pai' => '1.1.4', 'aceita' => true],
            ['codigo' => '1.2',     'nome' => 'ATIVO NÃO CIRCULANTE',               'tipo' => 'ATIVO', 'pai' => '1'],
            ['codigo' => '1.2.1',   'nome' => 'Realizável a Longo Prazo',           'tipo' => 'ATIVO', 'pai' => '1.2'],
            ['codigo' => '1.2.1.1', 'nome' => 'Títulos a Receber — Longo Prazo',   'tipo' => 'ATIVO', 'pai' => '1.2.1', 'aceita' => true],
            ['codigo' => '1.2.2',   'nome' => 'Investimentos',                      'tipo' => 'ATIVO', 'pai' => '1.2'],
            ['codigo' => '1.2.2.1', 'nome' => 'Participações em Coligadas',         'tipo' => 'ATIVO', 'pai' => '1.2.2', 'aceita' => true],
            ['codigo' => '1.2.3',   'nome' => 'Imobilizado',                        'tipo' => 'ATIVO', 'pai' => '1.2'],
            ['codigo' => '1.2.3.1', 'nome' => 'Máquinas e Equipamentos',            'tipo' => 'ATIVO', 'pai' => '1.2.3', 'aceita' => true],
            ['codigo' => '1.2.3.2', 'nome' => 'Veículos',                           'tipo' => 'ATIVO', 'pai' => '1.2.3', 'aceita' => true],
            ['codigo' => '1.2.3.3', 'nome' => 'Móveis e Utensílios',                'tipo' => 'ATIVO', 'pai' => '1.2.3', 'aceita' => true],
            ['codigo' => '1.2.3.4', 'nome' => 'Imóveis',                            'tipo' => 'ATIVO', 'pai' => '1.2.3', 'aceita' => true],
            ['codigo' => '1.2.3.5', 'nome' => 'Depreciação Acumulada',              'tipo' => 'ATIVO', 'pai' => '1.2.3', 'aceita' => true],
            ['codigo' => '1.2.4',   'nome' => 'Intangível',                         'tipo' => 'ATIVO', 'pai' => '1.2'],
            ['codigo' => '1.2.4.1', 'nome' => 'Software e Licenças',                'tipo' => 'ATIVO', 'pai' => '1.2.4', 'aceita' => true],
            ['codigo' => '1.2.4.2', 'nome' => 'Marcas e Patentes',                  'tipo' => 'ATIVO', 'pai' => '1.2.4', 'aceita' => true],

            // ── 2 PASSIVO ────────────────────────────────────────────────────
            ['codigo' => '2',       'nome' => 'PASSIVO',                             'tipo' => 'PASSIVO'],
            ['codigo' => '2.1',     'nome' => 'PASSIVO CIRCULANTE',                  'tipo' => 'PASSIVO', 'pai' => '2'],
            ['codigo' => '2.1.1',   'nome' => 'Fornecedores',                        'tipo' => 'PASSIVO', 'pai' => '2.1'],
            ['codigo' => '2.1.1.1', 'nome' => 'Fornecedores Nacionais',              'tipo' => 'PASSIVO', 'pai' => '2.1.1', 'aceita' => true],
            ['codigo' => '2.1.2',   'nome' => 'Obrigações Fiscais',                  'tipo' => 'PASSIVO', 'pai' => '2.1'],
            ['codigo' => '2.1.2.1', 'nome' => 'ICMS a Recolher',                     'tipo' => 'PASSIVO', 'pai' => '2.1.2', 'aceita' => true],
            ['codigo' => '2.1.2.2', 'nome' => 'PIS a Recolher',                      'tipo' => 'PASSIVO', 'pai' => '2.1.2', 'aceita' => true],
            ['codigo' => '2.1.2.3', 'nome' => 'COFINS a Recolher',                   'tipo' => 'PASSIVO', 'pai' => '2.1.2', 'aceita' => true],
            ['codigo' => '2.1.2.4', 'nome' => 'ISS a Recolher',                      'tipo' => 'PASSIVO', 'pai' => '2.1.2', 'aceita' => true],
            ['codigo' => '2.1.2.5', 'nome' => 'IRPJ a Recolher',                     'tipo' => 'PASSIVO', 'pai' => '2.1.2', 'aceita' => true],
            ['codigo' => '2.1.2.6', 'nome' => 'CSLL a Recolher',                     'tipo' => 'PASSIVO', 'pai' => '2.1.2', 'aceita' => true],
            ['codigo' => '2.1.3',   'nome' => 'Obrigações Trabalhistas',              'tipo' => 'PASSIVO', 'pai' => '2.1'],
            ['codigo' => '2.1.3.1', 'nome' => 'Salários a Pagar',                    'tipo' => 'PASSIVO', 'pai' => '2.1.3', 'aceita' => true],
            ['codigo' => '2.1.3.2', 'nome' => 'INSS a Recolher',                     'tipo' => 'PASSIVO', 'pai' => '2.1.3', 'aceita' => true],
            ['codigo' => '2.1.3.3', 'nome' => 'FGTS a Recolher',                     'tipo' => 'PASSIVO', 'pai' => '2.1.3', 'aceita' => true],
            ['codigo' => '2.1.3.4', 'nome' => 'Férias e 13º Salário a Pagar',        'tipo' => 'PASSIVO', 'pai' => '2.1.3', 'aceita' => true],
            ['codigo' => '2.1.4',   'nome' => 'Empréstimos e Financiamentos CP',     'tipo' => 'PASSIVO', 'pai' => '2.1'],
            ['codigo' => '2.1.4.1', 'nome' => 'Empréstimos Bancários — CP',          'tipo' => 'PASSIVO', 'pai' => '2.1.4', 'aceita' => true],
            ['codigo' => '2.2',     'nome' => 'PASSIVO NÃO CIRCULANTE',              'tipo' => 'PASSIVO', 'pai' => '2'],
            ['codigo' => '2.2.1',   'nome' => 'Empréstimos e Financiamentos LP',     'tipo' => 'PASSIVO', 'pai' => '2.2'],
            ['codigo' => '2.2.1.1', 'nome' => 'Empréstimos Bancários — LP',          'tipo' => 'PASSIVO', 'pai' => '2.2.1', 'aceita' => true],

            // ── 3 PATRIMÔNIO LÍQUIDO ──────────────────────────────────────────
            ['codigo' => '3',       'nome' => 'PATRIMÔNIO LÍQUIDO',                  'tipo' => 'PATRIMONIO'],
            ['codigo' => '3.1',     'nome' => 'Capital Social',                      'tipo' => 'PATRIMONIO', 'pai' => '3'],
            ['codigo' => '3.1.1',   'nome' => 'Capital Subscrito',                   'tipo' => 'PATRIMONIO', 'pai' => '3.1', 'aceita' => true],
            ['codigo' => '3.2',     'nome' => 'Reservas',                            'tipo' => 'PATRIMONIO', 'pai' => '3'],
            ['codigo' => '3.2.1',   'nome' => 'Reserva Legal',                       'tipo' => 'PATRIMONIO', 'pai' => '3.2', 'aceita' => true],
            ['codigo' => '3.2.2',   'nome' => 'Lucros/Prejuízos Acumulados',         'tipo' => 'PATRIMONIO', 'pai' => '3.2', 'aceita' => true],

            // ── 4 RECEITA ─────────────────────────────────────────────────────
            ['codigo' => '4',       'nome' => 'RECEITA',                             'tipo' => 'RECEITA'],
            ['codigo' => '4.1',     'nome' => 'Receita Operacional Bruta',           'tipo' => 'RECEITA', 'pai' => '4'],
            ['codigo' => '4.1.1',   'nome' => 'Venda de Mercadorias',                'tipo' => 'RECEITA', 'pai' => '4.1', 'aceita' => true],
            ['codigo' => '4.1.2',   'nome' => 'Prestação de Serviços',               'tipo' => 'RECEITA', 'pai' => '4.1', 'aceita' => true],
            ['codigo' => '4.2',     'nome' => 'Deduções da Receita',                 'tipo' => 'RECEITA', 'pai' => '4'],
            ['codigo' => '4.2.1',   'nome' => 'Devoluções de Vendas',                'tipo' => 'RECEITA', 'pai' => '4.2', 'aceita' => true],
            ['codigo' => '4.2.2',   'nome' => 'Impostos sobre Vendas',               'tipo' => 'RECEITA', 'pai' => '4.2', 'aceita' => true],
            ['codigo' => '4.3',     'nome' => 'Receitas Financeiras',                'tipo' => 'RECEITA', 'pai' => '4'],
            ['codigo' => '4.3.1',   'nome' => 'Juros Ativos',                        'tipo' => 'RECEITA', 'pai' => '4.3', 'aceita' => true],
            ['codigo' => '4.3.2',   'nome' => 'Descontos Obtidos',                   'tipo' => 'RECEITA', 'pai' => '4.3', 'aceita' => true],
            ['codigo' => '4.4',     'nome' => 'Outras Receitas',                     'tipo' => 'RECEITA', 'pai' => '4'],
            ['codigo' => '4.4.1',   'nome' => 'Receitas Não Operacionais',           'tipo' => 'RECEITA', 'pai' => '4.4', 'aceita' => true],

            // ── 5 CUSTO ──────────────────────────────────────────────────────
            ['codigo' => '5',       'nome' => 'CUSTO',                               'tipo' => 'CUSTO'],
            ['codigo' => '5.1',     'nome' => 'Custo das Mercadorias Vendidas',      'tipo' => 'CUSTO', 'pai' => '5'],
            ['codigo' => '5.1.1',   'nome' => 'CMV — Mercadorias',                  'tipo' => 'CUSTO', 'pai' => '5.1', 'aceita' => true],
            ['codigo' => '5.2',     'nome' => 'Custo dos Serviços Prestados',        'tipo' => 'CUSTO', 'pai' => '5'],
            ['codigo' => '5.2.1',   'nome' => 'Mão de Obra Direta',                 'tipo' => 'CUSTO', 'pai' => '5.2', 'aceita' => true],
            ['codigo' => '5.2.2',   'nome' => 'Materiais Diretos',                  'tipo' => 'CUSTO', 'pai' => '5.2', 'aceita' => true],

            // ── 6 DESPESA ────────────────────────────────────────────────────
            ['codigo' => '6',       'nome' => 'DESPESA',                             'tipo' => 'DESPESA'],
            ['codigo' => '6.1',     'nome' => 'Despesas com Pessoal',                'tipo' => 'DESPESA', 'pai' => '6'],
            ['codigo' => '6.1.1',   'nome' => 'Salários e Ordenados',               'tipo' => 'DESPESA', 'pai' => '6.1', 'aceita' => true],
            ['codigo' => '6.1.2',   'nome' => 'Encargos Sociais',                   'tipo' => 'DESPESA', 'pai' => '6.1', 'aceita' => true],
            ['codigo' => '6.1.3',   'nome' => 'Vale-Transporte',                    'tipo' => 'DESPESA', 'pai' => '6.1', 'aceita' => true],
            ['codigo' => '6.1.4',   'nome' => 'Vale-Refeição',                      'tipo' => 'DESPESA', 'pai' => '6.1', 'aceita' => true],
            ['codigo' => '6.2',     'nome' => 'Despesas Administrativas',            'tipo' => 'DESPESA', 'pai' => '6'],
            ['codigo' => '6.2.1',   'nome' => 'Aluguel',                            'tipo' => 'DESPESA', 'pai' => '6.2', 'aceita' => true],
            ['codigo' => '6.2.2',   'nome' => 'Energia Elétrica',                   'tipo' => 'DESPESA', 'pai' => '6.2', 'aceita' => true],
            ['codigo' => '6.2.3',   'nome' => 'Telefone e Internet',                'tipo' => 'DESPESA', 'pai' => '6.2', 'aceita' => true],
            ['codigo' => '6.2.4',   'nome' => 'Material de Escritório',             'tipo' => 'DESPESA', 'pai' => '6.2', 'aceita' => true],
            ['codigo' => '6.2.5',   'nome' => 'Serviços de Terceiros',              'tipo' => 'DESPESA', 'pai' => '6.2', 'aceita' => true],
            ['codigo' => '6.2.6',   'nome' => 'Depreciação e Amortização',          'tipo' => 'DESPESA', 'pai' => '6.2', 'aceita' => true],
            ['codigo' => '6.3',     'nome' => 'Despesas Comerciais',                'tipo' => 'DESPESA', 'pai' => '6'],
            ['codigo' => '6.3.1',   'nome' => 'Marketing e Publicidade',            'tipo' => 'DESPESA', 'pai' => '6.3', 'aceita' => true],
            ['codigo' => '6.3.2',   'nome' => 'Frete sobre Vendas',                 'tipo' => 'DESPESA', 'pai' => '6.3', 'aceita' => true],
            ['codigo' => '6.3.3',   'nome' => 'Comissões sobre Vendas',             'tipo' => 'DESPESA', 'pai' => '6.3', 'aceita' => true],
            ['codigo' => '6.4',     'nome' => 'Despesas Financeiras',               'tipo' => 'DESPESA', 'pai' => '6'],
            ['codigo' => '6.4.1',   'nome' => 'Juros Passivos',                     'tipo' => 'DESPESA', 'pai' => '6.4', 'aceita' => true],
            ['codigo' => '6.4.2',   'nome' => 'Tarifas e IOF Bancários',            'tipo' => 'DESPESA', 'pai' => '6.4', 'aceita' => true],
            ['codigo' => '6.4.3',   'nome' => 'Variação Cambial Passiva',           'tipo' => 'DESPESA', 'pai' => '6.4', 'aceita' => true],
            ['codigo' => '6.5',     'nome' => 'Outras Despesas',                    'tipo' => 'DESPESA', 'pai' => '6'],
            ['codigo' => '6.5.1',   'nome' => 'Despesas Não Operacionais',          'tipo' => 'DESPESA', 'pai' => '6.5', 'aceita' => true],
        ];
    }
}
