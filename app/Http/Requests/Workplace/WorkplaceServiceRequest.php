<?php declare(strict_types=1);

namespace App\Http\Requests\Workplace;

use App\Enums\WorkplaceServiceTypeEnum;
use App\Support\Workplace\WorkplaceServiceContentBodyLinkRule;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class WorkplaceServiceRequest extends FormRequest
{
    private const MAX_SAFE_CSV_KB = 10240;
    private const CONTENT_BODY_MAX = 3000;
    private const REQUIRED_IF_SERVICE_TYPE = 'required_if:service_type,';

    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    /**
     * Drop fields that do not apply to the selected service type so hidden inputs cannot trigger wrong errors.
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        if ($this->input('service_type') !== WorkplaceServiceTypeEnum::URL->value) {
            $this->merge(['service_url' => null]);
        }

        if ($this->input('service_type') !== WorkplaceServiceTypeEnum::CONTENT->value) {
            $this->merge(['content_body' => null]);
        }
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
                'regex:/^(?=.*[A-Za-z0-9])[A-Za-z0-9 ]+$/',
                $this->uniqueTitleRule(),
            ],
            'service_type' => [
                'required',
                'string',
                Rule::in(WorkplaceServiceTypeEnum::values()),
            ],
            'service_url' => [
                'nullable',
                'max:2000',
                self::REQUIRED_IF_SERVICE_TYPE . WorkplaceServiceTypeEnum::URL->value,
                Rule::when(
                    $this->input('service_type') === WorkplaceServiceTypeEnum::URL->value,
                    ['url']
                ),
            ],
            'content_body' => [
                'nullable',
                'string',
                'max:' . self::CONTENT_BODY_MAX,
                self::REQUIRED_IF_SERVICE_TYPE . WorkplaceServiceTypeEnum::CONTENT->value,
                Rule::when(
                    $this->input('service_type') === WorkplaceServiceTypeEnum::CONTENT->value,
                    [$this->contentBodyLinkRule()]
                ),
            ],
            'csv_file' => $this->csvFileRules(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Service title is required.',
            'title.regex' => 'Title must contain only alphanumeric characters (letters and numbers).',
            'service_type.in' => 'Invalid service type selected.',
            'service_url.required_if' => 'Service URL is required for URL type.',
            'service_url.url' => trans('workplace.services.validation.service_url_invalid'),
            'service_url.max' => trans('workplace.services.validation.service_url_max'),
            'content_body.required_if' => 'Content body is required for Content type.',
            'content_body.max' => trans('workplace.services.validation.content_body_max'),
            'csv_file.required_if' => 'CSV file is required for CSV type.',
            'csv_file.mimes' => 'CSV upload must be a .csv file.',
        ];
    }

    /**
     * @return array<int, string>
     */
    private function csvFileRules(): array
    {
        $rules = [
            'nullable',
            'file',
            'mimes:csv,txt',
            'max:' . self::MAX_SAFE_CSV_KB,
        ];

        if ($this->isStoreRequest()) {
            $rules[] = self::REQUIRED_IF_SERVICE_TYPE . WorkplaceServiceTypeEnum::CSV->value;
        }

        return $rules;
    }

    /**
     * @return Closure
     */
    /**
     * Ensures every anchor href in rich-text content uses a safe, valid web or mailto URL.
     *
     * @return Closure
     */
    private function contentBodyLinkRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            unset($attribute);
            $message = WorkplaceServiceContentBodyLinkRule::validate((string) $value);
            if ($message !== null) {
                $fail($message);
            }
        };
    }

    /**
     * @return Closure
     */
    private function uniqueTitleRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            unset($attribute);

            $workplaceUuid = (string) $this->route('workplaceUuid', '');
            $serviceUuid = $this->serviceUuidForUniqueCheck();
            $title = mb_strtolower(trim((string) $value));

            $query = DB::table('workplace_services as ws')
                ->join('workplaces as w', 'w.id', '=', 'ws.workplace_id')
                ->where('w.uuid', $workplaceUuid)
                ->whereNull('w.deleted_at')
                ->whereNull('ws.deleted_at')
                ->whereRaw('LOWER(ws.title) = ?', [$title]);

            if ($serviceUuid !== null) {
                $query->where('ws.uuid', '!=', $serviceUuid);
            }

            if ($query->exists()) {
                $fail('Service title already exists for this workplace.');
            }
        };
    }

    /**
     * @return bool
     */
    private function isStoreRequest(): bool
    {
        return $this->isMethod('post');
    }

    /**
     * @return string|null
     */
    private function serviceUuidForUniqueCheck(): ?string
    {
        if ($this->isStoreRequest()) {
            return null;
        }

        $serviceUuid = (string) $this->route('serviceUuid', '');

        return trim($serviceUuid) !== '' ? $serviceUuid : null;
    }
}
