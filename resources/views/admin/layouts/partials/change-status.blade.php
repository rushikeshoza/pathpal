<!-- Bootstrap modal for changing status -->
<div
    role="dialog"
    tabindex="-1"
    aria-hidden="true"
    class="modal fade"
    id="changeStatusModel"
    aria-labelledby="changeStatusModelLabel"
>
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="changeStatusTitle">{{ trans('common.change_status') }}</h5>
                <button type="button" class="btn-close" aria-label="Close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <label for="gender">{{ trans('common.status') }}</label>
                <select class="form-select mb-0" id="status" aria-label="status select">
                    <option value="0">{{ trans('common.inactive') }}</option>
                    <option value="1">{{ trans('common.active') }}</option>
                </select>
            </div>

            <div class="modal-footer d-none" id="changeStatusFooter">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    {{ trans('common.cancel_action') }}
                </button>

                <button type="button" class="btn btn-danger" id="changeStatusActionBtn">
                    {{ trans('common.apply_action') }}
                </button>
            </div>
        </div>
    </div>
</div>
