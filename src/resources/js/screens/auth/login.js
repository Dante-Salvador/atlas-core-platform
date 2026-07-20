const form = document.querySelector('[data-login-form]');

if (form) {
    const submitButton = form.querySelector('[data-login-submit]');
    const buttonText = form.querySelector('[data-login-button-text]');
    const spinner = form.querySelector('[data-login-spinner]');
    let isSubmitting = false;

    const resetSubmittingState = () => {
        isSubmitting = false;
        form.setAttribute('aria-busy', 'false');
        submitButton.disabled = false;
        submitButton.setAttribute('aria-busy', 'false');
        buttonText.textContent = 'Iniciar sesión';
        spinner.classList.add('hidden');
    };

    form.addEventListener('submit', (event) => {
        if (isSubmitting) {
            event.preventDefault();

            return;
        }

        isSubmitting = true;
        form.setAttribute('aria-busy', 'true');
        submitButton.disabled = true;
        submitButton.setAttribute('aria-busy', 'true');
        buttonText.textContent = 'Iniciando sesión...';
        spinner.classList.remove('hidden');
    });

    // Browsers may restore the previous DOM from the back-forward cache.
    // Resetting here prevents a restored login page from remaining disabled.
    window.addEventListener('pageshow', resetSubmittingState);
}

const passwordInput = document.querySelector('#password');
const passwordToggle = document.querySelector('[data-password-toggle]');
const showPasswordIcon = document.querySelector('[data-password-show-icon]');
const hidePasswordIcon = document.querySelector('[data-password-hide-icon]');

if (passwordInput && passwordToggle && showPasswordIcon && hidePasswordIcon) {
    passwordToggle.addEventListener('click', () => {
        const willShowPassword = passwordInput.type === 'password';
        const selectionStart = passwordInput.selectionStart;
        const selectionEnd = passwordInput.selectionEnd;

        passwordInput.type = willShowPassword ? 'text' : 'password';
        passwordToggle.setAttribute(
            'aria-label',
            willShowPassword ? 'Ocultar contraseña' : 'Mostrar contraseña',
        );
        passwordToggle.setAttribute('aria-pressed', String(willShowPassword));
        showPasswordIcon.classList.toggle('hidden', willShowPassword);
        hidePasswordIcon.classList.toggle('hidden', !willShowPassword);
        passwordInput.focus({ preventScroll: true });

        if (selectionStart !== null && selectionEnd !== null) {
            passwordInput.setSelectionRange(selectionStart, selectionEnd);
        }
    });
}
