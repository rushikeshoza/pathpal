<?php

declare(strict_types=1);

namespace App\Http\Requests\Workplace;

use App\Contracts\WorkplaceEmployeeCsvImportService;
use App\Support\Workplace\WorkplaceEmployeeCsvImportConfig;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class ImportWorkplaceEmployeesCsvRequest extends FormRequest
{
    /**
     * Avoid stacking multiple rule failures for the same upload (e.g. required + file).
     *
     * @var bool
     */
    protected $stopOnFirstFailure = true;

    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    /**
     * @return array<string, array<int, string|\Illuminate\Contracts\Validation\ValidationRule>>
     */
    public function rules(): array
    {
        return [
            'csv_file' => [
                'required',
                File::types(['csv', 'txt'])
                    ->max(WorkplaceEmployeeCsvImportConfig::MAX_FILE_KILOBYTES),
            ],
        ];
    }

    /**
     * @param Validator $validator
     * @return void
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            $this->assertCsvHasImportHeaders($v);
        });
    }

    /**
     * @param Validator $v
     * @return void
     */
    private function assertCsvHasImportHeaders(Validator $v): void
    {
        $file = $this->file('csv_file');
        if ($file === null || ! $file->isValid()) {
            return;
        }

        $path = $file->getRealPath();
        if ($path === false) {
            $v->errors()->add('csv_file', trans('workplace.csv_import.validation.unreadable'));

            return;
        }

        $service = app(WorkplaceEmployeeCsvImportService::class);
        if (! $service->csvFileHasValidImportStructure($path)) {
            $v->errors()->add('csv_file', trans('workplace.csv_import.validation.invalid_header'));
        }
    }
}
