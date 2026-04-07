<?php declare(strict_types=1);

// app/Http/Controllers/Admin/EmailTemplateController.php

namespace App\Http\Controllers\Admin;

use App\DataTables\EmailTemplateDataTable;
use App\Http\Requests\EmailTemplate\EmailTemplateUpdateRequest;
use App\Models\EmailTemplate;
use App\Services\EmailTemplateService;
use App\Support\Html\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Throwable;

class EmailTemplateController extends AdminBaseController
{
    public function __construct(
        protected EmailTemplateService $emailTemplateService,
        protected EmailTemplateDataTable $emailTemplateDataTable,
    ) {
        $this->moduleName = trans('templates.module_name');
    }

    /**
     * @return mixed
     */
    public function index(): mixed
    {
        try {
            return $this->emailTemplateDataTable->render($this->adminViewPrefix . 'email-template.index');
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . 'dashboard');
        }
    }

    /**
     * @return View|RedirectResponse
     */
    public function edit(string $templateUuid): View|RedirectResponse
    {
        try {
            $template = $this->emailTemplateService->findByEmailUuid($templateUuid);
            if (! $template instanceof EmailTemplate) {
                return Redirect::route($this->adminRoutePrefix . 'templates.index')
                    ->with('error', trans('common.record_not_found'));
            }

            return view($this->adminViewPrefix . 'email-template.edit', [
                'template' => $template,
            ]);
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . 'templates.index');
        }
    }

    /**
     * @return RedirectResponse
     */
    public function update(string $templateUuid, EmailTemplateUpdateRequest $request): RedirectResponse
    {
        $template = $this->emailTemplateService->findByEmailUuid($templateUuid);
        if (! $template instanceof EmailTemplate) {
            return Redirect::route($this->adminRoutePrefix . 'templates.index')
                ->with('error', trans('common.record_not_found'));
        }

        $data = $request->validated();
        $data['body'] = HtmlSanitizer::emailTemplateBody((string) ($data['body'] ?? ''));

        $this->emailTemplateService->updateEmail($templateUuid, $data);

        return Redirect::route($this->adminRoutePrefix . 'templates.index')
            ->with('success', trans('common.update_successfully', ['module' => $this->moduleName]));
    }
}
