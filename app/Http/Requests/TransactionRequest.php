<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Symfony\Component\HttpFoundation\Response;

class TransactionRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "amount" => [
                "required",
                "string",
                "regex:/^(?:0|[1-9][0-9]{0,15})(?:\.[0-9]{1,2})?$/",
                "gt:0",
            ],
        ];
    }

    public function messages(): array
    {
        return [
            "amount.required" => "Amount is required.",
            "amount.string" => "Amount must be a decimal string.",
            "amount.regex" =>
                "Amount must be a valid decimal with a maximum of 2 decimal places.",
            "amount.gt" => "Amount must be greater than zero.",
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json(
                [
                    "success" => false,
                    "code" => Response::HTTP_UNPROCESSABLE_ENTITY,
                    "message" => "Validation failed.",
                    "errors" => $validator->errors(),
                ],
                Response::HTTP_UNPROCESSABLE_ENTITY,
            ),
        );
    }
}
