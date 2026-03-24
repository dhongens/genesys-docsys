document.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery && typeof window.jQuery.fn.foundation === 'function') {
        window.jQuery(document).foundation();
    }

    const appLayout = document.querySelector('[data-app-layout]');
    const sidebarToggle = document.getElementById('sidebar_toggle');
    const brandShell = document.querySelector('[data-logo-mode-target]');
    const brandCopy = document.querySelector('[data-brand-copy]');
    const brandWideLogo = document.querySelector('[data-brand-wide-logo]');
    const sidebarStorageKey = 'genesys.sidebar.collapsed';

    function applySidebarState(isCollapsed) {
        if (!appLayout || !sidebarToggle) {
            return;
        }

        appLayout.classList.toggle('sidebar-collapsed', isCollapsed);
        sidebarToggle.setAttribute('aria-expanded', String(!isCollapsed));
    }

    if (appLayout && sidebarToggle) {
        applySidebarState(window.localStorage.getItem(sidebarStorageKey) === 'true');

        sidebarToggle.addEventListener('click', function () {
            const isCollapsed = !appLayout.classList.contains('sidebar-collapsed');

            applySidebarState(isCollapsed);
            window.localStorage.setItem(sidebarStorageKey, String(isCollapsed));
        });
    }

    if (brandShell && brandWideLogo) {
        const wideLogoProbe = new Image();

        wideLogoProbe.addEventListener('load', function () {
            const isWideLogo = wideLogoProbe.naturalWidth > wideLogoProbe.naturalHeight * 1.8;

            brandShell.classList.toggle('is-wide-logo', isWideLogo);
            brandWideLogo.hidden = !isWideLogo;

            if (brandCopy) {
                brandCopy.hidden = isWideLogo;
            }
        });

        wideLogoProbe.src = brandWideLogo.getAttribute('src');
    }

    const manualOption = document.getElementById('password_mode_manual');
    const generateOption = document.getElementById('password_mode_generate');

    if (!manualOption || !generateOption) {
        return;
    }

    const manualFields = Array.from(document.querySelectorAll('.manual-password-fields input'));
    const generatedPasswordInput = document.getElementById('generated_password');
    const generatedPanel = document.querySelector('.generate-password-panel');
    const refreshButton = document.getElementById('refresh_generated_password');
    const copyButton = document.getElementById('copy_generated_password');
    const statusNode = document.getElementById('generated_password_status');
    const passwordChars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$%^&*';

    function createPassword(length) {
        const size = length || 16;
        const array = new Uint32Array(size);
        window.crypto.getRandomValues(array);

        return Array.from(array, function (value) {
            return passwordChars[value % passwordChars.length];
        }).join('');
    }

    function syncMode() {
        const isManual = manualOption.checked;

        manualFields.forEach(function (field) {
            field.disabled = !isManual;
            field.required = isManual;

            if (!isManual) {
                field.value = '';
            }
        });

        generatedPasswordInput.disabled = isManual;

        document.querySelectorAll('.manual-password-fields').forEach(function (section) {
            section.hidden = !isManual;
        });

        generatedPanel.hidden = isManual;
        refreshButton.disabled = isManual;
        copyButton.disabled = isManual;

        if (!isManual && !generatedPasswordInput.value) {
            generatedPasswordInput.value = createPassword();
        }

        statusNode.textContent = isManual
            ? 'Manual password mode enabled. Password and confirm password fields are active.'
            : 'Generate mode enabled. Refresh to create a new secure password or Copy to share it.';
    }

    refreshButton.addEventListener('click', function () {
        generatedPasswordInput.value = createPassword();
        statusNode.textContent = 'A new secure password has been generated.';
    });

    copyButton.addEventListener('click', async function () {
        if (!generatedPasswordInput.value) {
            generatedPasswordInput.value = createPassword();
        }

        try {
            await navigator.clipboard.writeText(generatedPasswordInput.value);
        } catch (error) {
            generatedPasswordInput.select();
            document.execCommand('copy');
        }

        statusNode.textContent = 'Generated password copied to clipboard.';
    });

    manualOption.addEventListener('change', syncMode);
    generateOption.addEventListener('change', syncMode);

    syncMode();
});
