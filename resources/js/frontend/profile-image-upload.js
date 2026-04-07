import $ from 'jquery';

$(document).ready(function () {
    const $photos = $('.connection-profile__photo');
    const $modal = $('#uploadModal');
    const $dropzone = $('#uploadDropzone');
    const $modalInput = $('#uploadModalInput');
    const $filesContainer = $('#uploadModalFiles');
    const $continueBtn = $('#uploadModalContinue');
    const $template = $('#uploadFileTemplate');

    let currentPhotoSlot = null; // null means multi-upload mode (Add), numeric means single slot mode (Change)
    let availableSlots = Array.isArray(window.INITIAL_AVAILABLE_SLOTS) ? [...window.INITIAL_AVAILABLE_SLOTS] : [];
    let uploadedCount = $photos.filter('.has-image').length;
    let activeXHRs = [];

    const MAX_FILE_SIZE = 5 * 1024 * 1024;
    const ACCEPTED_TYPES = ['image/jpeg', 'image/png', 'image/jpg'];

    function customAlert(title, message) {
        return new Promise((resolve) => {
            $('#customAlertTitle').text(title);
            $('#customAlertMessage').text(message);
            $('#customAlertCancel').addClass('is-hidden');
            $('#customAlertOk').text('OK').removeClass('is-hidden').off('click').on('click', function () {
                $('#customAlertModal').removeClass('is-open');
                resolve();
            });
            $('#customAlertClose').off('click').on('click', function () {
                $('#customAlertModal').removeClass('is-open');
                resolve();
            });
            $('#customAlertModal').addClass('is-open');
        });
    }

    function customConfirm(title, message) {
        return new Promise((resolve) => {
            $('#customAlertTitle').text(title);
            $('#customAlertMessage').text(message);
            // Setup OK/Yes button
            $('#customAlertOk')
                .text('Yes')
                .removeClass('is-hidden')
                .off('click')
                .on('click', function () {
                    $('#customAlertModal').removeClass('is-open');
                    resolve(true);
                });
            // Setup Cancel button
            $('#customAlertCancel')
                .text('Cancel')
                .removeClass('is-hidden')
                .off('click')
                .on('click', function () {
                    $('#customAlertModal').removeClass('is-open');
                    resolve(false);
                });
            // Setup Close button
            $('#customAlertClose')
                .off('click')
                .on('click', function () {
                    $('#customAlertModal').removeClass('is-open');
                    resolve(false);
                });
            $('#customAlertModal').addClass('is-open');
        });
    }

    function openUploadModal(slot = null) {
        currentPhotoSlot = slot;
        $filesContainer.empty();
        $continueBtn.addClass('is-hidden');
        activeXHRs = [];

        if (slot) {
            $modalInput.removeAttr('multiple');
            $modal.find('.upload-modal__subtitle').text('Replace your current profile photo.');
        } else {
            $modalInput.attr('multiple', 'multiple');
            $modal.find('.upload-modal__subtitle').text('Select and upload the files of your choice.');
        }

        $modal.addClass('is-open');
        $modalInput.val('');
    }

    async function closeUploadModal() {
        if (activeXHRs.length > 0) {
            const confirmed = await customConfirm(
                'Cancel Upload',
                'Uploads are still in progress. Closing the modal will cancel them. Are you sure?'
            );
            if (!confirmed) {
                return;
            }
            // Cancel all active uploads
            activeXHRs.forEach(xhr => xhr.abort());
            activeXHRs = [];
        }
        $modal.removeClass('is-open');
        $dropzone.removeClass('is-dragover');
    }

    function formatBytes(bytes, decimals = 2) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    }

    async function handleFileSelection(files) {
        const fileList = Array.from(files);

        if (currentPhotoSlot) {
            if (fileList.length > 0) {
                uploadIndividualFile(fileList[0], currentPhotoSlot);
            }
        } else {
            const limit = availableSlots.length;
            if (fileList.length > limit) {
                await customAlert('Upload Limit', `You can only upload ${limit} more photo(s).`);
                return;
            }

            fileList.forEach((file, index) => {
                uploadIndividualFile(file, availableSlots[index]);
            });
        }
    }

    async function uploadIndividualFile(file, position) {
        if (!ACCEPTED_TYPES.includes(file.type)) {
            await customAlert(
                'Unsupported File',
                `File "${file.name}" is not supported. Please use .jpg, .png or .jpeg.`
            );
            return;
        }
        if (file.size > MAX_FILE_SIZE) {
            await customAlert('File Too Large', `File "${file.name}" exceeds the 5MB limit.`);
            return;
        }

        const $item = $($template.html());
        $item.find('.upload-modal__file-item-name').text(file.name);
        $item.find('.upload-modal__file-item-progress-text').text(`0 of ${formatBytes(file.size)}`);
        $item.find('.upload-modal__file-item-icon span').text(file.name.split('.').pop().toUpperCase());
        $filesContainer.append($item);

        const formData = new FormData();
        formData.append('file', file);
        formData.append('position', position);
        formData.append('_token', window.CSRF_TOKEN);

        const jqXHR = $.ajax({
            url: window.PHOTO_STORE_URL,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            xhr: function () {
                const xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener('progress', function (evt) {
                    if (evt.lengthComputable) {
                        const percentComplete = (evt.loaded / evt.total) * 100;
                        $item.find('.upload-modal__file-item-progress-bar').css('width', percentComplete + '%');
                        $item.find('.upload-modal__file-item-progress-text').text(
                            `${formatBytes(evt.loaded)} of ${formatBytes(evt.total)}`
                        );
                    }
                }, false);
                return xhr;
            },
            success: function (response) {
                if (response.success) {
                    $item.find('.upload-modal__file-item-status')
                        .addClass('completed')
                        .html(
                            '<span class="upload-modal__file-item-status-icon">'
                                + '<i class="icon-check-mark"></i></span> Completed'
                        );
                    $item.find('.upload-modal__file-item-progress-bar').css('width', '100%');
                    $item.find('.upload-modal__file-item-progress-text').text(
                        `${formatBytes(file.size)} of ${formatBytes(file.size)}`
                    );
                    $item.find('.upload-modal__file-item-progress-container').addClass('is-hidden');
                    $item.find('.upload-modal__file-item-close').addClass('is-hidden');
                    $item.find('.icon-Trash').removeClass('is-hidden');

                    updateProfileGrid(position, response.data.url);
                    checkAllCompleted();
                } else {
                    $item.find('.upload-modal__file-item-status').text('Failed: ' + response.message);
                }
            },
            error: function (xhr, textStatus) {
                if (textStatus !== 'abort') {
                    $item.find('.upload-modal__file-item-status').text('Upload error.');
                }
            },
            complete: function () {
                activeXHRs = activeXHRs.filter(xhr => xhr !== jqXHR);
            }
        });

        activeXHRs.push(jqXHR);

        $item.find('.upload-modal__file-item-close, .icon-Trash').on('click', async function () {
            if ($item.find('.upload-modal__file-item-status').hasClass('completed')) {
                const deleted = await deletePhoto(position);
                if (deleted) {
                    $item.remove();
                    checkAllCompleted();
                }
            } else {
                jqXHR.abort();
                $item.remove();
                checkAllCompleted();
            }
        });
    }

    function updateProfileGrid(position, url) {
        const $slot = $(`.connection-profile__photo[data-position="${position}"]`);
        let $img = $slot.find('.connection-profile__photo-placeholder img');

        if ($img.length === 0) {
            $img = $('<img alt="Profile Photo">');
            $slot.find('.connection-profile__photo-placeholder').append($img);
        }

        $img.attr('src', url);
        $slot.addClass('has-image');

        // Add delete button if it's not already there
        if ($slot.find('.connection-profile__photo-delete-btn').length === 0) {
            const $delBtn = $(`
                <button type="button" class="btn btn--danger connection-profile__photo-delete-btn">
                    <i class="icon-Close"></i>
                </button>
            `);
            $slot.append($delBtn);
        }

        // Update uploaded count and available slots
        if (availableSlots.includes(position)) {
            availableSlots = availableSlots.filter(s => s !== position);
            uploadedCount++;
        }
    }

    function checkAllCompleted() {
        const totalItems = $filesContainer.find('.upload-modal__file-item-row').length;
        const completedItems = $filesContainer.find('.upload-modal__file-item-status.completed').length;

        if (totalItems > 0 && totalItems === completedItems) {
            $continueBtn.removeClass('is-hidden');
        } else if (totalItems === 0) {
            $continueBtn.addClass('is-hidden');
        }
    }

    function removePhotoFromGrid(position) {
        const $slot = $(`.connection-profile__photo[data-position="${position}"]`);
        $slot.find('img').remove();
        $slot.find('.connection-profile__photo-delete-btn').remove();
        $slot.removeClass('has-image');

        if (!availableSlots.includes(position)) {
            availableSlots.push(position);
            availableSlots.sort((a, b) => a - b);
            uploadedCount--;
        }
    }

    async function deletePhoto(position) {
        if (uploadedCount <= 1) {
            await customAlert('Cannot Delete', 'At least one photo must remain in your profile.');
            return false;
        }

        const confirmed = await customConfirm('Delete Photo', 'Are you sure you want to delete this photo?');
        if (!confirmed) return false;

        try {
            const response = await fetch(window.PHOTO_DELETE_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ position: position, _token: window.CSRF_TOKEN })
            });

            const result = await response.json();
            
            if (result.success) {
                removePhotoFromGrid(position);
                return true;
            } else {
                await customAlert('Error', result.message || 'Delete failed.');
                return false;
            }
        } catch (error) {
            await customAlert('Error', 'An error occurred during deletion.');
            return false;
        }
    }

    // Event Bindings
    $(document).on('click', '.connection-profile__photo-add', function () {
        openUploadModal();
    });

    $(document).on('click', '.connection-profile__photo-change-btn', function () {
        const pos = $(this).closest('.connection-profile__photo').data('position');
        openUploadModal(pos);
    });

    $(document).on('click', '.connection-profile__photo-delete-btn', function (e) {
        e.stopPropagation();
        const pos = $(this).closest('.connection-profile__photo').data('position');
        deletePhoto(pos);
    });

    $dropzone.on('click', function (e) {
        $modalInput.trigger('click');
    });

    $modalInput.on('change', function (e) {
        if (this.files.length > 0) {
            handleFileSelection(this.files);
        }
    });

    $dropzone.on('dragover', function (e) {
        e.preventDefault();
        $(this).addClass('is-dragover');
    });

    $dropzone.on('dragleave', function () {
        $(this).removeClass('is-dragover');
    });

    $dropzone.on('drop', function (e) {
        e.preventDefault();
        $(this).removeClass('is-dragover');
        const files = e?.originalEvent?.dataTransfer?.files;
        if (files && files.length > 0) {
            handleFileSelection(files);
        }
    });

    $('.upload-modal__close, .upload-modal__backdrop').on('click', closeUploadModal);

    $continueBtn.on('click', function () {
        closeUploadModal();
    });

});