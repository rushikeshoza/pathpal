<?php declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\DataTables\ResourceDataTable;
use App\Http\Requests\Resource\ResourceCreateRequest;
use App\Http\Requests\Resource\ResourceUpdateRequest;
use App\Http\Requests\Resource\ResourceUploadChunkRequest;
use App\Contracts\Resource\IResourceReadService;
use App\Models\Resource;
use App\Services\ResourceService;
use App\Support\Resource\ResourceEditViewDataAssembler;
use App\Support\Resource\ResourceFormViewDataResolver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ResourceController extends AdminBaseController
{
    protected ResourceDataTable $resourceDataTable;
    protected ResourceService $resourceService;
    protected IResourceReadService $resourceReadService;
    protected ResourceFormViewDataResolver $resourceFormViewDataResolver;
    protected ResourceEditViewDataAssembler $resourceEditViewDataAssembler;

    public function __construct(
        ResourceDataTable $resourceDataTable,
        ResourceService $resourceService,
        IResourceReadService $resourceReadService,
        ResourceFormViewDataResolver $resourceFormViewDataResolver,
        ResourceEditViewDataAssembler $resourceEditViewDataAssembler,
    ) {
        $this->resourceService = $resourceService;
        $this->resourceReadService = $resourceReadService;
        $this->resourceDataTable = $resourceDataTable;
        $this->resourceFormViewDataResolver = $resourceFormViewDataResolver;
        $this->resourceEditViewDataAssembler = $resourceEditViewDataAssembler;
        $this->moduleName = trans('resources.module_name');
    }

    public function index(): View|RedirectResponse|JsonResponse
    {
        try {
            [
                'categories' => $categories,
                'resourceTypes' => $resourceTypes,
            ] = $this->resourceFormViewDataResolver->resolveIndexData();

            return $this->resourceDataTable->render(
                $this->adminViewPrefix . 'resource.index',
                compact('categories', 'resourceTypes')
            );
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . 'dashboard');
        }
    }

    public function create(): View|RedirectResponse
    {
        try {
            [
                'categories' => $categories,
                'sections' => $sections,
                'resourceTypes' => $resourceTypes,
                'videoOptions' => $videoOptions,
                'workshops' => $workshops,
                'chunkUploadUrl' => $chunkUploadUrl,
                'chunkSizeBytes' => $chunkSizeBytes,
            ] = $this->resourceFormViewDataResolver->resolveFormData($this->adminRoutePrefix);

            return view($this->adminViewPrefix . 'resource.create', compact('categories',
            'sections', 'resourceTypes', 'videoOptions', 'workshops', 'chunkUploadUrl', 'chunkSizeBytes'));
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . 'resources.index');
        }
    }

    public function store(ResourceCreateRequest $request): RedirectResponse
    {
        try {
            return FacadesDB::transaction(function () use ($request) {
                $data = $request->validated();
                $this->resourceService->createResource($data);

                $msg = trans('common.create_successfully', ['module' => $this->moduleName]);
                app('logging')->logInfo(msg: $msg, data: $data);

                return Redirect::route($this->adminRoutePrefix . 'resources.index')->with('success', $msg);
            });
        } catch (ValidationException $validationException) {
            return Redirect::back()
                ->withErrors($validationException->errors())
                ->withInput();
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . 'resources.index');
        }
    }

    public function edit(string $resourceUuid): View|RedirectResponse
    {
        try {
            $resource = $this->resourceReadService->findByResourceUuid($resourceUuid);
            if (! $resource instanceof Resource) {
                throw new NotFoundHttpException();
            }

            return view(
                $this->adminViewPrefix . 'resource.edit',
                $this->resourceEditViewDataAssembler->assembleForEdit($resource, $this->adminRoutePrefix)
            );
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . 'resources.index');
        }
    }

    /**
     * Redirect to a presigned URL for an existing resource file.
     *
     * @param string $resourceUuid
     * @param string $mediaKey
     * @return RedirectResponse
     */
    public function viewMedia(string $resourceUuid, string $mediaKey): RedirectResponse
    {
        $storedPath = $this->resourceService->resolveStoredPathForMediaKey($resourceUuid, $mediaKey);
        $url = $this->resourceService->getFileUrl($storedPath);

        if (! $url) {
            return Redirect::back()->with('error', trans('common.record_not_found'));
        }

        return Redirect::away($url);
    }

    public function uploadChunk(ResourceUploadChunkRequest $request): JsonResponse
    {
        try {
            $result = $this->resourceService->uploadChunkedFile($request);

            return FacadesResponse::json([
                'success' => true,
                'completed' => $result['completed'],
                'path' => $result['path'],
            ], Response::HTTP_OK);
        } catch (\Throwable $th) {
            return $this->handleJsonError($th);
        }
    }

    public function update(string $resourceUuid, ResourceUpdateRequest $resourceRequest): RedirectResponse
    {
        try {
            return FacadesDB::transaction(function () use ($resourceUuid, $resourceRequest) {
                $data = $resourceRequest->validated();
                $this->resourceService->updateResource($resourceUuid, $data);

                $msg = trans('common.update_successfully', ['module' => $this->moduleName]);
                app('logging')->logInfo(msg: $msg, uuid: $resourceUuid, data: $data);

                return Redirect::route($this->adminRoutePrefix . 'resources.index')->with('success', $msg);
            });
        } catch (ValidationException $validationException) {
            return Redirect::back()
                ->withErrors($validationException->errors())
                ->withInput();
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . 'resources.index');
        }
    }

    public function delete(string $resourceUuid): JsonResponse
    {
        try {
            return FacadesDB::transaction(function () use ($resourceUuid) {
                $this->resourceService->deleteResourceByUuid($resourceUuid);

                $msg = trans('common.delete_successfully', ['module' => $this->moduleName]);
                app('logging')->logInfo(msg: $msg, uuid: $resourceUuid);

                return FacadesResponse::json($msg, Response::HTTP_OK);
            });
        } catch (\Throwable $th) {
            return $this->handleJsonError($th);
        }
    }
}
