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