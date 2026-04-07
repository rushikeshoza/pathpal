// Define confirmDeleteModal outside of any function to ensure it's accessible globally
let confirmDeleteModal = null;

// Check if confirmDeleteModal element is available
const confirmDeleteModalElement = $('#confirmDeleteModal');
if (confirmDeleteModalElement.length) {
    confirmDeleteModal = new bootstrap.Modal(confirmDeleteModalElement);
    confirmDeleteModalElement.on("show.bs.modal", function () {
        $('#deleteModalDeleteBtn').prop('disabled', false)
        $('#deleteModalTitle').removeClass('d-none')
        $('#deleteModalFooter').removeClass('d-none')
        $("#deleteModalContent").removeClass('d-none')
        $("#deleteModalErrorText").addClass('d-none')
    });
}

$(document).ajaxComplete(function () {
    // Event handler for delete buttons
    $('.delete-btn').on('click', function (e) {
        e.preventDefault();

        const $btn = $(this).closest('.delete-btn');
        let deleteUrl = $btn.data('delete-url');
        let tableId = $btn.data('table-id');

        if (typeof deleteUrl !== 'string' || deleteUrl.trim() === '') {
            console.error('Missing data-delete-url on delete button.');
            return;
        }

        $('#deleteModalDeleteBtn').data('delete-url', deleteUrl);
        $('#deleteModalDeleteBtn').data('table-id', tableId);
        if (confirmDeleteModal) {
            confirmDeleteModal.show();
        } else {
            console.error('confirmDeleteModal is not available!');
        }
    });
});
// Event handler for confirm delete button
$('#deleteModalDeleteBtn').on('click', function () {
    $(this).prop('disabled', true);
    let deleteUrl = $(this).data('delete-url');
    let tableId = $(this).data('table-id');

    if (typeof deleteUrl !== 'string' || deleteUrl.trim() === '') {
        console.error('Missing deleteUrl on confirm button.');
        $(this).prop('disabled', false);
        return;
    }

    // Perform the AJAX request to delete the item
    $.ajax({
        type: 'delete',
        url: deleteUrl,
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        dataType: 'json',
        success: function (data) {
            const showSuccessAlert = (message) => {
                const safeMessage = (typeof message === 'string' && message.trim() !== '')
                    ? message.trim()
                    : 'Deleted successfully.';

                const $table = tableId ? $(`#${tableId}`) : $();
                const $container = $table.length ? $table.closest('.card-body') : $('.card-body').first();

                const $alert = $(`
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <span class="js-ajax-alert-message"></span>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `);

                $alert.find('.js-ajax-alert-message').text(safeMessage);
                $container.prepend($alert);
            };

            // Check if tableId is not empty before reloading DataTable
            if (tableId) {
                // Reload the DataTable after successful deletion
                $(`#${tableId}`).DataTable().ajax.reload();
            }

            if (data && data.deleted === true) {
                showSuccessAlert('Employee deleted successfully.');
            }

            if (confirmDeleteModal) {
                confirmDeleteModal.hide();
            } else {
                console.error('confirmDeleteModal is not available!');
            }
        },
        error: (xhr, textStatus, errorThrown) => {
            // Check if the error status is 401 (Unauthorized)
            if (xhr.status === 401) {
                // Refresh the page or redirect to a login page
                location.reload();
            } else {
                // Handle other types of errors
                console.log('delete error:', errorThrown);
                const resolveAjaxErrorMessage = (request) => {
                    const jsonMessage = request?.responseJSON?.message;
                    if (typeof jsonMessage === 'string' && jsonMessage.trim() !== '') {
                        return jsonMessage.trim();
                    }

                    const responseText = request?.responseText;
                    if (typeof responseText === 'string' && responseText.trim() !== '') {
                        return responseText.trim();
                    }

                    return null;
                };

                const msg = resolveAjaxErrorMessage(xhr);

                if (msg) {
                    $('#deleteModalErrorText').text(msg);
                } else {
                    $('#deleteModalErrorText').text($('#deleteModalErrorText').text());
                }

                $("#deleteModalContent").addClass('d-none')
                $("#deleteModalFooter").addClass('d-none')
                $('#deleteModalTitle').addClass('d-none')
                $("#deleteModalErrorText").removeClass('d-none')
            }
        }
    });
});
