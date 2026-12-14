<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\SkuIndustrialRule;
use Illuminate\Foundation\Http\FormRequest;

final class StoreProdutoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Higieniza o SKU antes das regras (tira espacos e deixa maiusculo).
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('sku')) {
            $this->merge([
                'sku' => strtoupper(trim((string) $this->input('sku'))),
            ]);
        }
    }

    /**
     * Regras de validacao para cadastro de produto.
     */
    public function rules(): array
    {
        return [
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'sku' => ['required', 'string', 'max:20', 'unique:produtos,sku', new SkuIndustrialRule()],
            'nome' => ['required', 'string', 'min:3', 'max:150'],
            'preco' => ['required', 'numeric', 'gt:0'],
            'estoque' => ['required', 'integer', 'min:0'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * Mensagens personalizadas em portugues.
     */
    public function messages(): array
    {
        return [
            'categoria_id.required' => 'Selecione uma categoria para o produto.',
            'categoria_id.exists' => 'A categoria selecionada não é válida.',
            'sku.required' => 'O código SKU é obrigatório.',
            'sku.unique' => 'Este código SKU já está cadastrado no catálogo.',
            'nome.required' => 'O nome do produto é obrigatório.',
            'nome.min' => 'O nome do produto deve ter pelo menos :min caracteres.',
            'preco.required' => 'Informe o preço unitário do produto.',
            'preco.gt' => 'O preço do produto deve ser estritamente maior que zero.',
            'estoque.required' => 'Informe a quantidade inicial em estoque.',
            'estoque.min' => 'O estoque não pode ser negativo.',
            'imagem.image' => 'O arquivo enviado deve ser uma imagem válida.',
            'imagem.mimes' => 'A imagem deve estar no formato JPG, JPEG, PNG ou WEBP.',
            'imagem.max' => 'A imagem não pode ultrapassar 2MB.',
        ];
    }
}
