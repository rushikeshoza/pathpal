<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Enums\ComplianceStatusEnum;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Class PathSelectionController
 *
 * Handles Web App path selection requests.
 */
class PathSelectionController extends Controller
{
    /**
     * Show the path selection form.
     *
     * @param Request $request
     * @return View|RedirectResponse
     */
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        if ($user !== null && $user->compliance_status === ComplianceStatusEnum::KYC_PENDING->value) {
            return redirect()->route('frontend.kyc.info');
        }

        return view('frontend.path-selection.index');
    }
}
