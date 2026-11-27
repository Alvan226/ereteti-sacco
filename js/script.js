/*
  Ereteti Dairy Sacco - JavaScript for the deliveries and routes pages.
  The script checks whether the relevant page elements exist before using them.
*/

document.addEventListener("DOMContentLoaded", function () {

    // STEP 1: Validate the delivery form before submission.
    const deliveryForm = document.querySelector("#delivery-form");

    if (deliveryForm) {
        deliveryForm.addEventListener("submit", function (event) {

            const memberInput = document.querySelector("#member");
            const litresInput = document.querySelector("#litres");
            const memberMessage = document.querySelector("#member-message");
            const litresMessage = document.querySelector("#litres-message");
            const formMessage = document.querySelector("#form-message");

            // Clear previous messages.
            memberMessage.textContent = "";
            litresMessage.textContent = "";
            formMessage.textContent = "";

            let isValid = true;

            const memberNumber = memberInput.value.trim();
            const litres = Number(litresInput.value);

            // Validate member number.
            if (!/^ER-\d{4}$/i.test(memberNumber)) {
                memberMessage.textContent =
                    "Enter a valid member number, for example ER-0001.";
                isValid = false;
            }

            // Validate litres.
            if (
                litresInput.value.trim() === "" ||
                !Number.isFinite(litres) ||
                litres <= 0
            ) {
                litresMessage.textContent =
                    "Enter a litres value greater than 0.";
                isValid = false;
            }

            // Stop submission only when the details are invalid.
            if (!isValid) {
                event.preventDefault();
                formMessage.textContent =
                    "Please correct the errors above.";
            }

            // If valid, the form continues to process-delivery.php.
        });
    }

    // STEP 2: Filter routes as the user types.
    const routeSearch = document.querySelector("#route-search");

    if (routeSearch) {
        const routeSections = document.querySelectorAll("main .route-card");
        const noResultsMessage = document.querySelector("#route-no-results");

        routeSearch.addEventListener("input", function () {

            const searchText = routeSearch.value.toLowerCase().trim();
            let visibleRoutes = 0;

            for (let i = 0; i < routeSections.length; i++) {

                const routeText =
                    routeSections[i].textContent.toLowerCase();

                const matches = routeText.includes(searchText);

                routeSections[i].hidden = !matches;

                if (matches) {
                    visibleRoutes++;
                }
            }

            if (noResultsMessage) {
                noResultsMessage.hidden = visibleRoutes !== 0;
            }
        });
    }

    // STEP 3: Calculate accepted litres.
    const acceptedTotal = document.querySelector("#accepted-total");

    if (acceptedTotal) {
        const deliveryRows = document.querySelectorAll("table tbody tr");
        let totalLitres = 0;

        for (let i = 0; i < deliveryRows.length; i++) {

            const cells = deliveryRows[i].querySelectorAll("td");

            if (cells.length > 4 && cells[4].textContent.trim() === "Yes") {

                const litres = Number.parseFloat(cells[3].textContent);

                if (Number.isFinite(litres)) {
                    totalLitres += litres;
                }
            }
        }

        acceptedTotal.textContent = totalLitres.toFixed(2);
    }

});