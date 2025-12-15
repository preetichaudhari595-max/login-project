// Get checkbox toggle
const check = document.getElementById("check");

// Run only if checkbox exists
if (check) {
    check.addEventListener("change", function () {

        if (this.checked) {
            // Register form active → make register fields required
            document.getElementById("regName").required = true;
            document.getElementById("regEmail").required = true;
            document.getElementById("regPassword").required = true;

            // Disable login required
            document.getElementById("loginEmail").required = false;
            document.getElementById("loginPassword").required = false;
        } else {
            // Login form active → make login fields required
            document.getElementById("loginEmail").required = true;
            document.getElementById("loginPassword").required = true;

            // Disable register required
            document.getElementById("regName").required = false;
            document.getElementById("regEmail").required = false;
            document.getElementById("regPassword").required = false;
        }
    });
}
