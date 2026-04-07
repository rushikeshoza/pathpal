let changeStatusModel = null, currentStatus = '0';

const changeStatusModelElement = $("#changeStatusModel");
if (changeStatusModelElement.length) {
    changeStatusModel = new bootstrap.Modal(changeStatusModelElement);
    changeStatusModelElement.on("show.bs.modal", function () {
        const changeStatusActionBtn = $("#changeStatusActionBtn");
        changeStatusActionBtn.prop("disabled", false);
        $("#changeStatusTitle").removeClass("d-none");
        changeStatusActionBtn.addClass("disabled");
        $("#changeStatusFooter").removeClass("d-none");
        $("#changeStatusContent").removeClass("d-none");

        const statusDropdownElement = $("#status")?.[0];
        if (statusDropdownElement) {
            statusDropdownElement.selectedIndex = +currentStatus;

            statusDropdownElement.addEventListener("change", function (e) {
                const isDifferentValue = e.target.value != currentStatus;
                const method = isDifferentValue ? "removeClass" : "addClass";
                changeStatusActionBtn[method]("disabled");
            });
        }
    });
}

$(document).ajaxComplete(function () {
    $(".change-status-btn").on("click", function () {
        let tableId = $(this).data("table-id");
        currentStatus = $(this).data("current-status");
        let changeStatusUrl = $(this).data("change-status-url");

        $("#changeStatusActionBtn").data("table-id", tableId);
        $("#changeStatusActionBtn").data("change-status-url", changeStatusUrl);

        if (changeStatusModel) changeStatusModel.show();
        else console.error("changeStatusModel is not available!");
    });

    $(".block-user-btn").on("click", function (e) {
        e.preventDefault();
        const tableId = $(this).data("table-id");
        const actionUrl = $(this).data("block-url");
        const confirmText = $(this).data("confirm-text") || "Are you sure?";
        const actionLabel = $(this).text().trim() || "Confirm";

        if (!actionUrl) {
            return;
        }

        const modalEl = $("#confirmActionModal");
        if (!modalEl.length) {
            return;
        }

        const modal = new bootstrap.Modal(modalEl[0]);
        $("#confirmActionModalTitle").text(actionLabel);
        $("#confirmActionModalContent").text(confirmText);
        $("#confirmActionModalErrorText").addClass("d-none");
        $("#confirmActionModalFooter").removeClass("d-none");

        const confirmBtn = $("#confirmActionModalConfirmBtn");
        confirmBtn
            .text(actionLabel)
            .removeClass("disabled")
            .prop("disabled", false)
            .data("action-url", actionUrl)
            .data("table-id", tableId);

        modal.show();
    });
});

$("#confirmActionModalConfirmBtn").on("click", function () {
    $(this).prop("disabled", true);
    const actionUrl = $(this).data("action-url");
    const tableId = $(this).data("table-id");

    $.ajax({
        type: "post",
        url: actionUrl,
        data: { _method: "put" },
        headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
        success: function () {
            if (tableId) $(`#${tableId}`).DataTable().ajax.reload();
            const modalEl = $("#confirmActionModal");
            if (modalEl.length) {
                bootstrap.Modal.getInstance(modalEl[0])?.hide();
            }
        },
        error: (xhr, _, errorThrown) => {
            console.log("Error: ", xhr);
            if (xhr.status === 401) {
                location.reload();
                return;
            }
            console.log("action error:", errorThrown);
            $("#confirmActionModalContent").addClass("d-none");
            $("#confirmActionModalFooter").addClass("d-none");
            $("#confirmActionModalErrorText").removeClass("d-none");
        }
    });
});

$("#changeStatusActionBtn").on("click", function () {
    $(this).prop("disabled", true);
    let tableId = $(this).data("table-id");
    let status = $("#status")?.[0]?.value ?? '0';
    let changeStatusUrl = $(this).data("change-status-url");

    $.ajax({
        type: "post",
        url: changeStatusUrl,
        data: { status, _method: "put" },
        headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
        success: function () {
            if (tableId) $(`#${tableId}`).DataTable().ajax.reload();
            if (changeStatusModel) changeStatusModel.hide();
            else console.error("changeStatusModel is not available!");
        },
        error: (xhr, _, errorThrown) => {
            console.log("Error: ", xhr);
            if (xhr.status === 401) location.reload();
            else console.log("delete error:", errorThrown);
        }
    });
});
