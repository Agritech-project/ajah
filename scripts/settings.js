/* ===================================================================
   AgriTech — Settings client logic
   All requests go to settings.php with an `action` field; the server
   is the source of truth for validation (this file only does basic
   client-side checks for a snappier UI).
   =================================================================== */

(function () {

    const ENDPOINT = "settings.php";

    const els = {
        pageStatus: document.getElementById("page-status"),
        sidebarName: document.getElementById("sidebar-name"),

        profileForm: document.getElementById("profile-form"),
        fullName: document.getElementById("fullName"),
        email: document.getElementById("email"),
        phone: document.getElementById("phone"),
        profileMsg: document.getElementById("profile-msg"),

        passwordForm: document.getElementById("password-form"),
        currentPassword: document.getElementById("currentPassword"),
        newPassword: document.getElementById("newPassword"),
        confirmPassword: document.getElementById("confirmPassword"),
        passwordMsg: document.getElementById("password-msg"),

        notifyEmail: document.getElementById("notify-email"),
        notifySms: document.getElementById("notify-sms"),
        notifySave: document.getElementById("notify-save"),
        notifyMsg: document.getElementById("notify-msg"),

        addressList: document.getElementById("address-list"),
        addAddressBtn: document.getElementById("add-address-btn"),
        addressForm: document.getElementById("address-form"),
        addrLabel: document.getElementById("addr-label"),
        addrPhone: document.getElementById("addr-phone"),
        addrLine: document.getElementById("addr-line"),
        addrCity: document.getElementById("addr-city"),
        cancelAddress: document.getElementById("cancel-address"),
        addressMsg: document.getElementById("address-msg"),
    };

    function setMsg(el, text, type) {
        el.textContent = text || "";
        el.className = "form-msg" + (type ? " " + type : "");
    }

    function escapeHtml(str) {
        const div = document.createElement("div");
        div.textContent = str;
        return div.innerHTML;
    }

    async function api(action, payload) {
        const res = await fetch(ENDPOINT, {
            method: "POST",
            credentials: "same-origin",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ action, ...payload }),
        });
        const data = await res.json();
        if (!res.ok || data.error) {
            throw new Error(data.error || "Something went wrong.");
        }
        return data;
    }

    // ---------- initial load ----------

    async function loadSettings() {
        try {
            const res = await fetch(`${ENDPOINT}?action=get_settings`, { credentials: "same-origin" });
            const data = await res.json();

            if (!res.ok || data.error) {
                throw new Error(data.error || "Could not load your settings.");
            }

            els.sidebarName.textContent = data.profile.full_name;
            els.fullName.value = data.profile.full_name;
            els.email.value = data.profile.email;
            els.phone.value = data.profile.phone;

            els.notifyEmail.checked = !!data.notifications.email_updates;
            els.notifySms.checked = !!data.notifications.sms_updates;

            renderAddresses(data.addresses);
        } catch (err) {
            setMsg(els.pageStatus, err.message, "error");
        }
    }

    // ---------- profile ----------

    els.profileForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        setMsg(els.profileMsg, "Saving…");

        try {
            await api("update_profile", {
                fullName: els.fullName.value.trim(),
                email: els.email.value.trim(),
                phone: els.phone.value.trim(),
            });
            setMsg(els.profileMsg, "Saved.", "success");
            els.sidebarName.textContent = els.fullName.value.trim();
        } catch (err) {
            setMsg(els.profileMsg, err.message, "error");
        }
    });

    // ---------- password ----------

    els.passwordForm.addEventListener("submit", async (e) => {
        e.preventDefault();

        if (els.newPassword.value !== els.confirmPassword.value) {
            setMsg(els.passwordMsg, "New passwords don't match.", "error");
            return;
        }
        if (els.newPassword.value.length < 8) {
            setMsg(els.passwordMsg, "New password must be at least 8 characters.", "error");
            return;
        }

        setMsg(els.passwordMsg, "Updating…");

        try {
            await api("change_password", {
                currentPassword: els.currentPassword.value,
                newPassword: els.newPassword.value,
            });
            setMsg(els.passwordMsg, "Password updated.", "success");
            els.passwordForm.reset();
        } catch (err) {
            setMsg(els.passwordMsg, err.message, "error");
        }
    });

    // ---------- notifications ----------

    els.notifySave.addEventListener("click", async () => {
        setMsg(els.notifyMsg, "Saving…");

        try {
            await api("update_notifications", {
                emailUpdates: els.notifyEmail.checked,
                smsUpdates: els.notifySms.checked,
            });
            setMsg(els.notifyMsg, "Preferences saved.", "success");
        } catch (err) {
            setMsg(els.notifyMsg, err.message, "error");
        }
    });

    // ---------- addresses ----------

    function renderAddresses(addresses) {
        els.addressList.innerHTML = "";

        if (addresses.length === 0) {
            els.addressList.innerHTML = '<p class="empty-msg">No saved addresses yet.</p>';
            return;
        }

        addresses.forEach((addr) => {
            const card = document.createElement("div");
            card.className = "address-card";
            card.innerHTML = `
                <div>
                    <h5>${escapeHtml(addr.label)}</h5>
                    <p>${escapeHtml(addr.address_line)}, ${escapeHtml(addr.city)}</p>
                    <p>${escapeHtml(addr.phone)}</p>
                </div>
                <div class="address-actions">
                    <button type="button" data-id="${addr.address_id}" title="Delete">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
            `;
            card.querySelector("button").addEventListener("click", () => deleteAddress(addr.address_id));
            els.addressList.appendChild(card);
        });
    }

    async function deleteAddress(addressId) {
        if (!confirm("Remove this address?")) return;

        try {
            await api("delete_address", { addressId });
            loadSettings();
        } catch (err) {
            setMsg(els.addressMsg, err.message, "error");
        }
    }

    els.addAddressBtn.addEventListener("click", () => {
        els.addressForm.classList.remove("hidden");
        els.addAddressBtn.classList.add("hidden");
    });

    els.cancelAddress.addEventListener("click", () => {
        els.addressForm.reset();
        els.addressForm.classList.add("hidden");
        els.addAddressBtn.classList.remove("hidden");
        setMsg(els.addressMsg, "");
    });

    els.addressForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        setMsg(els.addressMsg, "Saving…");

        try {
            await api("add_address", {
                label: els.addrLabel.value.trim(),
                phone: els.addrPhone.value.trim(),
                addressLine: els.addrLine.value.trim(),
                city: els.addrCity.value.trim(),
            });
            setMsg(els.addressMsg, "");
            els.addressForm.reset();
            els.addressForm.classList.add("hidden");
            els.addAddressBtn.classList.remove("hidden");
            loadSettings();
        } catch (err) {
            setMsg(els.addressMsg, err.message, "error");
        }
    });

    // ---------- init ----------
    loadSettings();

})();
