hideShowPlanPriceSecrion();

$('#trial_plan').on('change', function () {
    hideShowPlanPriceSecrion();
});

function hideShowPlanPriceSecrion() {
    if ($('#trial_plan').val() === "0") {
        $('#price_section').show();
    } else {
        $('#price_section').hide();
    }
}