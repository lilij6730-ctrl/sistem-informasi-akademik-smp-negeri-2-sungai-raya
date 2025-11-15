(() => {
    const STORAGE_KEY = "siakad.sidebar.collapsed";
    const body = document.body;
    const LG_BREAKPOINT = 992; // Bootstrap lg

    function applyInitialState() {
        try {
            const collapsed = localStorage.getItem(STORAGE_KEY) === "1";
            body.classList.toggle("sidebar-collapsed", collapsed);
        } catch {}
    }

    function toggleSidebarCollapsed(force) {
        const collapsed =
            force ?? !body.classList.contains("sidebar-collapsed");
        body.classList.toggle("sidebar-collapsed", collapsed);
        try {
            localStorage.setItem(STORAGE_KEY, collapsed ? "1" : "0");
        } catch {}
    }

    // Ensure offcanvas (mobile sidebar) is closed and its backdrop removed when switching to desktop
    function closeOffcanvasIfDesktop() {
        if (window.innerWidth >= LG_BREAKPOINT) {
            const offcanvasEl = document.getElementById("sidebarOffcanvas");
            if (offcanvasEl) {
                try {
                    const Offcanvas =
                        window.bootstrap && window.bootstrap.Offcanvas;
                    if (Offcanvas) {
                        const instance =
                            Offcanvas.getInstance(offcanvasEl) ||
                            new Offcanvas(offcanvasEl);
                        instance.hide();
                    }
                } catch {}
            }
            // Fallback cleanup in case a backdrop/body state lingers after resize
            document
                .querySelectorAll(".offcanvas-backdrop")
                .forEach((el) => el.remove());
            body.classList.remove("offcanvas-open");
            body.style.overflow = "";
        }
    }

    window.SIAKAD = window.SIAKAD || {};
    window.SIAKAD.toggleSidebar = () => toggleSidebarCollapsed();

    function setLayoutVars() {
        try {
            const header = document.querySelector('header[role="banner"]');
            const footer = document.querySelector('footer[role="contentinfo"]');
            const headerH = header ? header.offsetHeight : 0;
            const footerH = footer ? footer.offsetHeight : 0;
            document.documentElement.style.setProperty(
                "--header-h",
                headerH + "px"
            );
            document.documentElement.style.setProperty(
                "--footer-h",
                footerH + "px"
            );
        } catch {}
    }

    document.addEventListener("DOMContentLoaded", () => {
        applyInitialState();
        // Initial cleanup if loading on desktop after previously opening offcanvas
        closeOffcanvasIfDesktop();
        setLayoutVars();
    });

    // Debounced resize handler to fix lingering backdrops when crossing lg breakpoint
    let __resizeTimer;
    window.addEventListener("resize", () => {
        clearTimeout(__resizeTimer);
        __resizeTimer = setTimeout(() => {
            closeOffcanvasIfDesktop();
            setLayoutVars();
        }, 80);
    });

    // Also react immediately to breakpoint transition via matchMedia for zero flicker
    try {
        const mql = window.matchMedia(`(min-width: ${LG_BREAKPOINT}px)`);
        if (typeof mql.addEventListener === "function") {
            mql.addEventListener(
                "change",
                (e) => e.matches && closeOffcanvasIfDesktop()
            );
        } else if (typeof mql.addListener === "function") {
            // Safari fallback
            mql.addListener((e) => e.matches && closeOffcanvasIfDesktop());
        }
    } catch {}
})();
