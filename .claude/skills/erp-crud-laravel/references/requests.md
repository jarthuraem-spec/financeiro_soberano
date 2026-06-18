# Template — FormRequests

## Store{Entidade}Request

```php
<?php

namespace Modules\{Modulo}\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Store{Entidade}Request extends FormRequest
{
    public function authorize(): bool
    {
        // Autorização já feita no controller via Policy
        return true;
    }

    public function rules(): array
    {
        return [
            '{campo_texto}'    => ['required', 'string', 'max:255'],
            '{campo_opcional}' => ['nullable', 'string', 'max:100'],
            '{campo_decimal}'  => ['required', 'numeric', 'min:0', 'max:999999.99'],
            '{campo_date}'     => ['required', 'date', 'after_or_equal:today'],
            '{campo_fk}'       => ['required', 'exists:{tabela_referencia},id'],
            '{campo_enum}'     => ['required', 'in:{valor1},{valor2},{valor3}'],
            '{campo_email}'    => ['required', 'email', 'max:255'],
            '{campo_cpf_cnpj}' => ['required', 'string', 'max:18'],
        ];
    }

    public function messages(): array
    {
        return [
            '{campo}.required' => 'O campo {Label} é obrigatório.',
            '{campo}.max'      => 'O campo {Label} deve ter no máximo {n} caracteres.',
            '{campo}.exists'   => '{Label} não encontrado.',
            '{campo}.in'       => '{Label} deve ser um dos valores válidos.',
        ];
    }

    public function attributes(): array
    {
        return [
            '{campo}' => '{label amigável}',
        ];
    }
}
```

## Update{Entidade}Request

```php
<?php

namespace Modules\{Modulo}\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Update{Entidade}Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Campos iguais ao Store, mas unique ignora o registro atual
            '{campo_unico}' => [
                'required', 'string', 'max:255',
                Rule::unique('{tabela}')->ignore($this->route('{entidade}')),
            ],
            '{campo_texto}' => ['required', 'string', 'max:255'],
            // ...
        ];
    }
}
```

## Regras de FormRequest

- `authorize()` sempre retorna `true` — autorização é responsabilidade da Policy
- Campos `unique` no Update: usar `Rule::unique()->ignore()` para não conflitar com o próprio registro
- Valores monetários: validar como `numeric` — conversão para decimal no Service
- Datas: `after_or_equal:today` para datas futuras, `before_or_equal:today` para passadas
- FKs: sempre `exists:{tabela},id` para garantir integridade
- Nunca validar regra de negócio no FormRequest — só formato e integridade de dados
