<!-- Bootstrap Modal for Delete Record Confirmation -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog"
aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalTitle">Confirm Delete</h5>
                <button type="button" class="btn-close" aria-label="Close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="deleteModalContent">
                    {{ trans ('common.delete_confirmation_text') }}
                </div>
                <div id="deleteModalErrorText" class="d-none">
                    {{ trans ('common.something_wrong') }}
                </div>
            </div>
            <div class="modal-footer" id="deleteModalFooter">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="deleteModalDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>
