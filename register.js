const passwordInput = document.querySelector("#password");
const passwordInputIcon = document.querySelector("#eye-icon");

passwordInputIcon.addEventListener('click', () => {
    const isPasswordVisible = passwordInput.type === 'text';

    passwordInput.type = isPasswordVisible ? 'password' : 'text';

    passwordInputIcon.classList.toggle('fa-eye', isPasswordVisible);
    passwordInputIcon.classList.toggle('fa-eye-slash', !isPasswordVisible);
});