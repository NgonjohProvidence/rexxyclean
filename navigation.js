(() => {
    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
    let isNavigating = false;
    const navToggle = document.querySelector(".nav-toggle");
    const navHeader = navToggle?.closest(".site-header");
    const primaryNavId = navToggle?.getAttribute("aria-controls");
    const primaryNav = primaryNavId ? document.getElementById(primaryNavId) : null;

    const publicHeader = document.querySelector(".site-header--public");
    const mainContent = document.querySelector("main");

    if (publicHeader && mainContent && !document.querySelector(".skip-link")) {
        mainContent.id ||= "main-content";
        const skipLink = document.createElement("a");
        skipLink.className = "skip-link";
        skipLink.href = `#${mainContent.id}`;
        skipLink.textContent = "Skip to main content";
        document.body.prepend(skipLink);
    }

    if (publicHeader && !document.querySelector(".mobile-action-bar")) {
        const mobileActions = document.createElement("aside");
        mobileActions.className = "mobile-action-bar";
        mobileActions.setAttribute("aria-label", "Quick contact options");
        mobileActions.innerHTML = '<a class="mobile-action-call" href="tel:+16132291045"><span aria-hidden="true">&#9742;</span> Call</a><a class="mobile-action-book" href="booking.php">Request a cleaning <span aria-hidden="true">&rarr;</span></a>';
        document.body.append(mobileActions);
    }

    if (navToggle && navHeader && primaryNav) {
        const closeNavigation = () => {
            navToggle.setAttribute("aria-expanded", "false");
            navHeader.classList.remove("is-nav-open");
        };

        navToggle.addEventListener("click", () => {
            const isExpanded = navToggle.getAttribute("aria-expanded") === "true";
            navToggle.setAttribute("aria-expanded", String(!isExpanded));
            navHeader.classList.toggle("is-nav-open", !isExpanded);
        });

        primaryNav.addEventListener("click", event => {
            if (event.target instanceof Element && event.target.closest("a")) {
                closeNavigation();
            }
        });

        document.addEventListener("click", event => {
            if (event.target instanceof Node && !navHeader.contains(event.target)) {
                closeNavigation();
            }
        });

        document.addEventListener("keydown", event => {
            if (event.key === "Escape" && navToggle.getAttribute("aria-expanded") === "true") {
                closeNavigation();
                navToggle.focus();
            }
        });

        window.addEventListener("resize", () => {
            if (!window.matchMedia("(max-width: 640px)").matches) {
                closeNavigation();
            }
        });
    }

    const clearTransition = () => {
        document.querySelectorAll(".page-transition").forEach(transition => transition.remove());
        isNavigating = false;
    };

    window.addEventListener("pageshow", clearTransition);
    window.addEventListener("pagehide", clearTransition);

    document.addEventListener("click", event => {
        if (!(event.target instanceof Element) || event.defaultPrevented || reducedMotion.matches) {
            return;
        }

        const link = event.target.closest("a[href]");
        if (!link || link.hasAttribute("download") || (link.target && link.target !== "_self")) {
            return;
        }

        if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }

        const rawHref = link.getAttribute("href");
        if (!rawHref || rawHref.startsWith("#")) {
            return;
        }

        const destination = new URL(link.href, window.location.href);
        if (destination.origin !== window.location.origin || destination.href === window.location.href) {
            return;
        }

        event.preventDefault();
        if (isNavigating) {
            return;
        }
        isNavigating = true;
        window.setTimeout(() => {
            isNavigating = false;
        }, 1500);

        const transition = document.createElement("div");
        transition.className = "page-transition";
        transition.setAttribute("aria-hidden", "true");
        document.body.append(transition);
        window.setTimeout(() => window.location.assign(destination.href), 150);
    });
})();
