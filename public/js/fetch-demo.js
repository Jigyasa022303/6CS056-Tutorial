
document.addEventListener("DOMContentLoaded", function () {

    const modal = document.getElementById("deleteModal");
    const message = document.getElementById("delete-message");
    const confirmButton = document.getElementById("confirm-delete-btn");

    let deleteUrl = null;
    let selectedRow = null;

    // Open modal when any Delete button is clicked
    document.addEventListener("click", function (event) {

        const button = event.target.closest(".delete-task-btn");

        if (!button) return;

        deleteUrl = button.dataset.url;
        selectedRow = button.closest("tr");

        message.textContent =
            `Are you sure you want to delete "${button.dataset.title}"?`;

        modal.classList.add("open");

    });

    // Close modal
    modal.querySelectorAll(".modal-close").forEach(button => {

        button.addEventListener("click", function () {
            modal.classList.remove("open");
        });

    });

    // Confirm and delete task
    confirmButton.addEventListener("click", async function () {

        if (!deleteUrl) return;

        confirmButton.disabled = true;
        confirmButton.textContent = "Deleting...";

        try {

            await sendRequest(deleteUrl, {
                method: "POST",
                body: new URLSearchParams({
                    _method: "DELETE"
                })
            });

            if (selectedRow) {
                selectedRow.remove();
            }

            modal.classList.remove("open");

            deleteUrl = null;
            selectedRow = null;

        } catch (error) {

            alert("Unable to delete task. Please try again.");

            console.error(error);

        } finally {

            confirmButton.disabled = false;
            confirmButton.textContent = "Yes, Delete";

        }

    });

});
