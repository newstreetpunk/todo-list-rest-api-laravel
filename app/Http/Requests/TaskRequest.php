<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    // Этот метод позволяет нам преобразовать входящие данные перед их валидацией. В данном случае, если поле 'status' присутствует, мы конвертируем его значение в булев тип. Это полезно, если клиент отправляет строковые значения 'true' или 'false', которые мы хотим интерпретировать как булевы значения.
    protected function prepareForValidation()
    {
        if ($this->has('status')) {
            $this->merge([
                'status' => filter_var($this->status, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
            ]);
        }
    }

    // Если в headers не указано Accept: application/json, Laravel по умолчанию будет возвращать JSON, а не перенаправлять на страницу с ошибкой. Этот метод гарантирует, что мы всегда получаем JSON-ответ при ошибке валидации.
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'message' => 'Validation failed',
            'errors'  => $validator->errors(),
        ], 422));
    }

    public function rules(): array
    {
        $titleRules = ['string', 'max:255'];

        if ($this->isMethod('post') || $this->isMethod('put')) {
            array_unshift($titleRules, 'required');
        } else {
            array_unshift($titleRules, 'sometimes');
        }

        return [
            'title' => $titleRules,
            'description' => ['nullable', 'string'],
            'status' => ['sometimes', 'boolean'],
        ];
    }
}
