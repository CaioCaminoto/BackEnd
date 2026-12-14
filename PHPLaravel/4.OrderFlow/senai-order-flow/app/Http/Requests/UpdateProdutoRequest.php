<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\SkuIndustrialRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateProdutoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('sku')) {
            $this->merge([
                'sku' => strtoupper(trim((string) $this->input('sku'))),
            ]);
        }
    }

    public function rules(): array
    {
        $produto = $this->route('produto');

        return [
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'sku' => [
                'required',
                'string',
                'max:20',
                // ignora o proprio produto, senao nao da pra salvar sem mudar o SKU
                Rule::unique('produtos', 'sku')->ignore($produto),
                new SkuIndustrialRule(),
            ],
            'nome' => ['required', 'string', 'min:3', 'max:150'],
            'preco' => ['required', 'numeric', 'gt:0'],
            'estoque' => ['required', 'integer', 'min:0'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return (new StoreProdutoRequest())->messages();
    }
}
