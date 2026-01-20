<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WithdrawWalletRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'wallet_id'   => 'required|exists:wallets,id',
            'amount'      => 'required|numeric|min:1',
            'description' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'wallet_id.required' => 'Wallet ID is required',
            'wallet_id.exists'   => 'Wallet does not exist',
            'amount.required'    => 'Amount is required',
            'amount.numeric'     => 'Amount must be a number',
            'amount.min'         => 'Amount must be at least 1',
            'description.string' => 'Description must be text',
            'description.max'    => 'Description is too long',
        ];
    }
}
