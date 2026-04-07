import $ from 'jquery';
import select2 from 'select2';
select2(window, $);
import 'jquery-validation';

$(function () {
    $('#workplace').select2({
        placeholder: "Workplace Name",
        width: '100%'
    }).on('change', function () {
        $(this).valid();
    });

    $("#workplace-signup-form").validate({
        rules: {
            workplace_id: "required",
            first_name: "required",
            last_name: "required",
            email: {
                required: true,
                email: true
            },
            password: {
                required: true,
                minlength: 8
            },
            confirm_password: {
                required: true,
                equalTo: "#password"
            }
        },
        messages: {
            workplace_id: "Please select your workplace",
            first_name: "Please enter your first name",
            last_name: "Please enter your last name",
            email: {
                required: "Please enter your company email",
                email: "Please enter a valid email address"
            },
            password: {
                required: "Please provide a password",
                minlength: "Your password must be at least 8 characters long"
            },
            confirm_password: {
                required: "Please confirm your password",
                equalTo: "Password does not match"
            }
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
            error.addClass('text-danger');
            if (element.parent('.login__password').length) {
                error.insertAfter(element.parent());
            } else if (element.parent('.select').length) {
                error.insertAfter(element.parent());
            } else {
                error.insertAfter(element);
            }
        },
        highlight: function (element, errorClass, validClass) {
            $(element).addClass('input-error');
        },
        unhighlight: function (element, errorClass, validClass) {
            $(element).removeClass('input-error');
        }
    });

    // Alert close
    $('.alert__close').on('click', function () {
        $(this).closest('.alert').fadeOut();
    });
});
