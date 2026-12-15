
console.log("tasks.js loaded");

// Get HTML elements
const searchInput = document.getElementById("search");
const tableBody = document.querySelector("table tbody");
const paginationContainer = document.getElementById("pagination-container");

// Controller for cancelling previous requests
let controller = null;
let timeoutId = null;

// Load tasks when searching
searchInput.addEventListener("input", function () {
    clearTimeout(timeoutId);

    timeoutId = setTimeout(function () {
        const params = new URLSearchParams();

        params.set("search", searchInput.value);

        loadTasks(`/tasks?${params}`);
    }, 300);
});

// Load tasks using AJAX
async function loadTasks(url) {

    // Cancel previous request
    if (controller) {
        controller.abort();
    }

    controller = new AbortController();

    try {

        const response = await fetch(url, {
            headers: {
                Accept: "application/json",
                "X-Requested-With": "XMLHttpRequest"
            },
            signal: controller.signal
        });

        if (!response.ok) {
            throw new Error("Server error: " + response.status);
        }

        const result = await response.json();

        // Render paginated task data
        renderTable(result.data);

        // Render pagination links
        renderPagination(result);

    } catch (error) {

        if (error.name === "AbortError") {
            return;
        }

        console.error("Task loading error:", error);
    }
}

// Display tasks inside the table
function renderTable(tasks) {

    tableBody.innerHTML = "";

    if (!tasks || tasks.length === 0) {

        tableBody.innerHTML = `
            <tr>
                <td colspan="4">
                    <div class="empty-state">
                        <h3>No tasks found</h3>
                        <p>Try another search.</p>
                    </div>
                </td>
            </tr>
        `;

        return;
    }

    tasks.forEach(task => {

        const row = document.createElement("tr");

        const status = String(task.status ?? "")
            .replaceAll("_", " ")
            .replace(/\b\w/g, letter => letter.toUpperCase());

        const dueDate = task.due_date
            ? new Date(task.due_date).toLocaleDateString()
            : "Not set";

        row.innerHTML = `
            <td>
                <strong>${escapeHtml(task.title)}</strong>
            </td>

            <td>
                <span class="badge badge-${escapeHtml(task.status)}">
                    ${escapeHtml(status)}
                </span>
            </td>

            <td>${escapeHtml(dueDate)}</td>

            <td>
                <div class="actions">

                    <a href="/tasks/${task.id}"
                        class="btn btn-outline">
                        View
                    </a>

                    <a href="/tasks/${task.id}/edit"
                        class="btn btn-secondary">
                        Edit
                    </a>

                    <button type="button"
                        class="btn btn-danger delete-task-btn"
                        data-url="/tasks/${task.id}"
                        data-title="${escapeHtml(task.title)}">
                        Delete
                    </button>

                </div>
            </td>
        `;

        tableBody.appendChild(row);
    });
}

// Display pagination controls
function renderPagination(result) {

    paginationContainer.innerHTML = "";

    if (result.last_page <= 1) {
        return;
    }

    // Previous button
    if (result.prev_page_url) {

        const previousButton = document.createElement("button");

        previousButton.type = "button";
        previousButton.textContent = "Previous";
        previousButton.className = "btn btn-outline";

        previousButton.addEventListener("click", function () {
            loadTasks(result.prev_page_url);
        });

        paginationContainer.appendChild(previousButton);
    }

    // Current page information
    const pageInfo = document.createElement("span");

    pageInfo.textContent =
        ` Page ${result.current_page} of ${result.last_page} `;

    paginationContainer.appendChild(pageInfo);

    // Next button
    if (result.next_page_url) {

        const nextButton = document.createElement("button");

        nextButton.type = "button";
        nextButton.textContent = "Next";
        nextButton.className = "btn btn-outline";

        nextButton.addEventListener("click", function () {
            loadTasks(result.next_page_url);
        });

        paginationContainer.appendChild(nextButton);
    }
}

// Escape HTML characters
function escapeHtml(value) {

    return String(value ?? "").replace(/[&<>"']/g, character => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[character]);
}
