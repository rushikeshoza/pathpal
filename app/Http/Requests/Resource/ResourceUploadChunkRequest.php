<?php declare(strict_types=1);

namespace App\Http\Requests\Resource;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;

class ResourceUploadChunkRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'upload_id' => ['required', 'string', 'max:100'],
            'chunk_index' => ['required', 'integer', 'min:0'],
            'total_chunks' => ['required', 'integer', 'min:1'],
            'target' => ['required', 'in:image,audio,pdf'],
            'original_name' => ['required', 'string', 'max:255'],
            'chunk' => ['required', 'file', 'max:5120'],
        ];
    }

    /**
     * @param Validator $validator
     * @return void
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => $this->firstValidationMessage($validator),
                'errors' => $validator->errors()->toArray(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY)
        );
    }

    /**
     * @param Validator $validator
     * @return string
     */
    private function firstValidationMessage(Validator $validator): string
    {
        $errors = $validator->errors();
        $first = $errors->first();
        if ($first !== '') {
            return $first;
        }

        foreach ($errors->all() as $msg) {
            if ($msg !== '') {
                return $msg;
            }
        }

        return trans('resources.validation.chunk_validation_generic');
    }
}
