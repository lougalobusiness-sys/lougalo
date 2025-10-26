<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Tous les utilisateurs authentifiés peuvent créer des paiements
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
            'publication_id' => ['nullable', 'exists:publications,id'],
            'advertisement_id' => ['nullable', 'exists:advertisements,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:mobile_money,bank_transfer,cash'],
            'proof' => ['required', 'file', 'mimes:jpeg,png,jpg,pdf', 'max:10240'],
            'transaction_reference' => ['nullable', 'string', 'max:255'],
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
            'amount.required' => 'Le montant est obligatoire.',
            'amount.numeric' => 'Le montant doit être un nombre.',
            'amount.min' => 'Le montant doit être positif.',
            'payment_method.required' => 'Veuillez sélectionner une méthode de paiement.',
            'payment_method.in' => 'La méthode de paiement sélectionnée est invalide.',
            'proof.required' => 'La preuve de paiement est obligatoire.',
            'proof.file' => 'La preuve de paiement doit être un fichier.',
            'proof.mimes' => 'La preuve de paiement doit être une image (JPEG, PNG, JPG) ou un PDF.',
            'proof.max' => 'La preuve de paiement ne doit pas dépasser 10 Mo.',
            'publication_id.exists' => 'La publication sélectionnée est invalide.',
            'advertisement_id.exists' => 'La publicité sélectionnée est invalide.',
        ];
    }
}
