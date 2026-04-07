import $ from 'jquery';

const $form = $('#forgot-password-form');

if ($form.length && $.fn?.validate) {
    $.validator.addMethod('noXss', function (value, element) {
        return this.optional(element) || /^[^<>]*$/.test(value);
    }, 'Invalid characters detected.');

    function placeError(name, message) {
        const $target = $form.find('.js-client-error[data-for="' + name + '"]');
        if ($target.length) $target.text(message || '');
    }

    $form.validate({
        rules: {
            email: {
                required: true,
                email: true,
                maxlength: 255,
            },
        },
        messages: {
            email: {
                required: 'Please enter your email address.',
                email: 'Please enter a valid email address.',
                maxlength: 'Email cannot exceed 255 characters.',
            },
        },
        errorPlacement: function (error, element) {
            error.insertAfter(element);
        },
        highlight: function (element) {
            $(element).attr('aria-invalid', 'true');
        },
        unhighlight: function (element) {
            $(element).attr('aria-invalid', 'false');
            const name = element?.name ?? '';
            if (name) placeError(name, '');
        },
    });
}
