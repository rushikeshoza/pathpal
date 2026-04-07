import $ from 'jquery';

const $form = $('#login-form');

$(document).ready(function () {
    if (localStorage.getItem('remember_ui_preference') === 'true') {
        $('#remember_me').prop('checked', true);
    }
});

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
            password: {
                required: true,
            },
        },
        messages: {
            email: {
                required: 'Email is required.',
                email: 'Please enter a valid email address.',
                maxlength: 'Email cannot exceed 255 characters.',
            },
            password: {
                required: 'Password is required.',
            },
        },
        errorPlacement: function (error, element) {
            const name = element.attr('name');
            if (name == 'password') {
                error.insertAfter(element.parent());
            } else {
                error.insertAfter(element);
            }
        },
        highlight: function (element) {
            $(element).attr('aria-invalid', 'true');
        },
        unhighlight: function (element) {
            $(element).attr('aria-invalid', 'false');
            const name = element?.name ?? '';
            if (name) placeError(name, '');
        },
        submitHandler: function (form) {
            const isChecked = $('#remember_me').is(':checked');
            localStorage.setItem('remember_ui_preference', isChecked);
            form.submit();
        }
    });
}
