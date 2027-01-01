// Checks the Register form in the browser before it is sent.
// The server checks everything again (AuthService::register), because browser checks can be skipped.
function validate() {
    var ok = true;

    function show(id, message) {
        document.getElementById(id).textContent = message;
        if (message !== "") { ok = false; }
    }

    var name     = document.getElementById("name").value.trim();
    var email    = document.getElementById("email").value.trim();
    var password = document.getElementById("password").value;
    var confirm  = document.getElementById("confirm_password").value;
    var terms    = document.getElementById("terms").checked;

    show("name_error",     (name.length < 2 || name.length > 50) ? "Name must be 2 to 50 characters." : "");
    show("email_error",    /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) ? "" : "Enter a valid email address.");
    show("password_error", (password.length < 8 || !/[A-Za-z]/.test(password) || !/[0-9]/.test(password))
                             ? "At least 8 characters, with letters and numbers." : "");
    show("confirm_error",  password === confirm ? "" : "The passwords do not match.");
    show("checkbox_error", terms ? "" : "You must accept the terms.");

    return ok;      // false stops the form from being sent
}