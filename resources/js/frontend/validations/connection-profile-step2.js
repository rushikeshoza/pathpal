import $ from 'jquery';
import 'jquery-validation';

$(function () {
    const $form = $('#onboardingFormStep2');
    const $alertContainer = $('#js-alert-container');
    const alertId = 'js-validation-error';

    const requiredMessage = "Please select the type of grief you have or are experiencing to continue.";

    function showAlert(message) {
        if ($(`#${alertId}`).length) {
            $(`#${alertId}`).find('.alert__content').text(message);
            return;
        }

        const alertHtml = `
            <div class="alert alert--error" id="${alertId}">
                <div class="alert__icon">
                    <i class="icon-close"></i>
                </div>
                <div class="alert__content">
                    ${message}
                </div>
                <button type="button" class="alert__close" onclick="document.getElementById('${alertId}').remove();">
                    <i class="icon-Close"></i>
                </button>
            </div>
        `;
        $alertContainer.html(alertHtml);

        // Scroll to error if not in view
        $('html, body').animate({
            scrollTop: $alertContainer.offset().top - 100
        }, 500);
    }

    function removeAlert() {
        $(`#${alertId}`).remove();
    }

    if ($form.length) {
        // Multi select logic for grief
        $('.select-multi').each(function () {
            const $container = $(this);
            const inputsContainerSelector = $container.data('container');
            const $inputsContainer = $(inputsContainerSelector);
            const $buttons = $container.find('button');
            const inputName = $container.data('name') || 'grief[]';

            function updateContinueBtn() {
                const hasSelection = $container.find('button.active').length > 0;
                $('#continue').prop('disabled', !hasSelection);
            }

            $buttons.on('click', function () {
                const $btn = $(this);

                if ($btn.hasClass('active')) {
                    // Allow deselecting the current choice
                    $btn.removeClass('active');
                } else {
                    // Single selection: clear others and activate only this button
                    $buttons.removeClass('active');
                    $btn.addClass('active');
                }

                // Refresh hidden inputs (at most one, due to single selection)
                $inputsContainer.empty();
                $container.find('button.active').each(function () {
                    $('<input>').attr({
                        type: 'hidden',
                        name: inputName,
                        value: $(this).data('value')
                    }).appendTo($inputsContainer);
                });

                // Update button state
                updateContinueBtn();

                // Trigger validation to clear alert if selection is made
                if ($form.valid()) {
                    removeAlert();
                }
            });

            // Initial check on load
            updateContinueBtn();
        });

        // jQuery Validation
        if ($.fn.validate) {
            $form.validate({
                ignore: [], // Don't ignore hidden inputs
                rules: {
                    'grief[]': {
                        required: true,
                    }
                },
                messages: {
                    'grief[]': {
                        required: requiredMessage
                    }
                },
                errorPlacement: function () {
                    // Instead of showing default error labels, use our unified alert
                    showAlert(requiredMessage);
                },
                highlight: function (element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function (element) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function (form) {
                    if ($form.valid()) {
                        form.submit();
                    } else {
                        showAlert(requiredMessage);
                        return false;
                    }
                }
            });
        }
    }
});
