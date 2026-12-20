const reportsList = document.getElementById("reportsList");
const categoryFilter = document.getElementById("categoryFilter");
const statusFilter = document.getElementById("statusFilter");
const message = document.getElementById("reportsMessage");

const categories = {};

let csrfToken = "";

const statuses = {
    "Pending": "Në pritje",
    "Approved": "Miratuar",
    "Rejected": "Refuzuar",
    "Assigned": "Caktuar",
    "In Progress": "Në proces",
    "Resolved": "Zgjidhur",
    "Closed": "Mbyllur"
};

async function loadCategories() {

    const response = await fetch(
        "report-api.php?action=categories"
    );

    const data = await response.json();

    if (!response.ok || !data.success) {
        throw new Error(data.message);
    }

    data.categories.forEach(function (category) {

        categories[category.id] = category.emri;

        const option = document.createElement("option");

        option.value = category.id;
        option.textContent = category.emri;

        categoryFilter.appendChild(option);
    });
}

async function loadReports() {

    try {

        const params = new URLSearchParams({
            action: "list",
            kategoriaId: categoryFilter.value,
            statusi: statusFilter.value
        });

        const response = await fetch(
            "report-api.php?" + params.toString()
        );

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message);
        }

        csrfToken = data.csrf_token;

        reportsList.innerHTML = "";
        message.textContent = "";

        if (data.reports.length === 0) {

            message.textContent = "Nuk u gjet asnjë raportim.";
            return;
        }

        data.reports.forEach(function (report) {

            const row = document.createElement("tr");

            addCell(row, report.titulli);
            addCell(row, categories[report.kategoriaId] || "-");
            addCell(row, report.lokacioni);
            addCell(row, report.createdAt);

            const statusCell = document.createElement("td");

            const status = document.createElement("span");

            status.textContent =
                statuses[report.statusi] || report.statusi;

            status.className =
                "status " + getStatusClass(report.statusi);

            statusCell.appendChild(status);
            row.appendChild(statusCell);

            addActions(row, report);

            reportsList.appendChild(row);
        });

    } catch (error) {

        message.textContent =
            "Raportimet nuk mund të ngarkohen.";

    }
}

function addCell(row, text) {

    const cell = document.createElement("td");

    cell.textContent = text;

    row.appendChild(cell);
}

function getStatusClass(status) {

    if (status === "Pending") {
        return "status-pending";
    }

    if (status === "In Progress") {
        return "status-progress";
    }

    if (status === "Resolved" || status === "Closed") {
        return "status-resolved";
    }

    if (status === "Rejected") {
        return "status-rejected";
    }

    return "status-default";
}

categoryFilter.addEventListener("change", loadReports);

statusFilter.addEventListener("change", loadReports);

async function initialize() {
    try {
        await loadCategories();
        await loadReports();
    } catch (error) {
        message.textContent = "Të dhënat nuk mund të ngarkohen.";
    }
}

initialize();

function addActions(row, report) {

    const cell = document.createElement("td");

    const viewButton = document.createElement("button");
    viewButton.textContent = "Shiko";
    viewButton.className = "view-button";

    viewButton.addEventListener("click", function () {
        openReport(report, false);
    });

    cell.appendChild(viewButton);

    if (report.statusi === "Pending") {

        const editButton = document.createElement("button");
        editButton.textContent = "Modifiko";
        editButton.className = "edit-button";

        editButton.addEventListener("click", function () {
            openReport(report, true);
        });

        const deleteButton = document.createElement("button");
        deleteButton.textContent = "Fshij";
        deleteButton.className = "delete-button";

        deleteButton.addEventListener("click", function () {
            deleteReport(report.id);
        });

        cell.appendChild(editButton);
        cell.appendChild(deleteButton);
    }

    row.appendChild(cell);
}
async function deleteReport(id) {

    const confirmed = confirm(
        "A jeni të sigurt që dëshironi ta fshini raportimin?"
    );

    if (!confirmed) {
        return;
    }

    const formData = new FormData();

    formData.append("id", id);
    formData.append("csrf_token", csrfToken);

    try {

        const response = await fetch(
            "report-api.php?action=delete",
            {
                method: "POST",
                body: formData
            }
        );

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message);
        }

        await loadReports();

        message.textContent = data.message;
        message.style.color = "green";

    } catch (error) {

        message.textContent = error.message;
        message.style.color = "red";

    }
}

const reportDialog = document.getElementById("reportDialog");
const editForm = document.getElementById("editReportForm");
const editCategory = document.getElementById("editCategory");
const saveReport = document.getElementById("saveReport");
const editMessage = document.getElementById("editMessage");

let editMode = false;

function openReport(report, editable) {

    editMode = editable && report.statusi === "Pending";

    document.getElementById("dialogTitle").textContent =
        editMode ? "Modifiko raportimin" : "Detajet e raportimit";

    document.getElementById("detailInfo").textContent =
        (statuses[report.statusi] || report.statusi) +
        " | " + report.createdAt;

    document.getElementById("editId").value = report.id;

    document.getElementById("editTitle").value =
        report.titulli;

    document.getElementById("editDescription").value =
        report.description;

    document.getElementById("editLocation").value =
        report.lokacioni;

    editCategory.innerHTML = "";

    Object.entries(categories).forEach(function ([id, name]) {

        const option = document.createElement("option");

        option.value = id;
        option.textContent = name;

        editCategory.appendChild(option);
    });

    editCategory.value = report.kategoriaId;

    const fields = editForm.querySelectorAll(
        'input[type="text"], textarea, select'
    );

    fields.forEach(function (field) {

        field.disabled = !editMode;

    });

    saveReport.hidden = !editMode;
    editMessage.textContent = "";



    const reportPhoto = document.getElementById("reportPhoto");
const photoMessage = document.getElementById("photoMessage");

reportPhoto.hidden = true;
reportPhoto.removeAttribute("src");
photoMessage.textContent = "";

reportPhoto.onload = function () {
    reportPhoto.hidden = false;
};

reportPhoto.onerror = function () {
    reportPhoto.hidden = true;
    photoMessage.textContent = "Fotografia nuk mund të ngarkohet.";
};

if (report.hasPhoto) {

    reportPhoto.src =
        "report-api.php?action=photo&id=" + report.id;

} else {

    photoMessage.textContent = "Nuk ka fotografi.";
}
    reportDialog.showModal();
}

document.getElementById("closeDialog")
    .addEventListener("click", function () {

        reportDialog.close();

    });

    editForm.addEventListener("submit", async function (event) {

    event.preventDefault();

    if (!editMode || saveReport.disabled) {
        return;
    }

    const formData = new FormData(editForm);

    formData.append("csrf_token", csrfToken);

    saveReport.disabled = true;

    try {

        const response = await fetch(
            "report-api.php?action=edit",
            {
                method: "POST",
                body: formData
            }
        );

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message);
        }

        reportDialog.close();

        await loadReports();

        message.textContent = data.message;
        message.style.color = "green";

    } catch (error) {

        editMessage.textContent = error.message;
        editMessage.style.color = "red";

    } finally {

        saveReport.disabled = false;

    }
});