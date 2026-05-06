import "./bootstrap";

document.addEventListener("DOMContentLoaded", () => {
    const toggle = document.getElementById("sidebar-toggle");
    const sidebar = document.getElementById("sidebar");
    const labels = sidebar?.querySelectorAll(".sidebar-label");
    const titleEls = sidebar?.querySelectorAll(".sidebar-title");
    const menuItems = sidebar?.querySelectorAll(".sidebar-item");
    const icon = document.getElementById("sidebar-toggle-icon");

    if (!toggle || !sidebar) {
        return;
    }

    toggle.addEventListener("click", () => {
        const collapsed = sidebar.classList.toggle("sidebar-collapsed");

        if (collapsed) {
            sidebar.style.width = "4.5rem";
            icon.style.transform = "rotate(180deg)";
        } else {
            sidebar.style.width = "18rem";
            icon.style.transform = "";
        }

        labels?.forEach((label) => {
            label.style.display = collapsed ? "none" : "";
        });

        titleEls?.forEach((titleEl) => {
            titleEl.style.display = collapsed ? "none" : "";
        });

        menuItems?.forEach((item) => {
            item.style.justifyContent = collapsed ? "center" : "";
            item.style.paddingLeft = collapsed ? "0" : "";
            item.style.paddingRight = collapsed ? "0" : "";
        });
    });

    const modalOpenButtons = document.querySelectorAll("[data-modal-open]");
    const modalCloseButtons = document.querySelectorAll("[data-modal-close]");

    const openModal = (modalId) => {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        modal.classList.remove("hidden");
    };

    const closeModal = (modalId) => {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        modal.classList.add("hidden");
    };

    modalOpenButtons.forEach((button) => {
        const modalId = button.getAttribute("data-modal-open");
        const closeTargetId = button.getAttribute("data-modal-close-target");
        button.addEventListener("click", () => {
            if (closeTargetId) {
                closeModal(closeTargetId);
            }
            openModal(modalId);
        });
    });

    modalCloseButtons.forEach((button) => {
        const modalId = button.getAttribute("data-modal-close");
        button.addEventListener("click", () => closeModal(modalId));
    });

    const dateEl = document.getElementById("jakarta-date");
    const timeEl = document.getElementById("jakarta-time");

    const updateJakartaDateTime = () => {
        const now = new Date();
        const jakartaDate = new Intl.DateTimeFormat("id-ID", {
            timeZone: "Asia/Jakarta",
            weekday: "long",
            day: "numeric",
            month: "long",
            year: "numeric",
        }).format(now);

        const jakartaTime = new Intl.DateTimeFormat("id-ID", {
            timeZone: "Asia/Jakarta",
            hour: "2-digit",
            minute: "2-digit",
            second: "2-digit",
            hour12: false,
        }).format(now);

        if (dateEl) {
            dateEl.textContent = jakartaDate;
        }
        if (timeEl) {
            timeEl.textContent = jakartaTime;
        }
    };

    if (dateEl || timeEl) {
        updateJakartaDateTime();
        setInterval(updateJakartaDateTime, 1000);
    }
});
