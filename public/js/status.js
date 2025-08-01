document.addEventListener("DOMContentLoaded", function () {
    const statusSpan = document.getElementById("shipping-status");
    const pickupId = document.getElementById("pickup-id")?.value;

    let currentStatus = statusSpan?.textContent;

    if (statusSpan && pickupId) {
        function refreshShippingStatus() {
            fetch(`/pickup/status/get/${pickupId}`)
                .then((res) => res.json())
                .then((data) => {
                    if (data.shipping_status !== currentStatus) {
                        currentStatus = data.shipping_status;
                        statusSpan.textContent = currentStatus;
                    }
                })
                .catch((err) => console.error("Failed to fetch status:", err));
        }

        // Auto cek setiap 3 detik
        setInterval(refreshShippingStatus, 1000);
    }
});
