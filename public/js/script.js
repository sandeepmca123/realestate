document.addEventListener("DOMContentLoaded", function () {

    // =======================
    // SAFE SELECTOR
    // =======================
    const get = (id) => document.getElementById(id);

    // const latitudeInput = get("latitude");
    // const longitudeInput = get("longitude");
    // const locationInput = get("location");

    // // =======================
    // // GOOGLE MAP (SAFE)
    // // =======================
    // if (typeof google !== "undefined" && get("map")) {

    //     let map = new google.maps.Map(get("map"), {
    //         center: { lat: 28.6139, lng: 77.209 },
    //         zoom: 5,
    //     });

    //     let marker;

    //     map.addListener("click", (e) => {
    //         placeMarker(e.latLng);
    //     });

    //     function placeMarker(latLng) {
    //         if (marker) marker.setMap(null);

    //         marker = new google.maps.Marker({
    //             position: latLng,
    //             map: map,
    //         });

    //         if (latitudeInput) latitudeInput.value = latLng.lat();
    //         if (longitudeInput) longitudeInput.value = latLng.lng();
    //     }

    //     if (locationInput) {
    //         const autocomplete = new google.maps.places.Autocomplete(locationInput);

    //         autocomplete.addListener("place_changed", function () {
    //             const place = autocomplete.getPlace();
    //             if (!place.geometry) return;

    //             map.setCenter(place.geometry.location);
    //             map.setZoom(18);

    //             placeMarker(place.geometry.location);
    //         });
    //     }
    // }

    // ==========================================
    // NEARBY (SAFE)
    // ==========================================
    const nearbyInput = get("nearby_name");
    const distanceBox = get("nearby_distance_box");

    if (nearbyInput && distanceBox) {
        nearbyInput.addEventListener("input", function () {
            distanceBox.style.display = this.value ? "block" : "none";
        });
    }

    // ==========================================
    // CKEDITOR (SAFE)
    // ==========================================
    if (typeof CKEDITOR !== "undefined") {

        ["description", "property_overview", "about_owner"].forEach(id => {
            if (get(id)) CKEDITOR.replace(id);
        });
    }

});