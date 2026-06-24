document.addEventListener("DOMContentLoaded", function () {

    /* =============================
        GOOGLE MAP INIT
    ============================== */
    let map, marker, autocomplete;

    window.initMap = function () {
        const defaultLocation = { lat: 28.6139, lng: 77.2090 };

        map = new google.maps.Map(document.getElementById("map"), {
            center: defaultLocation,
            zoom: 5,
        });

        marker = new google.maps.Marker({
            position: defaultLocation,
            map: map,
            draggable: true,
        });

        // Map Click
        map.addListener("click", function (e) {
            placeMarker(e.latLng);
        });

        // Marker Drag
        marker.addListener("dragend", function (e) {
            updateLatLng(e.latLng);
        });

        // Autocomplete
        const input = document.getElementById("location");

        if (input) {
            autocomplete = new google.maps.places.Autocomplete(input);

            autocomplete.addListener("place_changed", function () {
                const place = autocomplete.getPlace();

                if (!place.geometry) return;

                const location = place.geometry.location;

                map.setCenter(location);
                map.setZoom(13);

                placeMarker(location);
            });
        }
    };

    function placeMarker(location) {
        marker.setPosition(location);
        updateLatLng(location);
    }

    function updateLatLng(location) {
        document.getElementById("latitude").value = location.lat();
        document.getElementById("longitude").value = location.lng();
    }


    /* =============================
        SPACE USE + FILTER
    ============================== */
    const propertyTypeSelect = document.querySelector('select[name="property_type_id"]');
    const spaceUseContainer = document.querySelector(".space-use-container");
    const filtersContainer = document.getElementById("filters-container");

    


    /* =============================
        NEARBY
    ============================== */
    const nearbyInput = document.getElementById("nearby_name");
    const distanceBox = document.getElementById("nearby_distance_box");
    const distanceLabel = document.getElementById("distance_label");

    nearbyInput?.addEventListener("input", function () {
        const value = this.value.trim();

        if (value) {
            distanceBox.style.display = "block";
            distanceLabel.innerText = `Distance from ${value} (KM)`;
        } else {
            distanceBox.style.display = "none";
            distanceLabel.innerText = "Distance (KM)";
        }
    });


    /* =============================
        PARKING
    ============================== */
    const parkingYes = document.getElementById("parking_yes");
    const parkingNo = document.getElementById("parking_no");
    const ratioBox = document.getElementById("parking_ratio_box");

    function toggleParking() {
        if (!ratioBox) return;
        ratioBox.style.display = parkingYes?.checked ? "block" : "none";
    }

    parkingYes?.addEventListener("change", toggleParking);
    parkingNo?.addEventListener("change", toggleParking);
    toggleParking();

});


// ================= CKEDITOR =================
if (typeof CKEDITOR !== "undefined") {
    CKEDITOR.replace("description");
}