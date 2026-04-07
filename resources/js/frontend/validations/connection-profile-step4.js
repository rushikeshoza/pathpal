import $ from 'jquery';
import 'jquery-validation';

$(function () {
    const $form = $('#onboardingFormStep4');
    const $selects = $form.find('select');
    const $alertContainer = $('#js-alert-container');
    const alertId = 'js-validation-error';

    const requiredMessage = window.onboardingTranslations?.required
        ? window.onboardingTranslations.required
        : 'All three dropdown preferences must be selected before "Continue" becomes active.';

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
        // Scroll to error
        $('html, body').animate({
            scrollTop: $alertContainer.offset().top - 100
        }, 500);
    }

    function removeAlert() {
        $(`#${alertId}`).remove();
    }

    if ($form.length) {
        // Initialize "selected" class for styled selects
        const updateSelectStyles = () => {
            $selects.each(function () {
                if ($(this).val()) {
                    $(this).addClass('selected').removeClass('is-invalid error');
                } else {
                    $(this).removeClass('selected');
                }
            });
        };

        const isAllSelected = () => {
            let selected = true;
            $selects.each(function () {
                if (!$(this).val()) selected = false;
            });
            return selected;
        };

        $selects.on('change', function () {
            updateSelectStyles();
            if (isAllSelected()) {
                removeAlert();
            }
        });

        // Initial style set
        updateSelectStyles();

        // jQuery Validation
        if ($.fn.validate) {
            $form.validate({
                ignore: [],
                rules: {
                    sexuality: { required: true },
                    gender_preference: { required: true },
                    relationship_type: { required: true }
                },
                messages: {
                    sexuality: { required: requiredMessage },
                    gender_preference: { required: requiredMessage },
                    relationship_type: { required: requiredMessage }
                },
                errorPlacement: function (error, element) {
                    // Do nothing here to avoid showing alert on every small validation fail
                },
                invalidHandler: function (event, validator) {
                    showAlert(requiredMessage);
                },
                highlight: function (element) {
                    $(element).addClass('is-invalid error').removeClass('selected');
                },
                unhighlight: function (element) {
                    $(element).removeClass('is-invalid error');
                    if ($(element).val()) {
                        $(element).addClass('selected');
                    }
                },
                submitHandler: function (form) {
                    if (isAllSelected()) {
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
