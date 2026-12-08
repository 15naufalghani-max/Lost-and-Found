/**
 * Interaksi frontend-only halaman Profil SEEKLY.
 * Tidak mengirim permintaan AJAX maupun mengubah database.
 */

const MAX_AVATAR_BYTES = 2 * 1024 * 1024; // 2 MB
const ALLOWED_AVATAR_TYPES = ['image/jpeg', 'image/png'];
const MOCK_TAKEN_USERNAMES = ['admin', 'seekly', 'operator', 'pj_fik', 'upnvj'];

function initNavbarMenus() {
    const menus = document.querySelectorAll('.nav-notif, .nav-user, .mobile-menu--auth');
    if (!menus.length) return;

    document.addEventListener('click', (event) => {
        menus.forEach((menu) => {
            if (menu.open && !menu.contains(event.target)) {
                menu.open = false;
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            menus.forEach((menu) => {
                menu.open = false;
            });
        }
    });
}

function getInitial(name) {
    const trimmed = (name || '').trim();
    return trimmed ? trimmed.charAt(0).toUpperCase() : 'U';
}

function getFirstName(name) {
    const trimmed = (name || '').trim();
    if (!trimmed) return 'Pengguna';
    return trimmed.split(/\s+/)[0];
}

function normalizeHandle(raw) {
    return (raw || '').trim().replace(/^@+/, '');
}

function initProfilePage() {
    const form = document.querySelector('[data-profile-form]');
    if (!form) return;

    const nameInput = form.querySelector('#profile-name');
    const usernameInput = form.querySelector('#profile-username');
    const whatsappInput = form.querySelector('#profile-whatsapp');
    const lineInput = form.querySelector('#profile-line');

    const avatarInput = document.querySelector('#profile-avatar-input');
    const avatarTriggerBtns = document.querySelectorAll('[data-avatar-trigger]');
    const avatarImg = document.querySelector('[data-avatar-img]');
    const avatarInitial = document.querySelector('[data-avatar-initial]');
    const photoError = document.querySelector('[data-photo-error]');

    const sidebarName = document.querySelector('[data-sidebar-name]');
    const sidebarUsername = document.querySelector('[data-sidebar-username]');

    const navAvatarImg = document.querySelector('[data-nav-avatar-img]');
    const navAvatarInitial = document.querySelector('[data-nav-avatar-initial]');
    const navFirstName = document.querySelector('[data-nav-first-name]');

    const usernameHelper = document.querySelector('[data-username-helper]');
    const whatsappHelper = document.querySelector('[data-whatsapp-helper]');
    const lineHelper = document.querySelector('[data-line-helper]');

    const statusText = document.querySelector('[data-profile-status]');
    const cancelBtn = document.querySelector('[data-profile-cancel]');
    const saveBtn = document.querySelector('[data-profile-save]');
    const reminderBanner = document.querySelector('[data-contact-reminder]');
    const toast = document.querySelector('[data-profile-toast]');
    const toastCloseBtn = document.querySelector('[data-toast-close]');

    const reportsToggleBtn = document.querySelector('[data-open-reports]');
    const historyDetails = document.querySelector('#riwayat-laporan');

    const textInputs = [nameInput, usernameInput, whatsappInput, lineInput].filter(Boolean);

    let baseline = {
        name: nameInput ? nameInput.value : '',
        username: usernameInput ? usernameInput.value : '',
        whatsapp: whatsappInput ? whatsappInput.value : '',
        line: lineInput ? lineInput.value : '',
        avatarDataUrl: '',
    };

    let pendingAvatarDataUrl = '';
    let hasSavedOnce = false;

    const defaultHelpers = {
        username: usernameHelper ? usernameHelper.textContent : '',
        whatsapp: whatsappHelper ? whatsappHelper.textContent : '',
        line: lineHelper ? lineHelper.textContent : '',
    };

    function setHelper(el, text, variant) {
        if (!el) return;
        el.textContent = text;
        el.classList.remove('profile-helper--success', 'profile-helper--error');
        if (variant === 'success') el.classList.add('profile-helper--success');
        if (variant === 'error') el.classList.add('profile-helper--error');
    }

    function validateField(input) {
        if (!input) return true;
        const val = input.value.trim();

        if (input === nameInput) {
            if (!val) {
                input.classList.add('profile-input--invalid');
                return false;
            }
            input.classList.remove('profile-input--invalid');
            return true;
        }

        if (input === usernameInput) {
            const handle = normalizeHandle(val);
            const isModified = input.value !== baseline.username;

            if (!val) {
                input.classList.remove('profile-input--invalid');
                setHelper(usernameHelper, defaultHelpers.username);
                return true;
            }

            if (/\s/.test(val) || !/^[a-zA-Z0-9._]{3,30}$/.test(handle)) {
                input.classList.add('profile-input--invalid');
                setHelper(
                    usernameHelper,
                    'Username 3–30 karakter (huruf, angka, titik, atau garis bawah, tanpa spasi).',
                    'error'
                );
                return false;
            }

            if (isModified && MOCK_TAKEN_USERNAMES.includes(handle.toLowerCase())) {
                input.classList.add('profile-input--invalid');
                setHelper(usernameHelper, '✕ Username sudah dipakai (simulasi frontend).', 'error');
                return false;
            }

            input.classList.remove('profile-input--invalid');
            if (isModified) {
                setHelper(usernameHelper, '✓ Username tersedia (simulasi frontend).', 'success');
            } else {
                setHelper(usernameHelper, defaultHelpers.username);
            }
            return true;
        }

        if (input === whatsappInput) {
            if (!val) {
                input.classList.remove('profile-input--invalid');
                setHelper(whatsappHelper, defaultHelpers.whatsapp);
                return true;
            }

            const digitsOnly = val.replace(/[\s-]/g, '');
            if (!/^(08|62)\d{7,13}$/.test(digitsOnly)) {
                input.classList.add('profile-input--invalid');
                setHelper(whatsappHelper, 'Nomor WhatsApp harus diawali 08 atau 62 (minimal 9 digit).', 'error');
                return false;
            }

            input.classList.remove('profile-input--invalid');
            setHelper(whatsappHelper, defaultHelpers.whatsapp);
            return true;
        }

        if (input === lineInput) {
            if (!val) {
                input.classList.remove('profile-input--invalid');
                setHelper(lineHelper, defaultHelpers.line);
                return true;
            }

            if (/\s/.test(val)) {
                input.classList.add('profile-input--invalid');
                setHelper(lineHelper, 'ID LINE tidak boleh mengandung spasi.', 'error');
                return false;
            }

            input.classList.remove('profile-input--invalid');
            setHelper(lineHelper, defaultHelpers.line);
            return true;
        }

        return true;
    }

    function applyAvatarPreview(dataUrl, nameForInitial) {
        const initial = getInitial(nameForInitial);

        if (avatarInitial) avatarInitial.textContent = initial;
        if (navAvatarInitial) navAvatarInitial.textContent = initial;

        if (dataUrl) {
            if (avatarImg) {
                avatarImg.src = dataUrl;
                avatarImg.hidden = false;
            }
            if (avatarInitial) avatarInitial.hidden = true;
        } else {
            if (avatarImg) {
                avatarImg.removeAttribute('src');
                avatarImg.hidden = true;
            }
            if (avatarInitial) avatarInitial.hidden = false;
        }
    }

    function applySavedNavbarPreview(dataUrl, nameValue) {
        const initial = getInitial(nameValue);
        if (navFirstName) navFirstName.textContent = getFirstName(nameValue);
        if (navAvatarInitial) navAvatarInitial.textContent = initial;

        if (dataUrl) {
            if (navAvatarImg) {
                navAvatarImg.src = dataUrl;
                navAvatarImg.hidden = false;
            }
            if (navAvatarInitial) navAvatarInitial.hidden = true;
        } else {
            if (navAvatarImg) {
                navAvatarImg.removeAttribute('src');
                navAvatarImg.hidden = true;
            }
            if (navAvatarInitial) navAvatarInitial.hidden = false;
        }
    }

    function updateFormState() {
        let changes = 0;
        let allValid = true;

        const fieldPairs = [
            [nameInput, baseline.name],
            [usernameInput, baseline.username],
            [whatsappInput, baseline.whatsapp],
            [lineInput, baseline.line],
        ];

        fieldPairs.forEach(([input, baseVal]) => {
            if (!input) return;
            const isDirty = input.value !== baseVal;
            input.classList.toggle('profile-input--dirty', isDirty);
            if (isDirty) changes += 1;
            if (!validateField(input)) allValid = false;
        });

        if (pendingAvatarDataUrl !== baseline.avatarDataUrl) {
            changes += 1;
        }

        if (changes > 0) {
            if (statusText) statusText.textContent = `${changes} perubahan belum disimpan`;
            if (cancelBtn) cancelBtn.hidden = false;
            if (saveBtn) saveBtn.disabled = !allValid;
        } else {
            if (statusText) {
                statusText.textContent = hasSavedOnce
                    ? 'Semua perubahan tersimpan (pratinjau frontend)'
                    : 'Belum ada perubahan';
            }
            if (cancelBtn) cancelBtn.hidden = true;
            if (saveBtn) saveBtn.disabled = true;
        }
    }

    textInputs.forEach((input) => {
        input.addEventListener('input', () => {
            if (toast && !toast.hidden) toast.hidden = true;
            updateFormState();
        });
    });

    avatarTriggerBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (avatarInput) avatarInput.click();
        });
    });

    if (avatarInput) {
        avatarInput.addEventListener('change', () => {
            const file = avatarInput.files && avatarInput.files[0];
            if (!file) return;

            if (photoError) {
                photoError.hidden = true;
                photoError.textContent = '';
            }

            if (!ALLOWED_AVATAR_TYPES.includes(file.type)) {
                if (photoError) {
                    photoError.textContent = 'Format foto harus JPG atau PNG.';
                    photoError.hidden = false;
                }
                avatarInput.value = '';
                return;
            }

            if (file.size > MAX_AVATAR_BYTES) {
                if (photoError) {
                    photoError.textContent = 'Ukuran foto maksimal 2 MB.';
                    photoError.hidden = false;
                }
                avatarInput.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = (e) => {
                pendingAvatarDataUrl = typeof e.target?.result === 'string' ? e.target.result : '';
                applyAvatarPreview(pendingAvatarDataUrl, nameInput ? nameInput.value : '');
                if (toast && !toast.hidden) toast.hidden = true;
                updateFormState();
            };
            reader.readAsDataURL(file);
        });
    }

    if (cancelBtn) {
        cancelBtn.addEventListener('click', () => {
            if (nameInput) nameInput.value = baseline.name;
            if (usernameInput) usernameInput.value = baseline.username;
            if (whatsappInput) whatsappInput.value = baseline.whatsapp;
            if (lineInput) lineInput.value = baseline.line;

            pendingAvatarDataUrl = baseline.avatarDataUrl;
            if (avatarInput) avatarInput.value = '';
            if (photoError) {
                photoError.hidden = true;
                photoError.textContent = '';
            }

            applyAvatarPreview(baseline.avatarDataUrl, baseline.name);
            updateFormState();
        });
    }

    form.addEventListener('submit', (event) => {
        event.preventDefault();

        let allValid = true;
        textInputs.forEach((input) => {
            if (!validateField(input)) allValid = false;
        });

        if (!allValid) {
            updateFormState();
            return;
        }

        // Simulasi penyimpanan frontend-only (tanpa request server / database)
        baseline = {
            name: nameInput ? nameInput.value.trim() : '',
            username: usernameInput ? usernameInput.value.trim() : '',
            whatsapp: whatsappInput ? whatsappInput.value.trim() : '',
            line: lineInput ? lineInput.value.trim() : '',
            avatarDataUrl: pendingAvatarDataUrl,
        };

        if (nameInput) nameInput.value = baseline.name;
        if (usernameInput) usernameInput.value = baseline.username;
        if (whatsappInput) whatsappInput.value = baseline.whatsapp;
        if (lineInput) lineInput.value = baseline.line;

        if (sidebarName) {
            sidebarName.textContent = baseline.name || 'Pengguna';
        }

        if (sidebarUsername) {
            const handle = normalizeHandle(baseline.username);
            sidebarUsername.textContent = handle ? `@${handle}` : '@username belum diatur';
        }

        applyAvatarPreview(baseline.avatarDataUrl, baseline.name);
        applySavedNavbarPreview(baseline.avatarDataUrl, baseline.name);

        if (reminderBanner) {
            const hasContact = Boolean(baseline.whatsapp || baseline.line);
            reminderBanner.hidden = hasContact;
        }

        hasSavedOnce = true;
        updateFormState();

        if (toast) {
            toast.hidden = false;
            toast.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    });

    if (toastCloseBtn && toast) {
        toastCloseBtn.addEventListener('click', () => {
            toast.hidden = true;
        });
    }

    if (reportsToggleBtn && historyDetails) {
        reportsToggleBtn.addEventListener('click', () => {
            historyDetails.open = true;
            historyDetails.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    }

    updateFormState();
}

document.addEventListener('DOMContentLoaded', () => {
    initNavbarMenus();
    initProfilePage();
});
