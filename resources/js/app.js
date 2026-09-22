import { animate, hover, inView, stagger } from "motion";

/*
|--------------------------------------------------------------------------
| Application initialization
|--------------------------------------------------------------------------
*/

if (!window.__portfolioAnimationsInitialized) {
    window.__portfolioAnimationsInitialized = true;
    initializeAnimations();
}

function initializeAnimations() {
    const prefersReducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    ).matches;

    /*
     * Interactive components must remain functional even when the
     * user prefers reduced motion.
     */
    initializeMobileMenu(!prefersReducedMotion);
    initializeExpandablePdfs(!prefersReducedMotion);

    if (prefersReducedMotion) {
        showAllElements();
        return;
    }

    prepareElements();

    animateNavbar();
    animateHero();
    animatePageIntro();
    animateFeaturedBadges();

    initializeRevealAnimations();
    initializeGroupAnimations();
    initializeProgressBars();
    initializeFooterReveal();

    initializeNavbarHover();
    initializeHoverCards();
    initializeButtons();
    initializeArrowLinks();
    initializeInteractiveLinks();
    initializeIconLinks();
    initializeSidebarLinks();
    initializeImageHover();
    initializeFormFields();
    initializeMotionIcons();
    initializeSectionIcons();
    initializeDownloadCard();
    initializeLanguageCards();
}

/*
|--------------------------------------------------------------------------
| Utilities
|--------------------------------------------------------------------------
*/

function hasPlayed(element) {
    if (!element) {
        return true;
    }

    if (element.dataset.motionPlayed === "true") {
        return true;
    }

    element.dataset.motionPlayed = "true";

    return false;
}

function getSessionItem(key) {
    try {
        return window.sessionStorage.getItem(key);
    } catch {
        return null;
    }
}

function setSessionItem(key, value) {
    try {
        window.sessionStorage.setItem(key, value);
    } catch {
        // sessionStorage may be disabled by the browser.
    }
}

function waitForAnimation(animation) {
    if (!animation?.finished) {
        return Promise.resolve();
    }

    return animation.finished.catch(() => {});
}

function markAsPlayed(elements) {
    elements.forEach((element) => {
        element.dataset.motionPlayed = "true";
    });
}

/*
|--------------------------------------------------------------------------
| Prepare hidden states
|--------------------------------------------------------------------------
*/

function prepareElements() {
    prepareSelector("[data-reveal]", {
        opacity: "0",
        transform: "translateY(35px)",
    });

    prepareSelector("[data-reveal-card]", {
        opacity: "0",
        transform: "translateY(45px) scale(0.97)",
    });

    prepareSelector("[data-list-item]", {
        opacity: "0",
        transform: "translateX(-18px)",
    });

    prepareSelector("[data-chip]", {
        opacity: "0",
        transform: "translateY(14px) scale(0.9)",
    });

    prepareSelector("[data-page-intro-item]", {
        opacity: "0",
        transform: "translateY(25px)",
    });

    prepareSelector("[data-hero-item]", {
        opacity: "0",
        transform: "translateY(30px)",
    });

    prepareSelector("[data-hero-card]", {
        opacity: "0",
        transform: "translateX(70px) scale(0.94)",
    });

    prepareSelector("[data-hero-glow]", {
        opacity: "0",
        transform: "scale(0.92)",
    });

    prepareSelector("[data-floating-badge]", {
        opacity: "0",
    });

    prepareSelector("[data-featured-badge]", {
        opacity: "0",
        transform: "scale(0.4) rotate(-20deg)",
    });

    // Pre-hide navbar only on the first session visit before its entrance animation.
    // On subsequent page loads within the same session the animation is skipped so
    // the elements must remain visible.
    if (getSessionItem("portfolio-navbar-animation-played") !== "true") {
        prepareSelector("[data-navbar]", {
            opacity: "0",
            transform: "translateY(-24px)",
        });
        prepareSelector("[data-navbar-logo]", {
            opacity: "0",
            transform: "translateX(-20px)",
        });
        prepareSelector("[data-navbar-link]", {
            opacity: "0",
            transform: "translateY(-12px)",
        });
        prepareSelector("[data-mobile-menu-button]", {
            opacity: "0",
            transform: "scale(0.8)",
        });
    }

    prepareProgressBars();
    prepareFooterElements();
}

function prepareSelector(selector, styles) {
    document.querySelectorAll(selector).forEach((element) => {
        if (element.dataset.motionPlayed === "true") {
            return;
        }

        Object.assign(element.style, styles);
    });
}

function prepareProgressBars() {
    document.querySelectorAll("[data-progress]").forEach((progressBar) => {
        if (progressBar.dataset.motionPlayed !== "true") {
            progressBar.style.width = "0%";
        }
    });
}

function prepareFooterElements() {
    const footer = document.querySelector("[data-footer]");

    if (!footer || footer.dataset.motionPlayed === "true") {
        return;
    }

    footer
        .querySelectorAll("[data-footer-column], [data-footer-bottom]")
        .forEach((element) => {
            element.style.opacity = "0";
            element.style.transform = "translateY(30px)";
        });
}

/*
|--------------------------------------------------------------------------
| Page introduction
|--------------------------------------------------------------------------
*/

function animatePageIntro() {
    const pageIntro = document.querySelector("[data-page-intro]");

    if (!pageIntro || hasPlayed(pageIntro)) {
        return;
    }

    const items = Array.from(
        pageIntro.querySelectorAll("[data-page-intro-item]")
    ).filter((item) => item.dataset.motionPlayed !== "true");

    if (items.length === 0) {
        return;
    }

    markAsPlayed(items);

    animate(
        items,
        {
            opacity: [0, 1],
            y: [25, 0],
        },
        {
            duration: 0.65,
            delay: stagger(0.1),
            ease: [0.22, 1, 0.36, 1],
        }
    );
}

/*
|--------------------------------------------------------------------------
| Navbar
|--------------------------------------------------------------------------
*/

function animateNavbar() {
    const navbar = document.querySelector("[data-navbar]");

    if (!navbar) {
        return;
    }

    const animationPlayed =
        getSessionItem("portfolio-navbar-animation-played") === "true";

    if (animationPlayed) {
        navbar.style.opacity = "1";
        navbar.style.transform = "none";
        return;
    }

    setSessionItem("portfolio-navbar-animation-played", "true");

    animate(
        navbar,
        {
            opacity: [0, 1],
            y: [-24, 0],
        },
        {
            duration: 0.65,
            ease: [0.22, 1, 0.36, 1],
        }
    );

    const logo = navbar.querySelector("[data-navbar-logo]");

    if (logo) {
        animate(
            logo,
            {
                opacity: [0, 1],
                x: [-20, 0],
            },
            {
                duration: 0.55,
                delay: 0.15,
                ease: [0.22, 1, 0.36, 1],
            }
        );
    }

    const links = navbar.querySelectorAll("[data-navbar-link]");

    if (links.length > 0) {
        animate(
            links,
            {
                opacity: [0, 1],
                y: [-12, 0],
            },
            {
                duration: 0.45,
                delay: stagger(0.06, {
                    startDelay: 0.2,
                }),
                ease: [0.22, 1, 0.36, 1],
            }
        );
    }

    const menuButton = navbar.querySelector(
        "[data-mobile-menu-button]"
    );

    if (menuButton) {
        animate(
            menuButton,
            {
                opacity: [0, 1],
                scale: [0.8, 1],
            },
            {
                duration: 0.4,
                delay: 0.2,
                ease: [0.22, 1, 0.36, 1],
            }
        );
    }
}

function initializeNavbarHover() {
    const logo = document.querySelector("[data-navbar-logo]");

    if (logo) {
        hover(logo, (element) => {
            animate(
                element,
                { scale: 1.04 },
                { duration: 0.2, ease: "easeOut" }
            );

            return () => {
                animate(
                    element,
                    { scale: 1 },
                    { duration: 0.2, ease: "easeOut" }
                );
            };
        });
    }

    hover("[data-navbar-link]", (element) => {
        animate(
            element,
            { y: -2 },
            { duration: 0.18, ease: "easeOut" }
        );

        return () => {
            animate(
                element,
                { y: 0 },
                { duration: 0.18, ease: "easeOut" }
            );
        };
    });
}

/*
|--------------------------------------------------------------------------
| Mobile menu
|--------------------------------------------------------------------------
*/

function initializeMobileMenu(enableAnimation = true) {
    const button = document.querySelector(
        "[data-mobile-menu-button]"
    );
    const menu = document.querySelector("[data-mobile-menu]");
    const openIcon = document.querySelector("[data-menu-open-icon]");
    const closeIcon = document.querySelector("[data-menu-close-icon]");

    if (!button || !menu) {
        return;
    }

    if (button.dataset.mobileMenuInitialized === "true") {
        return;
    }

    button.dataset.mobileMenuInitialized = "true";

    let menuOpen = !menu.classList.contains("hidden");
    let transitionId = 0;

    function updateIcons(isOpen) {
        openIcon?.classList.toggle("hidden", isOpen);
        closeIcon?.classList.toggle("hidden", !isOpen);
    }

    function updateAccessibility(isOpen) {
        button.setAttribute("aria-expanded", String(isOpen));
        button.setAttribute(
            "aria-label",
            isOpen
                ? "Close navigation menu"
                : "Open navigation menu"
        );

        menu.setAttribute("aria-hidden", String(!isOpen));
    }

    function openMenu() {
        transitionId += 1;
        menuOpen = true;

        menu.classList.remove("hidden");

        updateIcons(true);
        updateAccessibility(true);

        if (!enableAnimation) {
            menu.style.opacity = "1";
            menu.style.transform = "none";
            return;
        }

        // Reset any in-progress close animation so the open always starts
        // from opacity 0 rather than from a mid-fade state.
        menu.style.opacity = "0";
        menu.style.transform = "";

        animate(
            menu,
            {
                opacity: [0, 1],
                y: [-12, 0],
            },
            {
                duration: 0.28,
                ease: [0.22, 1, 0.36, 1],
            }
        );

        const links = menu.querySelectorAll(
            "[data-mobile-menu-link]"
        );

        if (links.length > 0) {
            animate(
                links,
                {
                    opacity: [0, 1],
                    x: [-15, 0],
                },
                {
                    duration: 0.3,
                    delay: stagger(0.045, {
                        startDelay: 0.06,
                    }),
                    ease: [0.22, 1, 0.36, 1],
                }
            );
        }
    }

    async function closeMenu(useAnimation = true) {
        transitionId += 1;

        const currentTransition = transitionId;

        menuOpen = false;

        updateIcons(false);
        updateAccessibility(false);

        if (!enableAnimation || !useAnimation) {
            menu.classList.add("hidden");
            menu.style.opacity = "";
            menu.style.transform = "";
            return;
        }

        const animation = animate(
            menu,
            {
                opacity: [1, 0],
                y: [0, -10],
            },
            {
                duration: 0.2,
                ease: "easeIn",
            }
        );

        await waitForAnimation(animation);

        if (currentTransition !== transitionId || menuOpen) {
            return;
        }

        menu.classList.add("hidden");
        menu.style.opacity = "";
        menu.style.transform = "";
    }

    button.addEventListener("click", () => {
        if (menuOpen) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && menuOpen) {
            closeMenu();
            button.focus();
        }
    });

    document.addEventListener("click", (event) => {
        if (!menuOpen) {
            return;
        }

        const navbar = document.querySelector("[data-navbar]");

        if (navbar && !navbar.contains(event.target)) {
            closeMenu();
        }
    });

    window.addEventListener("resize", () => {
        if (window.innerWidth >= 768 && menuOpen) {
            closeMenu(false);
        }
    });

    menu.querySelectorAll("[data-mobile-menu-link]").forEach((link) => {
        link.addEventListener("click", () => {
            if (menuOpen) {
                closeMenu(false);
            }
        });
    });

    updateIcons(menuOpen);
    updateAccessibility(menuOpen);
}

/*
|--------------------------------------------------------------------------
| Hero
|--------------------------------------------------------------------------
*/

function animateHero() {
    const heroItems = Array.from(
        document.querySelectorAll("[data-hero-item]")
    ).filter((element) => element.dataset.motionPlayed !== "true");

    if (heroItems.length > 0) {
        markAsPlayed(heroItems);

        animate(
            heroItems,
            {
                opacity: [0, 1],
                y: [30, 0],
            },
            {
                duration: 0.7,
                delay: stagger(0.1),
                ease: [0.22, 1, 0.36, 1],
            }
        );
    }

    animateHeroElement(
        "[data-hero-card]",
        {
            opacity: [0, 1],
            x: [70, 0],
            scale: [0.94, 1],
        },
        0.35
    );

    animateHeroElement(
        "[data-hero-glow]",
        {
            opacity: [0.45, 0.75],
            scale: [0.92, 1],
        },
        0.4,
        1.4
    );

    animateHeroElement(
        "[data-floating-badge='first']",
        {
            opacity: [0, 1],
            x: [-25, 0],
            y: [15, 0],
            scale: [0.9, 1],
        },
        0.7
    );

    animateHeroElement(
        "[data-floating-badge='second']",
        {
            opacity: [0, 1],
            x: [25, 0],
            y: [-15, 0],
            scale: [0.9, 1],
        },
        0.85
    );
}

function animateHeroElement(
    selector,
    keyframes,
    delay = 0,
    duration = 0.7
) {
    const element = document.querySelector(selector);

    if (!element || hasPlayed(element)) {
        return;
    }

    animate(element, keyframes, {
        duration,
        delay,
        ease: [0.22, 1, 0.36, 1],
    });
}

/*
|--------------------------------------------------------------------------
| Reveal animations
|--------------------------------------------------------------------------
*/

function initializeRevealAnimations() {
    inView(
        "[data-reveal]",
        (element) => {
            if (hasPlayed(element)) {
                return;
            }

            animate(
                element,
                {
                    opacity: [0, 1],
                    y: [35, 0],
                },
                {
                    duration: 0.7,
                    ease: [0.22, 1, 0.36, 1],
                }
            );
        },
        {
            amount: 0.2,
            margin: "0px 0px -50px 0px",
        }
    );
}

function initializeGroupAnimations() {
    initializeStaggeredGroup({
        groupSelector: "[data-reveal-group]",
        childSelector: "[data-reveal-card]",
        keyframes: {
            opacity: [0, 1],
            y: [45, 0],
            scale: [0.97, 1],
        },
        duration: 0.65,
        staggerDelay: 0.1,
        amount: 0.1,
    });

    initializeStaggeredGroup({
        groupSelector: "[data-list-group]",
        childSelector: "[data-list-item]",
        keyframes: {
            opacity: [0, 1],
            x: [-18, 0],
        },
        duration: 0.45,
        staggerDelay: 0.07,
        amount: 0.2,
    });

    initializeStaggeredGroup({
        groupSelector: "[data-chip-group]",
        childSelector: "[data-chip]",
        keyframes: {
            opacity: [0, 1],
            y: [14, 0],
            scale: [0.9, 1],
        },
        duration: 0.4,
        staggerDelay: 0.055,
        amount: 0.2,
    });
}

function initializeStaggeredGroup({
    groupSelector,
    childSelector,
    keyframes,
    duration,
    staggerDelay,
    amount,
}) {
    document.querySelectorAll(groupSelector).forEach((group) => {
        inView(
            group,
            () => {
                if (hasPlayed(group)) {
                    return;
                }

                const children = Array.from(
                    group.querySelectorAll(childSelector)
                ).filter(
                    (child) =>
                        child.dataset.motionPlayed !== "true"
                );

                if (children.length === 0) {
                    return;
                }

                markAsPlayed(children);

                animate(children, keyframes, {
                    duration,
                    delay: stagger(staggerDelay),
                    ease: [0.22, 1, 0.36, 1],
                });
            },
            {
                amount,
                margin: "0px 0px -30px 0px",
            }
        );
    });
}

/*
|--------------------------------------------------------------------------
| Progress bars
|--------------------------------------------------------------------------
*/

function initializeProgressBars() {
    inView(
        "[data-progress]",
        (progressBar) => {
            if (hasPlayed(progressBar)) {
                return;
            }

            const percentage = Number(
                progressBar.dataset.progress
            );

            if (
                Number.isNaN(percentage) ||
                percentage < 0 ||
                percentage > 100
            ) {
                progressBar.style.width = "0%";
                return;
            }

            animate(
                progressBar,
                {
                    width: ["0%", `${percentage}%`],
                },
                {
                    duration: 1.2,
                    delay: 0.25,
                    ease: [0.22, 1, 0.36, 1],
                }
            );
        },
        {
            amount: 0.5,
        }
    );
}

/*
|--------------------------------------------------------------------------
| Coursework PDF viewer
|--------------------------------------------------------------------------
*/

function initializeExpandablePdfs(enableAnimation = true) {
    document.querySelectorAll("[data-pdf-toggle]").forEach((button) => {
        if (button.dataset.pdfInitialized === "true") {
            return;
        }

        button.dataset.pdfInitialized = "true";

        const panelId = button.dataset.pdfTarget;
        const panel = document.getElementById(panelId);

        if (!panel) {
            return;
        }

        let isOpen = !panel.classList.contains("hidden");
        let isAnimating = false;

        function updateButton(open) {
            button.setAttribute("aria-expanded", String(open));

            const label = button.querySelector(
                "[data-pdf-toggle-label]"
            );

            if (label) {
                label.textContent = open
                    ? "Close PDF"
                    : "View PDF";
            }
        }

        async function openPanel() {
            if (isAnimating || isOpen) {
                return;
            }

            isAnimating = true;
            isOpen = true;

            panel.classList.remove("hidden");
            panel.style.height = "0px";
            panel.style.opacity = "0";
            panel.style.overflow = "hidden";

            updateButton(true);

            if (!enableAnimation) {
                panel.style.height = "auto";
                panel.style.opacity = "1";
                panel.style.overflow = "";
                isAnimating = false;
                return;
            }

            const targetHeight = panel.scrollHeight;

            const animation = animate(
                panel,
                {
                    height: ["0px", `${targetHeight}px`],
                    opacity: [0, 1],
                },
                {
                    duration: 0.45,
                    ease: [0.22, 1, 0.36, 1],
                }
            );

            const content = panel.querySelector("[data-pdf-content]");

            if (content) {
                animate(
                    content,
                    {
                        opacity: [0, 1],
                        y: [15, 0],
                    },
                    {
                        duration: 0.4,
                        delay: 0.1,
                        ease: [0.22, 1, 0.36, 1],
                    }
                );
            }

            await waitForAnimation(animation);

            panel.style.height = "auto";
            panel.style.overflow = "";
            isAnimating = false;
        }

        async function closePanel() {
            if (isAnimating || !isOpen) {
                return;
            }

            isAnimating = true;
            isOpen = false;

            updateButton(false);

            if (!enableAnimation) {
                panel.classList.add("hidden");
                panel.style.height = "";
                panel.style.opacity = "";
                panel.style.overflow = "";
                isAnimating = false;
                return;
            }

            const currentHeight = panel.offsetHeight;

            panel.style.height = `${currentHeight}px`;
            panel.style.overflow = "hidden";

            const animation = animate(
                panel,
                {
                    height: [`${currentHeight}px`, "0px"],
                    opacity: [1, 0],
                },
                {
                    duration: 0.3,
                    ease: "easeIn",
                }
            );

            await waitForAnimation(animation);

            panel.classList.add("hidden");
            panel.style.height = "";
            panel.style.opacity = "";
            panel.style.overflow = "";

            isAnimating = false;
        }

        button.addEventListener("click", () => {
            if (isOpen) {
                closePanel();
            } else {
                openPanel();
            }
        });

        updateButton(isOpen);
    });
}

/*
|--------------------------------------------------------------------------
| Featured badges
|--------------------------------------------------------------------------
*/

function animateFeaturedBadges() {
    const badges = document.querySelectorAll(
        "[data-featured-badge]"
    );

    if (badges.length === 0) {
        return;
    }

    animate(
        badges,
        {
            opacity: [0, 1],
            scale: [0.4, 1.15, 1],
            rotate: [-20, 8, 0],
        },
        {
            duration: 0.65,
            delay: stagger(0.08, {
                startDelay: 0.3,
            }),
            ease: [0.22, 1, 0.36, 1],
        }
    );

    hover("[data-featured-badge]", (element) => {
        animate(
            element,
            {
                scale: 1.15,
                rotate: 12,
            },
            {
                duration: 0.2,
                ease: "easeOut",
            }
        );

        return () => {
            animate(
                element,
                {
                    scale: 1,
                    rotate: 0,
                },
                {
                    duration: 0.22,
                    ease: "easeOut",
                }
            );
        };
    });
}

/*
|--------------------------------------------------------------------------
| Images
|--------------------------------------------------------------------------
*/

function initializeImageHover() {
    hover("[data-image-hover]", (container) => {
        const image = container.querySelector(
            "[data-image-hover-target]"
        );
        const overlay = container.querySelector(
            "[data-image-overlay]"
        );
        const placeholder = container.querySelector(
            "[data-placeholder-icon]"
        );

        if (image) {
            animate(
                image,
                {
                    scale: 1.06,
                },
                {
                    duration: 0.5,
                    ease: [0.22, 1, 0.36, 1],
                }
            );
        }

        if (overlay) {
            animate(
                overlay,
                {
                    opacity: 0.8,
                },
                {
                    duration: 0.3,
                    ease: "easeOut",
                }
            );
        }

        if (placeholder) {
            animate(
                placeholder,
                {
                    scale: 1.12,
                    rotate: 4,
                },
                {
                    duration: 0.3,
                    ease: "easeOut",
                }
            );
        }

        return () => {
            if (image) {
                animate(
                    image,
                    {
                        scale: 1,
                    },
                    {
                        duration: 0.5,
                        ease: [0.22, 1, 0.36, 1],
                    }
                );
            }

            if (overlay) {
                animate(
                    overlay,
                    {
                        opacity: 0.2,
                    },
                    {
                        duration: 0.3,
                        ease: "easeOut",
                    }
                );
            }

            if (placeholder) {
                animate(
                    placeholder,
                    {
                        scale: 1,
                        rotate: 0,
                    },
                    {
                        duration: 0.3,
                        ease: "easeOut",
                    }
                );
            }
        };
    });
}

/*
|--------------------------------------------------------------------------
| General hover interactions
|--------------------------------------------------------------------------
*/

function initializeHoverCards() {
    hover("[data-hover-card]", (element) => {
        animate(
            element,
            {
                y: -7,
                scale: 1.012,
            },
            {
                duration: 0.22,
                ease: "easeOut",
            }
        );

        return () => {
            animate(
                element,
                {
                    y: 0,
                    scale: 1,
                },
                {
                    duration: 0.25,
                    ease: "easeOut",
                }
            );
        };
    });
}

function initializeButtons() {
    hover("[data-animated-button]", (element) => {
        animate(
            element,
            {
                y: -3,
                scale: 1.025,
            },
            {
                duration: 0.18,
                ease: "easeOut",
            }
        );

        return () => {
            animate(
                element,
                {
                    y: 0,
                    scale: 1,
                },
                {
                    duration: 0.2,
                    ease: "easeOut",
                }
            );
        };
    });
}

function initializeArrowLinks() {
    hover("[data-arrow-link]", (element) => {
        const arrow = element.querySelector("[data-arrow]");

        if (!arrow) {
            return;
        }

        const direction =
            Number(element.dataset.arrowDirection) === -1 ? -1 : 1;

        animate(
            arrow,
            {
                x: 6 * direction,
            },
            {
                duration: 0.2,
                ease: "easeOut",
            }
        );

        return () => {
            animate(
                arrow,
                {
                    x: 0,
                },
                {
                    duration: 0.2,
                    ease: "easeOut",
                }
            );
        };
    });
}

function initializeInteractiveLinks() {
    hover(
        "[data-motion-link], [data-footer-link]",
        (element) => {
            animate(
                element,
                {
                    x: 4,
                },
                {
                    duration: 0.18,
                    ease: "easeOut",
                }
            );

            return () => {
                animate(
                    element,
                    {
                        x: 0,
                    },
                    {
                        duration: 0.18,
                        ease: "easeOut",
                    }
                );
            };
        }
    );

    const footerLogo = document.querySelector("[data-footer-logo]");

    if (footerLogo) {
        hover(footerLogo, (element) => {
            animate(
                element,
                { scale: 1.04 },
                { duration: 0.2, ease: "easeOut" }
            );

            return () => {
                animate(
                    element,
                    { scale: 1 },
                    { duration: 0.2, ease: "easeOut" }
                );
            };
        });
    }
}

function initializeIconLinks() {
    hover("[data-icon-link]", (element) => {
        const icon = element.querySelector("[data-icon-link-target]");

        animate(
            element,
            {
                y: -3,
                scale: 1.08,
            },
            {
                duration: 0.18,
                ease: "easeOut",
            }
        );

        if (icon) {
            animate(
                icon,
                {
                    rotate: -6,
                },
                {
                    duration: 0.18,
                    ease: "easeOut",
                }
            );
        }

        return () => {
            animate(
                element,
                {
                    y: 0,
                    scale: 1,
                },
                {
                    duration: 0.2,
                    ease: "easeOut",
                }
            );

            if (icon) {
                animate(
                    icon,
                    {
                        rotate: 0,
                    },
                    {
                        duration: 0.2,
                        ease: "easeOut",
                    }
                );
            }
        };
    });
}

function initializeSidebarLinks() {
    hover("[data-sidebar-link]", (element) => {
        const arrow = element.querySelector(
            "[data-sidebar-link-arrow]"
        );

        animate(
            element,
            {
                x: 4,
            },
            {
                duration: 0.18,
                ease: "easeOut",
            }
        );

        if (arrow) {
            animate(
                arrow,
                {
                    x: 3,
                    y: -2,
                },
                {
                    duration: 0.18,
                    ease: "easeOut",
                }
            );
        }

        return () => {
            animate(
                element,
                {
                    x: 0,
                },
                {
                    duration: 0.2,
                    ease: "easeOut",
                }
            );

            if (arrow) {
                animate(
                    arrow,
                    {
                        x: 0,
                        y: 0,
                    },
                    {
                        duration: 0.2,
                        ease: "easeOut",
                    }
                );
            }
        };
    });
}

function initializeMotionIcons() {
    hover("[data-motion-icon-parent]", (element) => {
        const icon = element.querySelector("[data-motion-icon]");

        if (!icon) {
            return;
        }

        animate(
            icon,
            {
                rotate: [0, -6, 6, 0],
                scale: 1.1,
            },
            {
                duration: 0.35,
                ease: "easeOut",
            }
        );

        return () => {
            animate(
                icon,
                {
                    rotate: 0,
                    scale: 1,
                },
                {
                    duration: 0.2,
                    ease: "easeOut",
                }
            );
        };
    });
}

function initializeSectionIcons() {
    hover("[data-hover-card]", (card) => {
        const icon = card.querySelector("[data-section-icon]");

        if (!icon) {
            return;
        }

        animate(
            icon,
            {
                scale: 1.1,
                rotate: -5,
            },
            {
                duration: 0.22,
                ease: "easeOut",
            }
        );

        return () => {
            animate(
                icon,
                {
                    scale: 1,
                    rotate: 0,
                },
                {
                    duration: 0.22,
                    ease: "easeOut",
                }
            );
        };
    });
}

function initializeLanguageCards() {
    hover("[data-language-card]", (element) => {
        animate(
            element,
            {
                y: -5,
                scale: 1.03,
            },
            {
                duration: 0.2,
                ease: "easeOut",
            }
        );

        return () => {
            animate(
                element,
                {
                    y: 0,
                    scale: 1,
                },
                {
                    duration: 0.22,
                    ease: "easeOut",
                }
            );
        };
    });
}

/*
|--------------------------------------------------------------------------
| Contact form
|--------------------------------------------------------------------------
*/

function initializeFormFields() {
    document.querySelectorAll("[data-form-field]").forEach((field) => {
        const control = field.querySelector(
            "input, textarea, select"
        );

        if (!control) {
            return;
        }

        control.addEventListener("focus", () => {
            animate(
                field,
                {
                    y: -2,
                    scale: 1.01,
                },
                {
                    duration: 0.18,
                    ease: "easeOut",
                }
            );
        });

        control.addEventListener("blur", () => {
            animate(
                field,
                {
                    y: 0,
                    scale: 1,
                },
                {
                    duration: 0.2,
                    ease: "easeOut",
                }
            );
        });
    });
}

/*
|--------------------------------------------------------------------------
| Resume download card
|--------------------------------------------------------------------------
*/

function initializeDownloadCard() {
    const card = document.querySelector("[data-download-card]");

    if (!card) {
        return;
    }

    const icon = card.querySelector("[data-download-icon]");
    const glow = card.querySelector("[data-download-glow]");

    hover(card, () => {
        if (icon) {
            animate(
                icon,
                {
                    y: -5,
                    scale: 1.08,
                    rotate: -4,
                },
                {
                    duration: 0.25,
                    ease: "easeOut",
                }
            );
        }

        if (glow) {
            animate(
                glow,
                {
                    opacity: 1,
                    scale: 1.25,
                },
                {
                    duration: 0.4,
                    ease: "easeOut",
                }
            );
        }

        return () => {
            if (icon) {
                animate(
                    icon,
                    {
                        y: 0,
                        scale: 1,
                        rotate: 0,
                    },
                    {
                        duration: 0.25,
                        ease: "easeOut",
                    }
                );
            }

            if (glow) {
                animate(
                    glow,
                    {
                        opacity: 0.6,
                        scale: 1,
                    },
                    {
                        duration: 0.4,
                        ease: "easeOut",
                    }
                );
            }
        };
    });

    hover("[data-download-button]", (button) => {
        const arrow = button.querySelector(
            "[data-download-arrow]"
        );

        if (arrow) {
            animate(
                arrow,
                {
                    y: [0, 4, 0],
                },
                {
                    duration: 0.45,
                    ease: "easeOut",
                }
            );
        }

        return () => {
            if (arrow) {
                animate(
                    arrow,
                    {
                        y: 0,
                    },
                    {
                        duration: 0.2,
                        ease: "easeOut",
                    }
                );
            }
        };
    });
}

/*
|--------------------------------------------------------------------------
| Footer
|--------------------------------------------------------------------------
*/

function initializeFooterReveal() {
    const footer = document.querySelector("[data-footer]");

    if (!footer) {
        return;
    }

    inView(
        footer,
        (element) => {
            if (hasPlayed(element)) {
                return;
            }

            const columns = element.querySelectorAll(
                "[data-footer-column]"
            );

            if (columns.length > 0) {
                markAsPlayed(columns);

                animate(
                    columns,
                    {
                        opacity: [0, 1],
                        y: [30, 0],
                    },
                    {
                        duration: 0.6,
                        delay: stagger(0.1),
                        ease: [0.22, 1, 0.36, 1],
                    }
                );
            }

            const bottom = element.querySelector(
                "[data-footer-bottom]"
            );

            if (bottom) {
                bottom.dataset.motionPlayed = "true";

                animate(
                    bottom,
                    {
                        opacity: [0, 1],
                        y: [20, 0],
                    },
                    {
                        duration: 0.5,
                        delay: 0.4,
                        ease: [0.22, 1, 0.36, 1],
                    }
                );
            }
        },
        {
            amount: 0.1,
            margin: "0px 0px -20px 0px",
        }
    );
}

/*
|--------------------------------------------------------------------------
| Reduced motion
|--------------------------------------------------------------------------
*/

function showAllElements() {
    const selector = [
        "[data-reveal]",
        "[data-reveal-card]",
        "[data-list-item]",
        "[data-chip]",
        "[data-page-intro-item]",
        "[data-hero-item]",
        "[data-hero-card]",
        "[data-hero-glow]",
        "[data-floating-badge]",
        "[data-navbar]",
        "[data-navbar-logo]",
        "[data-navbar-link]",
        "[data-mobile-menu-button]",
        "[data-footer-column]",
        "[data-footer-bottom]",
        "[data-featured-badge]",
    ].join(", ");

    document.querySelectorAll(selector).forEach((element) => {
        element.style.opacity = "1";
        element.style.transform = "none";
    });

    document.querySelectorAll("[data-progress]").forEach(
        (progressBar) => {
            const percentage = Number(
                progressBar.dataset.progress
            );

            if (
                Number.isNaN(percentage) ||
                percentage < 0 ||
                percentage > 100
            ) {
                return;
            }

            progressBar.style.width = `${percentage}%`;
        }
    );
}