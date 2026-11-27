import "./bootstrap";

window.attendanceLocation = {
    latitude: null,
    longitude: null,
    accuracy: null,
    distance: null,
    ready: false,
};

window.getAttendanceLocation = function () {
    const state = window.attendanceLocation;

    if (!navigator.geolocation) {
        alert("Browser Anda tidak mendukung GPS.");
        return;
    }

    navigator.geolocation.getCurrentPosition(
        (position) => {
            state.latitude = position.coords.latitude;
            state.longitude = position.coords.longitude;
            state.accuracy = position.coords.accuracy;
            state.ready = true;

            // Menghitung jarak akan dilakukan oleh fungsi di Blade
            window.dispatchEvent(
                new CustomEvent("gps-updated", {
                    detail: state,
                }),
            );
        },
        (error) => {
            state.ready = false;

            window.dispatchEvent(
                new CustomEvent("gps-error", {
                    detail: error.message,
                }),
            );
        },
        {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 0,
        },
    );
};

window.getAttendanceLocation();
