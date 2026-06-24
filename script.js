// Validate registration form
function validateRegisterForm() {
    const password = document.getElementById("password");
    const confirmPassword = document.getElementById("confirm_password");

    if (password && confirmPassword && password.value !== confirmPassword.value) {
        alert("Passwords do not match!");
        return false;
    }
    return true;
}

// Validate login form
function validateLoginForm() {
    const email = document.getElementById("login_email");
    const password = document.getElementById("login_password");

    if (email && password && (email.value === "" || password.value === "")) {
        alert("⚠️ Please enter both email and password.");
        return false;
    }
    return true;
}

// Validate Admin Login Form
function validateAdminLoginForm() {
    const email = document.getElementById("log_email").value.trim();
    const password = document.getElementById("log_password").value.trim();

    if (email && password && (email === "" || password === "")) {
        alert("⚠️ Please fill in all fields email and password.");
        return false;
    }
    return true;
}

// Validate forgot password form
function validateForgotForm() {
    const email = document.getElementById("forgot_email");

    if (email && email.value === "") {
        alert("Please enter your email address.");
        return false;
    }
    return true;
}

function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector("i");

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    }
}

// Optional validation (example)
function validateLoginForm() {
    const email = document.getElementById("login_email").value;
    const password = document.getElementById("login_password").value;

    if (email.trim() === "" || password.trim() === "") {
        alert("Please fill in both email and password.");
        return false;
    }
    return true;
}

// ✅ Toggle password visibility
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector("i");

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    }
}

// ✅ Validate registration form (password match)
function validateRegisterForm() {
    const password = document.getElementById("password");
    const confirmPassword = document.getElementById("confirm_password");
    const msg = document.getElementById("passwordMatchMsg");

    if (password.value !== confirmPassword.value) {
        msg.classList.remove("d-none");
        return false;
    } else {
        msg.classList.add("d-none");
    }
    return true;
}