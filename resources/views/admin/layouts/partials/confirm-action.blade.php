<!-- Bootstrap Modal for Confirm Action -->
<div
    class="modal fade"
    id="confirmActionModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="confirmActionModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmActionModalTitle"></h5>
                <button type="button" class="btn-close" aria-label="Close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="confirmActionModalContent"></div>
                <div id="confirmActionModalErrorText" class="d-none">
                    {{ trans('common.something_wrong') }}
                </div>
            </div>
            <div class="modal-footer" id="confirmActionModalFooter">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    {{ trans('common.cancel_action') }}
                </button>
                <button type="button" class="btn btn-danger" id="confirmActionModalConfirmBtn"></button>
            </div>
        </div>
    </div>
</div>

