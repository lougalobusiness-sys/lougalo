<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePublicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $publication = $this->route('publication');
        
        // Admin et gestionnaire peuvent modifier toutes les publications
        if ($this->user()->isAdmin() || $this->user()->isGestionnaire()) {
            return true;
        }
        
        // Vendeur peut modifier seulement ses propres publications
        if ($this->user()->isVendeur()) {
            return $publication->user_id === $this->user()->id;
        }
        
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255', 'min:5'],
            'description' => ['sometimes', 'required', 'string', 'min:20', 'max:5000'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0', 'max:999999999'],
            'category_id' => ['sometimes', 'required', 'exists:categories,id'],
            'subcategory_id' => ['sometimes', 'required', 'exists:subcategories,id'],
            'condition' => ['sometimes', 'required', 'in:new,used,refurbished'],
            'location' => ['sometimes', 'required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'whatsapp' => ['nullable', 'string', 'max:20'],
            'images' => ['sometimes', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ];
    }

    /**
     * Get custom messages for validation errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Le titre est obligatoire.',
            'title.min' => 'Le titre doit contenir au moins 5 caractères.',
            'description.min' => 'La description doit contenir au moins 20 caractères.',
            'price.numeric' => 'Le prix doit être un nombre.',
            'category_id.exists' => 'La catégorie sélectionnée est invalide.',
            'subcategory_id.exists' => 'La sous-catégorie sélectionnée est invalide.',
            'images.max' => 'Vous ne pouvez télécharger que 5 images maximum.',
            'images.*.max' => 'Chaque image ne doit pas dépasser 5 Mo.',
        ];
    }
}
