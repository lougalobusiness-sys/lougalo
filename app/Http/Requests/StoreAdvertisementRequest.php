<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAdvertisementRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Tous les utilisateurs authentifiés peuvent créer des publicités
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255', 'min:3'],
            'description' => ['required', 'string', 'min:10', 'max:1000'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'advertisement_price_id' => ['required', 'exists:advertisement_prices,id'],
            'logo' => ['required', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'background_value' => ['required', 'string'],
            'icons' => ['nullable', 'array', 'max:5'],
            'icons.*' => ['string', 'max:50'],
            'badges' => ['nullable', 'array', 'max:3'],
            'badges.*' => ['string', 'max:50'],
            'decorative_images' => ['nullable', 'array', 'max:3'],
            'decorative_images.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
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
            'title.required' => 'Le titre de la publicité est obligatoire.',
            'title.min' => 'Le titre doit contenir au moins 3 caractères.',
            'description.required' => 'La description est obligatoire.',
            'description.min' => 'La description doit contenir au moins 10 caractères.',
            'website_url.url' => 'L\'URL du site web doit être valide.',
            'advertisement_price_id.required' => 'Veuillez sélectionner une formule de publicité.',
            'advertisement_price_id.exists' => 'La formule sélectionnée est invalide.',
            'logo.required' => 'Le logo est obligatoire.',
            'logo.image' => 'Le logo doit être une image.',
            'logo.max' => 'Le logo ne doit pas dépasser 2 Mo.',
            'background_value.required' => 'Veuillez choisir un arrière-plan.',
            'icons.max' => 'Vous ne pouvez ajouter que 5 icônes maximum.',
            'badges.max' => 'Vous ne pouvez ajouter que 3 badges maximum.',
            'decorative_images.max' => 'Vous ne pouvez ajouter que 3 images décoratives maximum.',
            'decorative_images.*.max' => 'Chaque image décorative ne doit pas dépasser 2 Mo.',
        ];
    }
}
