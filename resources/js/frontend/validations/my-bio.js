import $ from 'jquery';

$(document).ready(function () {
    const $form = $('#profileBioForm');

    if ($form.length && $.fn?.validate) {
        $form.validate({
            rules: {
                headline: {
                    maxlength: 125
                }
            },
            messages: {
                headline: {
                    maxlength: 'Profile headline cannot exceed 125 characters.'
                }
            },
            errorElement: 'span',
            errorClass: 'invalid-feedback d-block text-danger profile-field-error',
            highlight: function (element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element) {
                $(element).removeClass('is-invalid');
                const name = $(element).attr('name');
                if (name) {
                    $form.find(`span.profile-field-error[data-for="${name}"]`).text('');
                }
            },
            errorPlacement: function (error, element) {
                error.attr('data-for', element.attr('name'));
                error.insertAfter(element);
            },
            submitHandler: function (form, event) {
                event.preventDefault();

                const submitBtn = $('#profileBioSaveBtn');
                const originalText = submitBtn.html();

                submitBtn.prop('disabled', true).html('Saving...');

                $form.find('.profile-field-error.ajax-error').remove();

                $.ajax({
                    url: $(form).attr('action'),
                    type: 'POST',
                    data: $(form).serialize(),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Accept': 'application/json'
                    },
                    success: function (response) {
                        if (response.success) {
                            showFlashMessage(response.message || 'Bio updated successfully!', 'success');
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            $.each(errors, function (key, messages) {
                                const input = $form.find(`[name="${key}"]`);
                                if (input.length) {
                                    input.addClass('is-invalid');
                                    let errorSpan = input.siblings('.profile-field-error').first();
                                    if (errorSpan.length === 0) {
                                        errorSpan = $('<span></span>').addClass('invalid-feedback d-block text-danger profile-field-error ajax-error');
                                        input.parent().append(errorSpan);
                                    }
                                    errorSpan.text(messages[0]);
                                }
                            });
                            showFlashMessage('Please check your inputs.', 'error');
                        } else {
                            const result = xhr.responseJSON;
                            showFlashMessage(result?.message || 'Your bio could not be saved.', 'error');
                        }
                    },
                    complete: function () {
                        submitBtn.prop('disabled', false).html(originalText);
                    }
                });

                return false;
            }
        });
    }

    function showFlashMessage(msg, type = 'success') {
        const container = $('.profile__panel');
        if (container.length === 0) {
            alert(msg);
            return;
        }
        container.find('.flash-alert').remove();
        const iconClass = type === 'success' ? 'icon-Verified' : 'icon-close';
        const alertHtml = `
            <div class="alert alert--${type} flash-alert" data-auto-dismiss="true">
                <div class="alert__icon">
                    <i class="${iconClass}"></i>
                </div>
                <div class="alert__content">${msg}</div>
                <button class="alert__close" onclick="this.closest('.flash-alert').remove();">
                    <i class="icon-Close"></i>
                </button>
            </div>
        `;
        const $alert = $(alertHtml);
        container.prepend($alert);

        // Auto-close after 10 seconds exactly like initializeFlashAutoDismiss
        setTimeout(() => {
            $alert.css({
                opacity: 0,
                transition: 'opacity 0.5s ease-out'
            });
            setTimeout(() => $alert.remove(), 200);
        }, 10000);
    }
});
