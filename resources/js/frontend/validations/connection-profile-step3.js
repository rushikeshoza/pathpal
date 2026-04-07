import $ from 'jquery';
import 'jquery-validation';

$(function () {
    const $form = $('#onboardingFormStep3');

    if ($form.length) {
        // jQuery Validation
        if ($.fn.validate) {
            $form.validate({
                rules: {
                    bio_headline: {
                        maxlength: 125
                    },
                    bio: {
                        maxlength: 125
                    },
                    morning_motivation: {
                        maxlength: 125
                    },
                    future_plans: {
                        maxlength: 125
                    }
                },
                messages: {
                    bio_headline: {
                        maxlength: "Text cannot exceed 125 characters."
                    },
                    bio: {
                        maxlength: "Text cannot exceed 125 characters."
                    },
                    morning_motivation: {
                        maxlength: "Text cannot exceed 125 characters."
                    },
                    future_plans: {
                        maxlength: "Text cannot exceed 125 characters."
                    }
                },
                errorElement: 'span',
                errorPlacement: function (error, element) {
                    error.addClass('invalid-feedback text-danger');
                    element.closest('.field').append(error);
                },
                highlight: function (element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function (element) {
                    $(element).removeClass('is-invalid');
                }
            });
        }
    }
});
