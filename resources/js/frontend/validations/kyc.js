import $ from 'jquery';
import select2 from 'select2';
select2(window, $);
import 'jquery-validation';
import 'jquery-ui/ui/widgets/datepicker';
import 'jquery-ui/themes/base/all.css';
import { phoneMasks } from '../phone-masks.js';

const $form = $('#kycForm');

if ($form.length) {
    // CSRF Token Setup for AJAX
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Initialize Select2 for all dropdowns
    function formatCountry(state) {
        if (!state.id || !state.element) {
            return state.text;
        }

        const flag = $(state.element).data('flag');
        if (!flag) {
            return state.text;
        }

        return $('<span class="select2-flag-option"></span>')
            .append(
                $('<img>', {
                    src: flag,
                    alt: '',
                    width: 24,
                    class: 'select2-flag-option__image'
                })
            )
            .append($('<span class="select2-flag-option__label"></span>').text(state.text));
    }

    $form.find('select').each(function () {
        const needsFlag = ['country_id', 'mobile_country_code'].includes($(this).attr('id'));
        $(this).select2({
            width: '100%',
            placeholder: $(this).data('placeholder'),
            allowClear: true,
            escapeMarkup: function (markup) {
                return markup;
            },
            templateResult: needsFlag ? formatCountry : undefined,
            templateSelection: needsFlag ? formatCountry : undefined
        });
    });

    // Dynamic Dropdowns logic
    $('#country_id').on('change', function () {
        const $option = $(this).find(':selected');
        const countryId = $(this).val();
        const phoneCode = $option.data('phone-code');

        if (phoneCode) {
            $('#mobile_country_code').val(phoneCode).trigger('change');
        }

        $('#state_id').html('<option value="">Loading...</option>').trigger('change');
        $('#city_select').html('<option value="">Select City</option>').trigger('change');
        $('#city_temp').show();

        if (countryId) {
            $.ajax({
                url: `/get-states/${countryId}`,
                type: 'GET',
                success: function (response) {
                    if (response.success) {
                        let options = '<option value="">State/Province</option>';
                        const selectedState = $('#state_id').data('selected');
                        response.data.forEach(function (state) {
                            options += `<option value="${state.id}" ${
                                selectedState == state.id ? 'selected' : ''
                            }>${state.name}</option>`;
                        });
                        $('#state_id').html(options).trigger('change');
                    }
                }
            });
        } else {
            $('#state_id').html('<option value="">State/Province</option>').trigger('change');
        }
    });

    $('#state_id').on('change', function () {
        const stateId = $(this).val();
        if (stateId) {
            $('#city_temp').hide();
            $('#city_select').html('<option value="">Loading...</option>').trigger('change');

            $.ajax({
                url: `/get-cities/${stateId}`,
                type: 'GET',
                success: function (response) {
                    if (response.success) {
                        let options = '<option value="">Select City</option>';
                        const selectedCity = $('#city_select').data('selected');
                        response.data.forEach(function (city) {
                            options += `<option value="${city.id}" ${
                                selectedCity == city.id ? 'selected' : ''
                            }>${city.name}</option>`;
                        });
                        $('#city_select').html(options).trigger('change');
                    }
                }
            });
        } else {
            $('#city_temp').show();
        }
    });

    $('#city_select').on('change', function () {
        $('#city_id').val($(this).val());
    });

    $('#mobile_country_code').on('change', function () {
        const $option = $(this).find(':selected');
        const isoCode = $option.data('code');
        let placeholder = phoneMasks[isoCode] || 'Enter mobile number';
        $('#mobile_number').attr('placeholder', placeholder);
        
        if ($('#mobile_number').val()) {
            $('#mobile_number').valid();
        }
    });

    // Initialize jQuery UI Datepicker for DOB
    $('#date_of_birth').datepicker({
        dateFormat: 'dd/mm/yy',
        maxDate: 0,
        changeMonth: true,
        changeYear: true,
        yearRange: "-100:+0"
    });

    // jQuery Validation
    if ($.fn?.validate) {
        $.validator.addMethod('noXss', function (value, element) {
            return this.optional(element) || /^[^<>]*$/.test(value);
        }, 'Invalid characters detected.');

        $.validator.addMethod('datePickerFormat', function (value, element) {
            return this.optional(element) || /^(0[1-9]|[12]\d|3[01])\/(0[1-9]|1[0-2])\/\d{4}$/.test(value);
        }, 'Please enter date in DD/MM/YYYY format.');

        $.validator.addMethod('phoneFormat', function (value, element) {
            return this.optional(element) || /^[0-9+() -]+$/.test(value);
        }, 'Please enter a valid phone number formatted as requested.');

        $.validator.addMethod('notAllZeros', function (value, element) {
            return this.optional(element) || !/^0+$/.test(value.replace(/\D/g, ''));
        }, 'Mobile number cannot consist only of zeros.');

        $.validator.addMethod('exactPhoneDigits', function (value, element) {
            const isoCode = $('#mobile_country_code').find(':selected').data('code');
            const mask = phoneMasks[isoCode];
            if (!mask) return true;

            const expectedDigits = (mask.match(/0/g) || []).length;
            const actualDigits = (value.replace(/\D/g, '')).length;
            return this.optional(element) || actualDigits === expectedDigits;
        }, function (params, element) {
            const isoCode = $('#mobile_country_code').find(':selected').data('code');
            const mask = phoneMasks[isoCode];
            const expectedDigits = (mask.match(/0/g) || []).length;
            return `Please enter exactly ${expectedDigits} digits.`;
        });

        $form.validate({
            ignore: ':hidden:not(#city_id)',
            rules: {
                country_id: { required: true },
                address: { required: true, noXss: true, maxlength: 255 },
                city_id: { required: true },
                state_id: { required: true },
                postal_code: { required: true, noXss: true, maxlength: 20 },
                mobile_country_code: { required: true },
                mobile_number: { 
                    required: true, 
                    phoneFormat: true, 
                    exactPhoneDigits: true,
                    notAllZeros: true,
                    minlength: 7, 
                    maxlength: 20 
                },
                date_of_birth: { required: true, datePickerFormat: true }
            },
            messages: {
                country_id: { required: 'Please select your country.' },
                address: {
                    required: 'Please enter your address.',
                    maxlength: 'Address cannot exceed 255 characters.'
                },
                city_id: { required: 'Please select your city.' },
                state_id: { required: 'Please select your state/province.' },
                postal_code: {
                    required: 'Please enter your ZIP/postal code.',
                    maxlength: 'Postal code cannot exceed 20 characters.'
                },
                mobile_country_code: { required: 'Please select country code.' },
                mobile_number: {
                    required: 'Please enter your mobile number.',
                    phoneFormat: 'Please enter a valid phone number.',
                    notAllZeros: 'Mobile number cannot consist only of zeros.',
                    minlength: 'Mobile number must be at least 7 digits.',
                    maxlength: 'Mobile number cannot exceed 20 characters.'
                    // exactPhoneDigits message is handled by the method's function
                },
                date_of_birth: {
                    required: 'Please enter your date of birth.',
                    datePickerFormat: 'Please enter date in DD/MM/YYYY format.'
                }
            },
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                
                // Specific placement for mobile number group
                if (element.attr('name') === 'mobile_country_code' || element.attr('name') === 'mobile_number') {
                    error.addClass('d-block');
                    error.appendTo(element.closest('.field').find('.mobile-error-container'));
                    return;
                }

                const $innerItem = element.closest('.field__inner-item');
                if ($innerItem.length) {
                    if (element.hasClass('select2-hidden-accessible')) {
                        error.insertAfter(element.next('.select2-container'));
                    } else {
                        $innerItem.append(error);
                    }
                    return;
                }
                if (element.hasClass('select2-hidden-accessible')) {
                    error.insertAfter(element.next('.select2-container'));
                } else {
                    element.closest('.field').append(error);
                }
            },
            highlight: function (element) {
                $(element).addClass('is-invalid').attr('aria-invalid', 'true');
                if ($(element).hasClass('select2-hidden-accessible')) {
                    $(element).next('.select2-container').find('.select2-selection').addClass('is-invalid');
                }
            },
            unhighlight: function (element) {
                $(element).removeClass('is-invalid').attr('aria-invalid', 'false');
                if ($(element).hasClass('select2-hidden-accessible')) {
                    $(element).next('.select2-container').find('.select2-selection').removeClass('is-invalid');
                }
            },
            submitHandler: function (form) {
                form.submit();
            }
        });

        // Trigger validation on Select2 change
        $form.find('select').on('select2:select', function (e) {
            $(this).valid();
        });
    }

    // Trigger on load for server-side validation recovery
    if ($('#country_id').val()) {
        $('#country_id').trigger('change');
    }
}
