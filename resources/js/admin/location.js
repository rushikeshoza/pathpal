$("#country-select").on("change", function () {
    const url = $(this).children("option:selected").data("state-url");

    $.ajax({
        url,
        type: "get",
        headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
        success: function (states) {
            const stateSelectElem = $("#state-select");
            stateSelectElem.children().remove();

            for (const state of states) {
                let option = document.createElement("option");
                option.value = state.id;
                option.textContent = state.name;
                stateSelectElem.append(option);
            }
        },
        error: (xhr, _, errorThrown) => {
            console.log("Error: ", xhr);
            if (xhr.status === 401) location.reload();
            else console.log("delete error:", errorThrown);
        }
    });
});
