const map = L.map("map").setView([42.6629, 21.1655], 13);

L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19,
    attribution: "&copy; OpenStreetMap contributors"
}).addTo(map);

let marker = null;
let selectedLocation = null;

const mapStatus = document.getElementById("mapStatus");
const clearPin = document.getElementById("clearPin");

map.on("click", function (event) {

    selectedLocation = event.latlng;

    if (marker) {
        marker.setLatLng(selectedLocation);
    } else {
        marker = L.marker(selectedLocation).addTo(map);
    }

    mapStatus.textContent =
        "Lokacioni i zgjedhur: " +
        selectedLocation.lat.toFixed(5) + ", " +
        selectedLocation.lng.toFixed(5);

    clearPin.hidden = false;
});

clearPin.addEventListener("click", function () {

    if (marker) {
        map.removeLayer(marker);
    }

    marker = null;
    selectedLocation = null;

    mapStatus.textContent = "Zgjidh lokacionin në hartë.";

    clearPin.hidden = true;
});

const photoInput = document.getElementById("photo");
const photoPreview = document.getElementById("photoPreview");

let previewUrl = null;

photoInput.addEventListener("change", function () {

    if (previewUrl) {
        URL.revokeObjectURL(previewUrl);
        previewUrl = null;
    }

    const file = photoInput.files[0];

    photoPreview.hidden = true;
    photoInput.setCustomValidity("");

    if (!file) {
        return;
    }

    if (file.size > 5 * 1024 * 1024) {
        photoInput.setCustomValidity(
            "Fotografia nuk duhet të jetë më e madhe se 5 MB."
        );

        photoInput.reportValidity();
        return;
    }

    previewUrl = URL.createObjectURL(file);

    photoPreview.src = previewUrl;
    photoPreview.hidden = false;
});

const form = document.getElementById("reportForm");

form.addEventListener("reset", function () {

    if (previewUrl) {
        URL.revokeObjectURL(previewUrl);
        previewUrl = null;
    }

    photoPreview.hidden = true;
    photoPreview.removeAttribute("src");
    photoInput.setCustomValidity("");

    clearPin.click();

});

const categoryOptions = document.getElementById("categoryOptions");
const submitButton = form.querySelector('button[type="submit"]');
const message = document.getElementById("reportMessage");

let csrfToken = "";

async function loadCategories() {

    try {
        const response = await fetch(
            "report-api.php?action=categories"
        );

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message);
        }

        csrfToken = data.csrf_token;

        categoryOptions.innerHTML = "";

        data.categories.forEach(function (category) {

            const label = document.createElement("label");
            label.className = "category-option";

            const radio = document.createElement("input");
            radio.type = "radio";
            radio.name = "kategoriaId";
            radio.value = category.id;
            radio.required = true;

            const text = document.createElement("span");
            text.textContent = category.emri;

            label.appendChild(radio);
            label.appendChild(text);

            categoryOptions.appendChild(label);
        });

        submitButton.disabled =
            !csrfToken || data.categories.length === 0;

    } catch (error) {

        categoryOptions.textContent =
            "Kategoritë nuk mund të ngarkohen.";

        submitButton.disabled = true;

    }
}

loadCategories();

form.addEventListener("submit", async function (event) {

    event.preventDefault();

    if (!csrfToken || submitButton.disabled) {
        return;
    }

    const formData = new FormData(form);

    formData.append("csrf_token", csrfToken);

    if (selectedLocation !== null) {

        const address = formData.get("lokacioni");

        const location = address +
            " (GPS: " +
            selectedLocation.lat.toFixed(5) + ", " +
            selectedLocation.lng.toFixed(5) + ")";

        if (location.length > 255) {
            message.textContent = "Lokacioni është shumë i gjatë.";
            return;
        }

        formData.set("lokacioni", location);
    }

    submitButton.disabled = true;

    message.textContent = "Duke dërguar raportimin...";

    try {

        const response = await fetch(
            "report-api.php?action=create",
            {
                method: "POST",
                body: formData
            }
        );

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message);
        }

        form.reset();

        message.textContent = data.message;
        message.style.color = "green";

    } catch (error) {

        message.textContent = error.message;
        message.style.color = "red";

    } finally {

        submitButton.disabled = !csrfToken;

    }
});