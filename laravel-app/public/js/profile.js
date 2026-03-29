document.addEventListener('DOMContentLoaded', function () {
    var manualMode = document.getElementById('profile_password_mode_manual');
    var generateMode = document.getElementById('profile_password_mode_generate');
    var manualFields = document.querySelectorAll('.profile-manual-password-fields');
    var generatePanel = document.querySelector('.profile-generate-password-panel');
    var passwordInput = document.getElementById('password');
    var passwordConfirmationInput = document.getElementById('password_confirmation');
    var generatedPasswordInput = document.getElementById('profile_generated_password');
    var refreshButton = document.getElementById('profile_refresh_generated_password');
    var copyButton = document.getElementById('profile_copy_generated_password');
    var statusLabel = document.getElementById('profile_generated_password_status');

    if (!manualMode || !generateMode || !generatedPasswordInput) {
        return;
    }

    function makePassword(length) {
        var chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$%^&*';
        var result = '';
        var randomValues = new Uint32Array(length);
        window.crypto.getRandomValues(randomValues);

        for (var i = 0; i < length; i += 1) {
            result += chars[randomValues[i] % chars.length];
        }

        return result;
    }

    function setStatus(message) {
        if (statusLabel) {
            statusLabel.textContent = message;
        }
    }

    function setManualState() {
        manualFields.forEach(function (field) {
            field.classList.remove('is-hidden');
        });

        if (generatePanel) {
            generatePanel.classList.add('is-hidden');
        }

        if (passwordInput) {
            passwordInput.required = true;
            passwordInput.disabled = false;
        }

        if (passwordConfirmationInput) {
            passwordConfirmationInput.required = true;
            passwordConfirmationInput.disabled = false;
        }

        generatedPasswordInput.required = false;
        generatedPasswordInput.disabled = true;
    }

    function setGenerateState() {
        manualFields.forEach(function (field) {
            field.classList.add('is-hidden');
        });

        if (generatePanel) {
            generatePanel.classList.remove('is-hidden');
        }

        if (passwordInput) {
            passwordInput.required = false;
            passwordInput.disabled = true;
            passwordInput.value = '';
        }

        if (passwordConfirmationInput) {
            passwordConfirmationInput.required = false;
            passwordConfirmationInput.disabled = true;
            passwordConfirmationInput.value = '';
        }

        generatedPasswordInput.disabled = false;

        if (!generatedPasswordInput.value.trim()) {
            generatedPasswordInput.value = makePassword(16);
        }
    }

    function applyMode() {
        if (manualMode.checked) {
            setManualState();
            return;
        }

        setGenerateState();
    }

    manualMode.addEventListener('change', applyMode);
    generateMode.addEventListener('change', applyMode);

    if (refreshButton) {
        refreshButton.addEventListener('click', function () {
            generatedPasswordInput.value = makePassword(16);
            setStatus('Generated a new secure password.');
        });
    }

    if (copyButton) {
        copyButton.addEventListener('click', async function () {
            if (!generatedPasswordInput.value.trim()) {
                setStatus('Generate a password first.');
                return;
            }

            try {
                await navigator.clipboard.writeText(generatedPasswordInput.value);
                setStatus('Password copied to clipboard.');
            } catch (error) {
                generatedPasswordInput.focus();
                generatedPasswordInput.select();
                setStatus('Press Ctrl+C to copy the generated password.');
            }
        });
    }

    applyMode();
});
