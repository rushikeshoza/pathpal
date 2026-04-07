import $ from 'jquery';

const $form = $('#reset-password-form');

if ($form.length && $.fn?.validate) {
    $.validator.addMethod('complexPassword', function (value, element) {
        return this.optional(element) || (
            value.length >= 8 &&
            value.length <= 15 &&
            /[a-z]/.test(value) &&
            /[A-Z]/.test(value) &&
            /\d/.test(value) &&
            /[^A-Za-z]/.test(value)
        );
    }, 'Password must be 8-15 characters and include uppercase, lowercase, numbers, and symbols.');

    function placeError(name, message) {
        const $target = $form.find('.js-client-error[data-for="' + name + '"]');
        if ($target.length) $target.text(message || '');
    }

    $form.validate({
        rules: {
            password: {
                required: true,
                complexPassword: true,
            },
            password_confirmation: {
                required: true,
                equalTo: '#password',
            },
        },
        messages: {
            password: {
                required: 'Please enter a new password.',
                complexPassword:
                    'Password must be 8-15 characters and include uppercase, lowercase, '
                    + 'numbers, and symbols.',
            },
            password_confirmation: {
                required: 'Please confirm your password.',
                equalTo: 'Passwords do not match.',
            },
        },
        errorPlacement: function (error, element) {
            error.insertAfter(element.parent());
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
