
function togglePassword(inputId, iconId) {

    const password = document.getElementById(inputId);
    const eyeIcon = document.getElementById(iconId);

    if (password.type === "password") {

        password.type = "text";
        eyeIcon.classList.remove("bi-eye");
        eyeIcon.classList.add("bi-eye-slash");

    } else {

        password.type = "password";
        eyeIcon.classList.remove("bi-eye-slash");
        eyeIcon.classList.add("bi-eye");

    }
}
