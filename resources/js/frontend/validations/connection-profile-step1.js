import $ from 'jquery';
import 'jquery-validation';

$(function () {
    const $form = $('#onboardingForm');

    $('#continue').on('click', function (e) {
        const $hiddenSections = $('.connection-profile__section:hidden');
        if ($hiddenSections.length > 0) {
            e.preventDefault();
            $hiddenSections.show();
        }
    });

    if ($form.length) {
        // Single select logic
        $('.select-single').each(function () {
            const $container = $(this);
            const inputSelector = $container.data('input');
            const $input = $(inputSelector);
            const $buttons = $container.find('button');

            $buttons.on('click', function () {
                $buttons.removeClass('active');
                $(this).addClass('active');
                $input.val($(this).data('value')).trigger('change');
            });
        });

        // Multi select logic
        $('.select-multi').each(function () {
            const $container = $(this);
            const inputsContainerSelector = $container.data('container');
            const $inputsContainer = $(inputsContainerSelector);
            const $buttons = $container.find('button');

            $buttons.on('click', function () {
                $(this).toggleClass('active');

                // Refresh hidden inputs
                $inputsContainer.empty();
                $container.find('button.active').each(function () {
                    $('<input>').attr({
                        type: 'hidden',
                        name: 'spoken_languages[]',
                        value: $(this).data('value')
                    }).appendTo($inputsContainer);
                });
            });
        });

        // Alphanumeric validation for Occupation on input
        const $occupationArea = $('textarea[name="occupation"]');
        if ($occupationArea.length) {
            const $counterValue = $('.connection-profile__counter-value');
            const $remainingValue = $('.remaining-value');

            const updateCounts = () => {
                let val = $occupationArea.val();
                val = val.replace(/[^a-zA-Z0-9 ]/g, '');
                $occupationArea.val(val);
                const length = val.length;
                if ($counterValue.length) $counterValue.text(length);
                if ($remainingValue.length) $remainingValue.text(20 - length);
            };

            $occupationArea.on('input', updateCounts);
            updateCounts(); // Initial count
        }

        // jQuery Validation
        if ($.fn.validate) {
            // Add regex method to validator
            $.validator.addMethod("regex", function (value, element, regexp) {
                const re = new RegExp(regexp);
                return this.optional(element) || re.test(value);
            }, "Please check your input.");

            $form.validate({
                ignore: [], // Don't ignore hidden inputs for gender
                rules: {
                    gender: {
                        required: true
                    },
                    occupation: {
                        maxlength: 20,
                        regex: /^[a-zA-Z0-9 ]*$/
                    }
                },
                messages: {
                    gender: {
                        required: "Please select an identity."
                    },
                    occupation: {
                        maxlength: "Occupation cannot exceed 20 characters.",
                        regex: "Only alphanumeric characters and spaces are allowed."
                    }
                },
                errorElement: 'span',
                errorPlacement: function (error, element) {
                    error.addClass('invalid-feedback text-danger');
                    if (element.attr("type") === "hidden") {
                        const $section = element.closest('.connection-profile__section');
                        $section.find('.connection-profile__options').after(error);
                    } else {
                        element.closest('.field').append(error);
                    }
                },
                highlight: function (element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function (element) {
                    $(element).removeClass('is-invalid');
                }
            });

            // Trigger validation on hidden input change
            $('input[type="hidden"]').on('change', function () {
                $(this).valid();
            });
        }
    }
});
