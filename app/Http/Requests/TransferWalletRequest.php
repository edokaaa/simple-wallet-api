<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransferWalletRequest extends FormRequest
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
            'sender_wallet_id'   => 'required|exists:wallets,id',
            'receiver_wallet_id' => 'required|exists:wallets,id|different:sender_wallet_id',
            'amount'             => 'required|numeric|min:1',
            'description'        => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'sender_wallet_id.required'   => 'Sender wallet ID is required',
            'sender_wallet_id.exists'     => 'Sender wallet does not exist',
            'receiver_wallet_id.required' => 'Receiver wallet ID is required',
            'receiver_wallet_id.exists'   => 'Receiver wallet does not exist',
            'receiver_wallet_id.different'=> 'Sender and receiver wallets must be different',
            'amount.required'             => 'Amount is required',
            'amount.numeric'              => 'Amount must be a number',
            'amount.min'                  => 'Amount must be at least 1',
            'description.string'          => 'Description must be text',
            'description.max'             => 'Description is too long',
        ];
    }
}
