import $ from 'jquery';

const $form = $('#individual-signup-form');

if ($form.length && $.fn?.validate) {
    $.validator.addMethod('noXss', function (value, element) {
        return this.optional(element) || /^[^<>]*$/.test(value);
    }, 'Invalid characters detected.');

    $.validator.addMethod('complexPassword', function (value, element) {
        return this.optional(element) || (
            value.length >= 8 &&
            value.length <= 15 &&
            /[a-z]/.test(value) &&
            /[A-Z]/.test(value) &&
            /\d/.test(value) &&
            /[^A-Za-z\d]/.test(value)
        );
    }, 'Password must be 8-15 characters and include uppercase, lowercase, numbers, and symbols.');

    function placeError(name, message) {
        const $target = $form.find('.js-client-error[data-for="' + name + '"]');
        if ($target.length) $target.text(message || '');
    }

    $form.validate({
        rules: {
            first_name: { required: true, minlength: 1, maxlength: 255, noXss: true },
            last_name: { required: true, minlength: 1, maxlength: 255, noXss: true },
            email: { required: true, email: true, maxlength: 255 },
            password: { required: true, complexPassword: true },
            confirm_password: { required: true, equalTo: '#password' },
        },
        messages: {
            first_name: {
                required: 'First name is required.',
                minlength: 'First name must be at least 1 character.',
                maxlength: 'First name cannot exceed 255 characters.',
            },
            last_name: {
                required: 'Last name is required.',
                minlength: 'Last name must be at least 1 character.',
                maxlength: 'Last name cannot exceed 255 characters.',
            },
            email: {
                required: 'Email is required.',
                email: 'Please enter a valid email address.',
                maxlength: 'Email cannot exceed 255 characters.',
            },
            password: {
                required: 'Password is required.',
                complexPassword:
                    'Password must be 8-15 characters and include uppercase, lowercase, '
                    + 'numbers, and symbols.',
            },
            confirm_password: {
                required: 'Confirm password is required.',
                equalTo: 'Passwords do not match.',
            },
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
            error.addClass('text-danger');
            if (element.parent('.login__password').length) {
                error.insertAfter(element.parent());
            } else {
                error.insertAfter(element);
            }
        },
        highlight: function (element) {
            $(element).attr('aria-invalid', 'true');
            $(element).addClass('input-error');
        },
        unhighlight: function (element) {
            $(element).attr('aria-invalid', 'false');
            $(element).removeClass('input-error');
            const name = element?.name ?? '';
            if (name) placeError(name, '');
        },
    });
}
