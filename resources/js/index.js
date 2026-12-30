// ═══════════════════════════════════════════════════════════════════════════════
// AWREL — Global Micro-Interactions, Live Preview, Zen Mode & Shortcuts
// ═══════════════════════════════════════════════════════════════════════════════

(() => {
    // Panel-scoped guard: never attach listeners or mutate DOM on panels where Awrel is not active.
    if (document.documentElement.dataset.awrelTheme === undefined) {
        return;
    }

    // Preserve active Awrel dataset attributes across Livewire SPA (wire:navigate) swaps
    const awrelStateSnapshot = { ...document.documentElement.dataset };
    function snapshotAwrelDataset() {
        Object.keys(document.documentElement.dataset).forEach((k) => {
            if (k.startsWith("awrel")) {
                awrelStateSnapshot[k] = document.documentElement.dataset[k];
            }
        });
    }
    document.addEventListener("livewire:navigated", () => {
        if (document.documentElement.dataset.awrelTheme === undefined && awrelStateSnapshot.awrelTheme !== undefined) {
            Object.entries(awrelStateSnapshot).forEach(([k, v]) => {
                if (k.startsWith("awrel")) {
                    document.documentElement.dataset[k] = v;
                }
            });
        }
        if (awrelStateSnapshot.awrelPrimaryColor) {
            applyHexColorLive(awrelStateSnapshot.awrelPrimaryColor);
        }
        // Keep only the latest #awrel-dynamic-styles tag in <head> after SPA head merge
        const dynamicStyles = document.querySelectorAll("style#awrel-dynamic-styles");
        if (dynamicStyles.length > 1) {
            for (let i = 0; i < dynamicStyles.length - 1; i++) {
                dynamicStyles[i].remove();
            }
        }
        snapshotAwrelDataset();
    });

    const RADIUS_MAP = {
        none: "0px",
        sm: "0.375rem",
        md: "0.5rem",
        lg: "0.75rem",
        xl: "1rem",
        "2xl": "1.25rem",
    };

    function whenReady(fn) {
        if (document.readyState !== "loading") {
            fn();
        } else {
            document.addEventListener("DOMContentLoaded", fn, { once: true });
        }
    }

    function prefersReducedMotion() {
        return (
            typeof window.matchMedia === "function" &&
            window.matchMedia("(prefers-reduced-motion: reduce)").matches
        );
    }

    function onLivewireReady(callback) {
        if (typeof Livewire !== "undefined" && typeof Livewire.hook === "function") {
            callback();
            return;
        }
        document.addEventListener("livewire:init", callback, { once: true });
    }

    function isEditableTarget(el) {
        if (!el) return false;
        const tag = el.tagName;
        return (
            tag === "INPUT" ||
            tag === "TEXTAREA" ||
            tag === "SELECT" ||
            el.isContentEditable
        );
    }

    function resolvePrimaryColor() {
        const style = getComputedStyle(document.documentElement);
        const raw =
            style.getPropertyValue("--color-primary-500") ||
            style.getPropertyValue("--primary-500") ||
            "rgb(245 158 11)";
        let color = raw.trim();

        if (/^\d+\s+\d+\s+\d+$/.test(color)) {
            color = `rgb(${color.split(/\s+/).join(",")})`;
        } else if (
            color &&
            !color.startsWith("#") &&
            !color.startsWith("rgb") &&
            !color.startsWith("oklch") &&
            !color.startsWith("hsl") &&
            !color.startsWith("var")
        ) {
            color = `rgb(${color})`;
        }

        return color || "#f59e0b";
    }

    // ─────────────────────────────────────────────────────────────────────────
    // LIVE THEME PREVIEW BRIDGE (ThemeSettingsPage -> Instant DOM Updates)
    // ─────────────────────────────────────────────────────────────────────────
    function applyColorShades(shades) {
        if (!shades || typeof shades !== "object") return;
        const root = document.documentElement;
        Object.entries(shades).forEach(([shade, value]) => {
            let normalized = value;
            if (Array.isArray(value) && value.length === 3) {
                normalized = `rgb(${value[0]} ${value[1]} ${value[2]})`;
            } else if (typeof value === "string" && /^\d+\s+\d+\s+\d+$/.test(value.trim())) {
                normalized = `rgb(${value.trim()})`;
            }
            if (typeof normalized === "string" && normalized !== "") {
                root.style.setProperty(`--color-primary-${shade}`, normalized, "important");
                root.style.setProperty(`--primary-${shade}`, normalized, "important");
            }
        });
    }

    function ensureGoogleFontLoaded(fontName) {
        if (
            !fontName ||
            ["sans-serif", "serif", "monospace", "system-ui"].includes(fontName.toLowerCase())
        ) {
            return;
        }
        const id = "awrel-live-font-" + fontName.toLowerCase().replace(/[^a-z0-9]+/g, "-");
        if (document.getElementById(id)) return;
        const link = document.createElement("link");
        link.id = id;
        link.rel = "stylesheet";
        link.href = `https://fonts.googleapis.com/css2?family=${encodeURIComponent(fontName).replace(/%20/g, "+")}:wght@300;400;500;600;700&display=swap`;
        document.head.appendChild(link);
    }

    function hexToRgbParts(hex) {
        const clean = String(hex || "").replace("#", "").trim();
        const full = clean.length === 3
            ? clean[0] + clean[0] + clean[1] + clean[1] + clean[2] + clean[2]
            : clean;
        if (!/^[0-9a-fA-F]{6}$/.test(full)) return null;
        return [
            parseInt(full.slice(0, 2), 16),
            parseInt(full.slice(2, 4), 16),
            parseInt(full.slice(4, 6), 16),
        ];
    }

    function applyHexColorLive(hex) {
        const rgb = hexToRgbParts(hex);
        if (!rgb) return;
        const [r, g, b] = rgb;
        const stops = [50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950];
        const shades = {};
        stops.forEach((shade) => {
            let nr, ng, nb;
            if (shade <= 500) {
                const t = 1 - shade / 500;
                nr = Math.round(r + (255 - r) * t * 0.92);
                ng = Math.round(g + (255 - g) * t * 0.92);
                nb = Math.round(b + (255 - b) * t * 0.92);
            } else {
                const t = (shade - 500) / 520;
                nr = Math.round(r * (1 - t));
                ng = Math.round(g * (1 - t));
                nb = Math.round(b * (1 - t));
            }
            shades[shade] = `rgb(${nr} ${ng} ${nb})`;
        });
        applyColorShades(shades);
    }

    function unwrapEventDetail(event) {
        const raw = event?.detail;
        if (Array.isArray(raw)) {
            return raw[0] && typeof raw[0] === "object" ? raw[0] : {};
        }
        return raw && typeof raw === "object" ? raw : {};
    }

    window.addEventListener("awrel-color-synced", (event) => {
        const detail = unwrapEventDetail(event);
        if (detail.color) {
            document.documentElement.dataset.awrelPrimaryColor = detail.color;
        }
        if (detail.shades && Object.keys(detail.shades).length > 0) {
            applyColorShades(detail.shades);
        } else if (detail.color) {
            applyHexColorLive(detail.color);
        }
        window.dispatchEvent(new CustomEvent("awrel-sync-drawer"));
    });

    window.addEventListener("awrel-preview-updated", (event) => {
        const detail = unwrapEventDetail(event);
        const root = document.documentElement;

        if (detail.font) {
            ensureGoogleFontLoaded(detail.font);
            const fontStack = `"${detail.font}", ui-sans-serif, system-ui, sans-serif`;
            root.style.setProperty("--awrel-font-family", fontStack);
            root.style.setProperty("--font-sans", fontStack);
            root.style.setProperty("--font-family-sans", fontStack);
            document.body.style.fontFamily = fontStack;
        }

        if (detail.radius && RADIUS_MAP[detail.radius]) {
            root.style.setProperty("--awrel-border-radius", RADIUS_MAP[detail.radius]);
            root.dataset.awrelRadius = detail.radius;
        }

        if (detail.density) {
            root.dataset.awrelDensity = detail.density;
        }

        if (detail.topbarStyle) {
            root.dataset.awrelTopbarStyle = detail.topbarStyle;
        }

        if (detail.cardStyle) {
            root.dataset.awrelCardStyle = detail.cardStyle;
        }

        if (detail.sidebarActiveStyle) {
            root.dataset.awrelSidebarActive = detail.sidebarActiveStyle;
        }

        if (typeof detail.sidebarWidth === "number" && detail.sidebarWidth >= 180 && detail.sidebarWidth <= 400) {
            root.style.setProperty("--awrel-sidebar-width", `${detail.sidebarWidth}px`);
        }

        const boolFlags = {
            stickyTableActions: "awrelStickyActions",
            faviconSpinner: "awrelFaviconSpinner",
            loadingBar: "awrelLoadingBar",
            pageTransition: "awrelPageTransition",
            zenMode: "awrelZenMode",
            keyboardShortcuts: "awrelKeyboardShortcuts",
        };

        Object.entries(boolFlags).forEach(([prop, datasetKey]) => {
            if (typeof detail[prop] === "boolean") {
                if (detail[prop]) {
                    root.dataset[datasetKey] = "";
                } else {
                    delete root.dataset[datasetKey];
                }
            }
        });

        if (typeof detail.stickyTableActions === "boolean") {
            document.body.classList.toggle("awrel-sticky-actions", detail.stickyTableActions);
        }

        window.dispatchEvent(new CustomEvent("awrel-sync-drawer"));
    });

    // ─────────────────────────────────────────────────────────────────────────
    // ANIMATED FAVICON SPINNER (opt-in via data-awrel-favicon-spinner)
    // ─────────────────────────────────────────────────────────────────────────
    const FAVICON_SIZE = 32;
    const FAVICON_FRAME_MS = 110;
    const FAVICON_SPINNER_MIN_MS = 550;
    const FAVICON_SPINNER_MAX_MS = 5000;

    let isSpinnerActive = false;
    let faviconIntervalId = null;
    let faviconCanvas = null;
    let faviconCtx = null;
    let faviconStep = 0;
    let faviconStartedAt = 0;
    let faviconStopTimer = null;
    let faviconMaxTimer = null;
    let savedFaviconHref = "";
    let savedFaviconType = "";

    function isFaviconSpinnerEnabled() {
        return document.documentElement.dataset.awrelFaviconSpinner !== undefined;
    }

    function ensureFaviconCanvas() {
        if (!faviconCanvas) {
            faviconCanvas = document.createElement("canvas");
            faviconCanvas.width = FAVICON_SIZE;
            faviconCanvas.height = FAVICON_SIZE;
            faviconCtx = faviconCanvas.getContext("2d");
        }
        return faviconCtx;
    }

    function captureOriginalFavicons() {
        const real = Array.from(document.querySelectorAll('link[rel*="icon"]')).find((el) => {
            if (el.dataset.awrelSpinnerFavicon === "1") return false;
            const href = el.getAttribute("href") || "";
            return href !== "" && !href.startsWith("data:image/png;base64");
        });
        if (real) {
            savedFaviconHref = real.getAttribute("href") || "";
            savedFaviconType = real.getAttribute("type") || "";
        } else if (document.documentElement.dataset.awrelFaviconUrl) {
            savedFaviconHref = document.documentElement.dataset.awrelFaviconUrl;
            savedFaviconType = "";
        }
    }

    whenReady(captureOriginalFavicons);

    function setHeadFavicon(href, type, isSpinner) {
        if (!document.head) return;
        // Remove all existing icon links and insert a fresh <link> so Chrome/Edge
        // reliably repaints both spinner frames and the restored original favicon.
        document.querySelectorAll('link[rel*="icon"]').forEach((el) => el.remove());

        const link = document.createElement("link");
        link.rel = "icon";
        if (type) {
            link.type = type;
        }
        if (isSpinner) {
            link.dataset.awrelSpinnerFavicon = "1";
        }
        link.href = href;
        document.head.appendChild(link);
    }

    function drawSpinnerFrame() {
        if (!isSpinnerActive) return;
        const ctx = ensureFaviconCanvas();
        if (!ctx) return;

        const size = FAVICON_SIZE;
        const primaryColor = resolvePrimaryColor();

        ctx.clearRect(0, 0, size, size);
        faviconStep = (faviconStep + 1) % 8;
        const angle = (faviconStep * Math.PI) / 4;

        // Distinct branded squircle background in panel primary color
        const pad = 1;
        const r = 8;
        ctx.save();
        ctx.beginPath();
        ctx.moveTo(pad + r, pad);
        ctx.lineTo(size - pad - r, pad);
        ctx.quadraticCurveTo(size - pad, pad, size - pad, pad + r);
        ctx.lineTo(size - pad, size - pad - r);
        ctx.quadraticCurveTo(size - pad, size - pad, size - pad - r, size - pad);
        ctx.lineTo(pad + r, size - pad);
        ctx.quadraticCurveTo(pad, size - pad, pad, size - pad - r);
        ctx.lineTo(pad, pad + r);
        ctx.quadraticCurveTo(pad, pad, pad + r, pad);
        ctx.closePath();
        ctx.fillStyle = primaryColor;
        ctx.fill();

        // Crisp rotating white dual-arc + center dot inside the squircle
        const cx = size / 2;
        const cy = size / 2;
        const radius = 8.5;

        ctx.translate(cx, cy);
        ctx.rotate(angle);

        ctx.beginPath();
        ctx.arc(0, 0, radius, 0, Math.PI * 0.75);
        ctx.strokeStyle = "#ffffff";
        ctx.lineWidth = 3.2;
        ctx.lineCap = "round";
        ctx.stroke();

        ctx.beginPath();
        ctx.arc(0, 0, radius, Math.PI, Math.PI * 1.75);
        ctx.strokeStyle = "rgba(255, 255, 255, 0.45)";
        ctx.lineWidth = 3.2;
        ctx.lineCap = "round";
        ctx.stroke();

        ctx.beginPath();
        ctx.arc(0, 0, 2.2, 0, Math.PI * 2);
        ctx.fillStyle = "#ffffff";
        ctx.fill();

        ctx.restore();

        let dataUrl;
        try {
            dataUrl = faviconCanvas.toDataURL("image/png");
        } catch {
            return;
        }

        setHeadFavicon(dataUrl, "image/png", true);
    }

    function restoreOriginalFavicons() {
        const targetHref =
            document.documentElement.dataset.awrelFaviconUrl ||
            savedFaviconHref ||
            "/favicon.ico";

        setHeadFavicon(targetHref, savedFaviconType || "", false);
    }

    function clearFaviconTimers() {
        if (faviconIntervalId) {
            clearInterval(faviconIntervalId);
            faviconIntervalId = null;
        }
        if (faviconStopTimer) {
            clearTimeout(faviconStopTimer);
            faviconStopTimer = null;
        }
        if (faviconMaxTimer) {
            clearTimeout(faviconMaxTimer);
            faviconMaxTimer = null;
        }
    }

    function startFaviconSpinner() {
        if (!isFaviconSpinnerEnabled() || prefersReducedMotion()) return;

        if (!isSpinnerActive) {
            captureOriginalFavicons();
            isSpinnerActive = true;
            faviconStep = 0;
            faviconStartedAt = Date.now();
            clearFaviconTimers();
            drawSpinnerFrame();
            faviconIntervalId = setInterval(drawSpinnerFrame, FAVICON_FRAME_MS);
        } else {
            if (faviconStopTimer) {
                clearTimeout(faviconStopTimer);
                faviconStopTimer = null;
            }
        }

        // Hard safety timeout so the spinner can never stay stuck if a request/navigation aborts
        if (faviconMaxTimer) clearTimeout(faviconMaxTimer);
        faviconMaxTimer = setTimeout(finishStopFaviconSpinner, FAVICON_SPINNER_MAX_MS);
    }

    function finishStopFaviconSpinner() {
        clearFaviconTimers();
        if (!isSpinnerActive) return;
        isSpinnerActive = false;
        restoreOriginalFavicons();
    }

    function stopFaviconSpinner() {
        if (!isSpinnerActive) return;
        const elapsed = Date.now() - faviconStartedAt;
        const delay = Math.max(0, FAVICON_SPINNER_MIN_MS - elapsed);
        if (faviconStopTimer) clearTimeout(faviconStopTimer);
        faviconStopTimer = setTimeout(finishStopFaviconSpinner, delay);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // LIVEWIRE LIFECYCLE INTEGRATION (Branded favicon spinner on Livewire AJAX & SPA)
    // ─────────────────────────────────────────────────────────────────────────
    document.addEventListener("livewire:navigate", startFaviconSpinner);
    document.addEventListener("livewire:navigated", stopFaviconSpinner);

    onLivewireReady(() => {
        Livewire.hook("request", ({ succeed, fail }) => {
            if (!isFaviconSpinnerEnabled()) return;
            startFaviconSpinner();
            succeed(stopFaviconSpinner);
            fail(stopFaviconSpinner);
        });
    });

    // ─────────────────────────────────────────────────────────────────────────
    // DISABLED BUTTON SHAKE
    // ─────────────────────────────────────────────────────────────────────────
    document.addEventListener("pointerdown", (e) => {
        if (prefersReducedMotion()) return;
        const btn = e.target.closest?.('button:disabled, [role="button"][aria-disabled="true"]');
        if (!btn) return;
        btn.classList.remove("animate-shake");
        void btn.offsetWidth;
        btn.classList.add("animate-shake");
        setTimeout(() => btn.classList.remove("animate-shake"), 500);
    });

    // ─────────────────────────────────────────────────────────────────────────
    // OPTIMISTIC SIDEBAR ACTIVE STATE & SNAPPY PAGE TRANSITION
    // ─────────────────────────────────────────────────────────────────────────
    document.addEventListener("click", (e) => {
        const navLink = e.target.closest?.("a.fi-sidebar-item-btn, a.fi-topbar-item-btn");
        if (!navLink || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        document.querySelectorAll(".is-awrel-pending").forEach((el) => el.classList.remove("is-awrel-pending"));
        navLink.classList.add("is-awrel-pending");
    });

    document.addEventListener("livewire:navigated", () => {
        document.querySelectorAll(".is-awrel-pending").forEach((el) => el.classList.remove("is-awrel-pending"));

        if (document.documentElement.dataset.awrelPageTransition === undefined) return;
        if (prefersReducedMotion()) return;

        const main =
            document.querySelector(".fi-main-ctn") ||
            document.querySelector(".fi-main") ||
            document.querySelector("main");
        if (!main) return;

        main.style.animation = "none";
        void main.offsetWidth;
        main.style.animation = "awrel-fade-in 0.14s cubic-bezier(0.22, 1, 0.36, 1)";
    });

    // ─────────────────────────────────────────────────────────────────────────
    // BUTTON SUBMIT LOADING (opt-in via data-awrel-button-submit-loading)
    // ─────────────────────────────────────────────────────────────────────────
    if (document.documentElement.dataset.awrelButtonSubmitLoading !== undefined) {
        const BUTTON_STALE_TIMEOUT_MS = 15000;
        const loadingButtons = new WeakSet();

        function createSpinner() {
            const spinner = document.createElement("span");
            spinner.className = "awrel-btn-spinner";
            spinner.setAttribute("aria-hidden", "true");
            return spinner;
        }

        function captureButton(btn) {
            if (loadingButtons.has(btn) || btn.disabled) return;
            loadingButtons.add(btn);
            btn.dataset.awrelLoadingAt = String(Date.now());
            btn.disabled = true;
            btn.classList.add("fi-disabled");
            btn.prepend(createSpinner());
        }

        function restoreButton(btn) {
            if (!loadingButtons.has(btn)) return;
            loadingButtons.delete(btn);
            btn.disabled = false;
            btn.classList.remove("fi-disabled");
            delete btn.dataset.awrelLoadingAt;
            btn.querySelectorAll(":scope > .awrel-btn-spinner").forEach((s) => s.remove());
        }

        document.addEventListener("click", (e) => {
            const trigger = e.target.closest?.("[wire\\:click]");
            if (!trigger) return;
            const btn = trigger.closest("button, [role='button']");
            if (!btn || btn.classList.contains("awrel-preset-btn")) return;
            captureButton(btn);
        });

        document.addEventListener("submit", (e) => {
            const form = e.target;
            if (!form || !form.hasAttribute?.("wire:submit")) return;
            const btn = form.querySelector("button[type='submit']");
            if (btn) captureButton(btn);
        });

        onLivewireReady(() => {
            Livewire.hook("request", ({ succeed, fail }) => {
                const restoreAll = () => {
                    document.querySelectorAll("button[data-awrel-loading-at]").forEach(restoreButton);
                };
                succeed(restoreAll);
                fail(restoreAll);
            });
        });

        setInterval(() => {
            const now = Date.now();
            document.querySelectorAll("button[data-awrel-loading-at]").forEach((btn) => {
                const startedAt = Number(btn.dataset.awrelLoadingAt || 0);
                if (now - startedAt >= BUTTON_STALE_TIMEOUT_MS) {
                    restoreButton(btn);
                }
            });
        }, 3000);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // UNSAVED CHANGES GUARD (opt-in via data-awrel-unsaved-changes-guard)
    // ─────────────────────────────────────────────────────────────────────────
    if (document.documentElement.dataset.awrelUnsavedChangesGuard !== undefined) {
        let formDirty = false;

        function isTrackableInput(target) {
            if (!target || !target.closest) return false;
            const form = target.closest("form");
            if (!form || form.hasAttribute("data-awrel-ignore-dirty")) return false;
            if (target.type === "search") return false;
            if (target.closest(".fi-ta-search-field, .fi-global-search-field, .fi-ta-filters")) {
                return false;
            }
            return true;
        }

        document.addEventListener("input", (e) => {
            if (isTrackableInput(e.target)) formDirty = true;
        });

        document.addEventListener("change", (e) => {
            if (isTrackableInput(e.target)) formDirty = true;
        });

        document.addEventListener("submit", () => {
            formDirty = false;
        });

        document.addEventListener("livewire:navigated", () => {
            formDirty = false;
        });

        document.addEventListener("livewire:navigating", (e) => {
            if (!formDirty) return;
            if (!window.confirm("You have unsaved changes. Leave anyway?")) {
                e.preventDefault();
            } else {
                formDirty = false;
            }
        });

        window.addEventListener("beforeunload", (e) => {
            if (!formDirty) return;
            e.preventDefault();
            e.returnValue = "";
        });

        onLivewireReady(() => {
            Livewire.hook("request", ({ succeed }) => {
                succeed(() => {
                    formDirty = false;
                });
            });
        });
    }

    // ─────────────────────────────────────────────────────────────────────────
    // ZEN FOCUS MODE (opt-in via data-awrel-zen-mode, Alt+Shift+Z)
    // ─────────────────────────────────────────────────────────────────────────
    function isZenModeFeatureEnabled() {
        return document.documentElement.dataset.awrelZenMode !== undefined;
    }

    let zenPill = null;

    function ensureZenPill() {
        if (zenPill && zenPill.isConnected) return zenPill;
        zenPill = document.createElement("button");
        zenPill.type = "button";
        zenPill.className = "awrel-zen-pill";
        zenPill.innerHTML =
            '<span class="awrel-zen-dot"></span><span>Zen Mode</span><kbd>Esc</kbd>';
        zenPill.title = "Exit Zen Mode (Esc or Alt+Shift+Z)";
        zenPill.addEventListener("click", () => setZenMode(false));
        document.body.appendChild(zenPill);
        return zenPill;
    }

    function setZenMode(enabled) {
        if (!isZenModeFeatureEnabled()) return;
        const root = document.documentElement;
        root.classList.toggle("awrel-zen-mode", enabled);
        try {
            sessionStorage.setItem("awrel_zen_mode", enabled ? "1" : "0");
        } catch {
            // Ignore storage restrictions.
        }
        if (enabled) {
            ensureZenPill();
        }
    }

    function toggleZenMode() {
        setZenMode(!document.documentElement.classList.contains("awrel-zen-mode"));
    }

    function toggleDarkMode() {
        const html = document.documentElement;
        const isDark = html.classList.contains("dark");
        const nextTheme = isDark ? "light" : "dark";
        html.classList.toggle("dark", !isDark);
        try {
            localStorage.setItem("theme", nextTheme);
        } catch {
            // Ignore storage restrictions.
        }
        window.dispatchEvent(new CustomEvent("theme-changed", { detail: nextTheme }));
    }

    // ─────────────────────────────────────────────────────────────────────────
    // KEYBOARD SHORTCUTS OVERLAY (opt-in via data-awrel-keyboard-shortcuts)
    // ─────────────────────────────────────────────────────────────────────────
    let shortcutsDialog = null;

    function ensureShortcutsDialog() {
        if (shortcutsDialog && shortcutsDialog.isConnected) return shortcutsDialog;

        const dialog = document.createElement("dialog");
        dialog.className = "awrel-shortcuts-dialog";
        dialog.setAttribute("aria-label", "Keyboard Shortcuts");
        dialog.innerHTML = `
            <div class="awrel-shortcuts-header">
                <h3>Keyboard Shortcuts</h3>
                <button type="button" class="awrel-shortcuts-close" aria-label="Close">&times;</button>
            </div>
            <div class="awrel-shortcuts-list">
                <div class="awrel-shortcut-row">
                    <span>Quick Command Palette</span>
                    <span class="awrel-shortcut-keys"><kbd>Ctrl / ⌘</kbd><kbd>J</kbd></span>
                </div>
                <div class="awrel-shortcut-row">
                    <span>Open Keyboard Shortcuts</span>
                    <span class="awrel-shortcut-keys"><kbd>?</kbd></span>
                </div>
                <div class="awrel-shortcut-row">
                    <span>Toggle Zen Focus Mode</span>
                    <span class="awrel-shortcut-keys"><kbd>Alt</kbd><kbd>Shift</kbd><kbd>Z</kbd></span>
                </div>
                <div class="awrel-shortcut-row">
                    <span>Toggle Dark / Light Mode</span>
                    <span class="awrel-shortcut-keys"><kbd>Alt</kbd><kbd>Shift</kbd><kbd>D</kbd></span>
                </div>
                <div class="awrel-shortcut-row">
                    <span>Save Current Form</span>
                    <span class="awrel-shortcut-keys"><kbd>Ctrl / ⌘</kbd><kbd>S</kbd></span>
                </div>
                <div class="awrel-shortcut-row">
                    <span>Global Search</span>
                    <span class="awrel-shortcut-keys"><kbd>Ctrl / ⌘</kbd><kbd>K</kbd></span>
                </div>
                <div class="awrel-shortcut-row">
                    <span>Exit Zen Mode / Close Dialog</span>
                    <span class="awrel-shortcut-keys"><kbd>Esc</kbd></span>
                </div>
            </div>
        `;

        dialog.querySelector(".awrel-shortcuts-close").addEventListener("click", () => dialog.close());
        dialog.addEventListener("click", (e) => {
            if (e.target === dialog) dialog.close();
        });

        document.body.appendChild(dialog);
        shortcutsDialog = dialog;
        return dialog;
    }

    document.addEventListener("keydown", (e) => {
        if (e.altKey && e.shiftKey && e.key.toLowerCase() === "z" && isZenModeFeatureEnabled()) {
            e.preventDefault();
            toggleZenMode();
            return;
        }

        if (e.altKey && e.shiftKey && e.key.toLowerCase() === "d") {
            e.preventDefault();
            toggleDarkMode();
            return;
        }

        if (e.key === "Escape" && document.documentElement.classList.contains("awrel-zen-mode")) {
            setZenMode(false);
            return;
        }

        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === "j") {
            if (document.documentElement.dataset.awrelCommandPalette !== undefined) {
                e.preventDefault();
                window.dispatchEvent(new CustomEvent("awrel-toggle-cmd"));
                return;
            }
        }

        if (
            e.key === "?" &&
            !e.ctrlKey &&
            !e.metaKey &&
            !e.altKey &&
            !isEditableTarget(e.target) &&
            document.documentElement.dataset.awrelKeyboardShortcuts !== undefined
        ) {
            e.preventDefault();
            const dialog = ensureShortcutsDialog();
            if (dialog.open) {
                dialog.close();
            } else {
                dialog.showModal();
            }
        }
    });

    // ─────────────────────────────────────────────────────────────────────────
    // DOM-DEPENDENT FEATURES
    // ─────────────────────────────────────────────────────────────────────────
    whenReady(() => {
        // Restore Zen Mode across wire:navigate if active in session
        if (isZenModeFeatureEnabled()) {
            try {
                if (sessionStorage.getItem("awrel_zen_mode") === "1") {
                    setZenMode(true);
                }
            } catch {
                // Ignore storage restrictions.
            }
        }

        // ── AUTOMATIC TABLE SKELETON LOADER ──
        function createSkeletonCell(widthPercent) {
            const cell = document.createElement("div");
            cell.className = "awrel-skeleton-cell";
            const bar = document.createElement("div");
            bar.className = "awrel-skeleton-bar";
            bar.style.width = widthPercent + "%";
            cell.appendChild(bar);
            return cell;
        }

        function createTableSkeleton() {
            const wrapper = document.createElement("div");
            wrapper.className = "awrel-table-skeleton";

            const header = document.createElement("div");
            header.className = "awrel-table-skeleton-header";
            [22, 18, 16, 20, 14, 10].forEach((w) => header.appendChild(createSkeletonCell(w)));
            wrapper.appendChild(header);

            [
                [38, 24, 30, 18, 14, 12],
                [32, 28, 22, 24, 16, 10],
                [42, 20, 26, 16, 12, 14],
                [28, 32, 20, 26, 18, 10],
                [36, 22, 28, 20, 14, 12],
                [30, 26, 34, 18, 16, 10],
            ].forEach((widths) => {
                const row = document.createElement("div");
                row.className = "awrel-table-skeleton-row";
                widths.forEach((w) => row.appendChild(createSkeletonCell(w)));
                wrapper.appendChild(row);
            });

            return wrapper;
        }

        function injectTableSkeleton(container) {
            if (container.querySelector(".awrel-table-skeleton")) return;
            container.innerHTML = "";
            container.appendChild(createTableSkeleton());
        }

        // ── STATS OVERVIEW SKELETON LOADER ──
        function createStatsSkeleton(columnCount) {
            const skeleton = document.createElement("div");
            skeleton.className = "awrel-stats-skeleton";
            const cols = Math.min(columnCount || 4, 6);
            skeleton.style.gridTemplateColumns = `repeat(${cols}, 1fr)`;

            for (let i = 0; i < cols; i++) {
                const card = document.createElement("div");
                card.className = "awrel-skeleton-card";
                card.innerHTML =
                    '<div class="awrel-skeleton-card-icon"></div>' +
                    '<div class="awrel-skeleton-card-value"></div>' +
                    '<div class="awrel-skeleton-card-label"></div>';
                skeleton.appendChild(card);
            }
            return skeleton;
        }

        function injectStatsSkeleton(container) {
            if (container.querySelector(".awrel-stats-skeleton")) return;
            if (container.querySelector(".fi-wi-stats-overview-stat")) return;

            let columnCount = 4;
            try {
                const gridTemplate = getComputedStyle(container).gridTemplateColumns;
                if (gridTemplate) {
                    const parts = gridTemplate.split(/\s+/);
                    if (parts.length > 0 && parts.length <= 6) {
                        columnCount = parts.length;
                    }
                }
            } catch {
                // Use default 4 columns.
            }

            container.appendChild(createStatsSkeleton(columnCount));

            const realStatsObserver = new MutationObserver(() => {
                if (container.querySelector(".fi-wi-stats-overview-stat")) {
                    container.querySelector(".awrel-stats-skeleton")?.remove();
                    realStatsObserver.disconnect();
                }
            });
            realStatsObserver.observe(container, { childList: true, subtree: true });
        }

        // ── IMAGE SKELETON ──
        function setupImageSkeleton(img) {
            if (
                img.classList.contains("awrel-img-skeleton") ||
                !img.closest(".fi-ta-cell, .fi-wi-stats-overview-stat")
            ) {
                return;
            }
            if (img.complete && img.naturalWidth > 0) return;

            img.classList.add("awrel-img-skeleton");
            const clear = () => img.classList.remove("awrel-img-skeleton");
            img.addEventListener("load", clear, { once: true });
            img.addEventListener("error", clear, { once: true });
        }

        // ── TOAST COUNTDOWN ──
        const toastCountdownEnabled =
            document.documentElement.dataset.awrelToastCountdown !== undefined;

        function attachToastBar(notification) {
            if (!toastCountdownEnabled) return;
            if (notification.querySelector(".awrel-toast-bar")) return;
            const bar = document.createElement("div");
            bar.className = "awrel-toast-bar";
            notification.appendChild(bar);
        }

        // Clean up any legacy autosave label left over from older cached builds
        document.querySelectorAll(".awrel-autosave-label").forEach((el) => el.remove());

        // Unified MutationObserver for skeletons & toasts (skips leaf nodes without children)
        const domObserver = new MutationObserver((mutations) => {
            for (const mutation of mutations) {
                if (mutation.addedNodes.length === 0) continue;

                for (const node of mutation.addedNodes) {
                    if (node.nodeType !== 1) continue;

                    const hasChildren = node.childElementCount > 0;

                    if (node.matches(".fi-ta-table-loading-ctn")) {
                        injectTableSkeleton(node);
                    } else if (hasChildren) {
                        node.querySelectorAll(".fi-ta-table-loading-ctn").forEach(injectTableSkeleton);
                    }

                    if (document.documentElement.dataset.awrelStickyActions !== undefined) {
                        if (node.matches(".fi-ta-table")) {
                            initDragScroll(node);
                        } else if (hasChildren) {
                            node.querySelectorAll(".fi-ta-table").forEach(initDragScroll);
                        }
                    }

                    if (node.matches(".fi-wi-stats-overview")) {
                        injectStatsSkeleton(node);
                    } else if (hasChildren) {
                        node.querySelectorAll(".fi-wi-stats-overview").forEach(injectStatsSkeleton);
                    }

                    if (node.tagName === "IMG") {
                        setupImageSkeleton(node);
                    } else if (hasChildren) {
                        node.querySelectorAll("img").forEach(setupImageSkeleton);
                    }

                    if (toastCountdownEnabled) {
                        if (node.matches(".fi-no .fi-no-notification")) {
                            attachToastBar(node);
                        } else if (hasChildren) {
                            node.querySelectorAll(".fi-no .fi-no-notification").forEach(attachToastBar);
                        }
                    }
                }
            }
        });

        domObserver.observe(document.documentElement, {
            childList: true,
            subtree: true,
        });

        // Initial scan
        document.querySelectorAll(".fi-ta-table-loading-ctn").forEach(injectTableSkeleton);
        document.querySelectorAll(".fi-wi-stats-overview").forEach(injectStatsSkeleton);
        document.querySelectorAll("img").forEach(setupImageSkeleton);
        if (toastCountdownEnabled) {
            document.querySelectorAll(".fi-no .fi-no-notification").forEach(attachToastBar);
        }

        // ── STICKY TABLE ACTIONS & SAFE DRAG-TO-SCROLL ──
        function initDragScroll(table) {
            if (table.dataset.dragInitialized) return;
            table.dataset.dragInitialized = "true";

            const scroller = table.closest(".fi-ta-content-ctn") || table;
            let isDown = false;
            let startX = 0;
            let scrollLeft = 0;

            scroller.addEventListener("mousedown", (e) => {
                if (e.button !== 0) return;
                if (e.target.closest("a, button, input, select, textarea, label, [role='button']")) {
                    return;
                }
                isDown = true;
                startX = e.pageX - scroller.offsetLeft;
                scrollLeft = scroller.scrollLeft;
                scroller.style.cursor = "grabbing";
            });

            const stopDrag = () => {
                if (!isDown) return;
                isDown = false;
                scroller.style.cursor = "";
            };

            scroller.addEventListener("mouseleave", stopDrag);
            window.addEventListener("mouseup", stopDrag);

            scroller.addEventListener("mousemove", (e) => {
                if (!isDown) return;
                e.preventDefault();
                const x = e.pageX - scroller.offsetLeft;
                scroller.scrollLeft = scrollLeft - (x - startX) * 1.4;
            });
        }

        function applyStickyActions() {
            const enabled = document.documentElement.dataset.awrelStickyActions !== undefined;
            document.body.classList.toggle("awrel-sticky-actions", enabled);
            if (enabled) {
                document.querySelectorAll(".fi-ta-table").forEach(initDragScroll);
            }
        }

        applyStickyActions();
        document.addEventListener("livewire:navigated", applyStickyActions);

        // ── OFFLINE / BACK ONLINE BANNER ──
        if (document.documentElement.dataset.awrelOfflineBanner !== undefined) {
            let banner = null;
            let onlineTimer = null;

            function ensureBanner() {
                if (banner && banner.isConnected) return banner;
                banner = document.createElement("div");
                banner.className = "awrel-offline-banner";
                banner.setAttribute("role", "status");
                banner.setAttribute("aria-live", "polite");
                document.body.appendChild(banner);
                return banner;
            }

            function showOffline() {
                if (onlineTimer) clearTimeout(onlineTimer);
                const el = ensureBanner();
                el.classList.remove("is-online");
                el.textContent = "You are offline — changes may not be saved.";
                requestAnimationFrame(() => el.classList.add("is-visible"));
            }

            function showBackOnline() {
                if (!banner) return;
                banner.classList.add("is-online");
                banner.textContent = "Back online — connection restored.";
                banner.classList.add("is-visible");
                if (onlineTimer) clearTimeout(onlineTimer);
                onlineTimer = setTimeout(() => {
                    banner.classList.remove("is-visible");
                }, 3000);
            }

            window.addEventListener("offline", showOffline);
            window.addEventListener("online", showBackOnline);
            if (!navigator.onLine) showOffline();
        }

        // ── SCROLL-TO-TOP BUTTON WITH CIRCULAR PROGRESS RING ──
        if (document.documentElement.dataset.awrelScrollToTop !== undefined) {
            const circumference = 2 * Math.PI * 18;
            let btn = null;
            let ringFill = null;
            let ticking = false;

            function getScrollState() {
                const winTop = window.scrollY || document.documentElement.scrollTop || 0;
                const winMax = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                const mainEl = document.querySelector(".fi-main-ctn");
                if (mainEl && mainEl.scrollTop > 0) {
                    return { top: mainEl.scrollTop, max: mainEl.scrollHeight - mainEl.clientHeight, target: mainEl };
                }
                return { top: winTop, max: winMax, target: window };
            }

            function updateScrollProgress() {
                ticking = false;
                if (!btn || !ringFill) return;
                const { top, max } = getScrollState();
                const ratio = max > 0 ? Math.min(1, Math.max(0, top / max)) : 0;

                btn.classList.toggle("is-visible", top > 240);
                ringFill.style.strokeDashoffset = String(circumference * (1 - ratio));
            }

            const onScroll = () => {
                if (!ticking) {
                    ticking = true;
                    requestAnimationFrame(updateScrollProgress);
                }
            };

            function ensureScrollToTopButton() {
                if (btn && btn.isConnected) return;
                btn = document.createElement("button");
                btn.type = "button";
                btn.className = "awrel-scroll-top";
                btn.setAttribute("aria-label", "Scroll to top");
                btn.innerHTML = `
                    <svg class="awrel-scroll-ring" viewBox="0 0 40 40" width="40" height="40" aria-hidden="true">
                        <circle class="awrel-scroll-ring-track" cx="20" cy="20" r="18" />
                        <circle class="awrel-scroll-ring-fill" cx="20" cy="20" r="18" />
                    </svg>
                    <svg class="awrel-scroll-arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="18" height="18" aria-hidden="true">
                        <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"/>
                    </svg>
                `;
                ringFill = btn.querySelector(".awrel-scroll-ring-fill");
                ringFill.style.strokeDasharray = String(circumference);
                ringFill.style.strokeDashoffset = String(circumference);
                btn.addEventListener("click", () => {
                    const { target } = getScrollState();
                    target.scrollTo({
                        top: 0,
                        behavior: prefersReducedMotion() ? "auto" : "smooth",
                    });
                });
                document.body.appendChild(btn);
                document.querySelector(".fi-main-ctn")?.addEventListener("scroll", onScroll, { passive: true });
                updateScrollProgress();
            }

            window.addEventListener("scroll", onScroll, { passive: true });
            ensureScrollToTopButton();
            document.addEventListener("livewire:navigated", ensureScrollToTopButton);
        }

        document.addEventListener("click", (e) => {
            if (e.target.closest?.("[data-awrel-toggle-theme]")) {
                toggleDarkMode();
                return;
            }
            if (e.target.closest?.("[data-awrel-toggle-zen]")) {
                toggleZenMode();
                return;
            }
            if (e.target.closest?.("[data-awrel-open-cmd]")) {
                window.dispatchEvent(new CustomEvent("awrel-toggle-cmd"));
                return;
            }
            if (e.target.closest?.("[data-awrel-toggle-pin]")) {
                window.dispatchEvent(new CustomEvent("awrel-toggle-pin-current"));
                return;
            }
        });

        // ── PINNED FAVORITES & RECENT PAGES HISTORY ──
        function readStorageList(key) {
            try {
                const parsed = JSON.parse(localStorage.getItem(key) || "[]");
                return Array.isArray(parsed) ? parsed : [];
            } catch {
                return [];
            }
        }

        function writeStorageList(key, items) {
            try {
                localStorage.setItem(key, JSON.stringify(items));
            } catch {
                // Ignore storage restrictions.
            }
        }

        function getCurrentPageMeta() {
            const heading =
                document.querySelector(".fi-header-heading")?.textContent?.trim() ||
                document.title.split(" - ")[0]?.trim() ||
                window.location.pathname;
            return {
                title: heading,
                path: window.location.pathname,
                url: window.location.pathname + window.location.search,
            };
        }

        function navigateSpa(url) {
            const panelUsesSpa = Boolean(document.querySelector("a[wire\\:navigate]"));
            if (panelUsesSpa && typeof Livewire !== "undefined" && typeof Livewire.navigate === "function") {
                Livewire.navigate(url);
            } else {
                window.location.href = url;
            }
        }

        function recordRecentPage() {
            const meta = getCurrentPageMeta();
            if (!meta.path || meta.path === "/") return;
            const list = readStorageList("awrel_recent_pages").filter((p) => p.path !== meta.path);
            list.unshift(meta);
            writeStorageList("awrel_recent_pages", list.slice(0, 6));
        }

        function syncPinButtonState() {
            const pinBtn = document.querySelector("[data-awrel-toggle-pin]");
            if (!pinBtn) return;
            const pinned = readStorageList("awrel_pinned_pages");
            const isPinned = pinned.some((p) => p.path === window.location.pathname);
            pinBtn.classList.toggle("is-pinned", isPinned);
            pinBtn.title = isPinned ? "Remove from Pinned Favorites" : "Pin Current Page to Favorites";
        }

        function togglePinCurrentPage() {
            const meta = getCurrentPageMeta();
            const pinned = readStorageList("awrel_pinned_pages");
            const exists = pinned.some((p) => p.path === meta.path);
            const next = exists
                ? pinned.filter((p) => p.path !== meta.path)
                : [meta, ...pinned].slice(0, 12);
            writeStorageList("awrel_pinned_pages", next);
            syncPinButtonState();
        }

        if (document.documentElement.dataset.awrelPinnedFavorites !== undefined) {
            recordRecentPage();
            syncPinButtonState();
            document.addEventListener("livewire:navigated", () => {
                recordRecentPage();
                syncPinButtonState();
            });
            window.addEventListener("awrel-toggle-pin-current", togglePinCurrentPage);
        }

        // ── SAVED TABLE VIEWS BAR (Filter Sets on every Filament Table) ──
        if (document.documentElement.dataset.awrelSavedTableViews !== undefined) {
            async function mountTableViewsBar() {
                const tableCtn = document.querySelector(".fi-ta-ctn");
                const apiUrl = document.documentElement.dataset.awrelTableViewsUrl;
                if (!tableCtn || !apiUrl) return;
                if (tableCtn.previousElementSibling?.classList.contains("awrel-views-bar")) return;

                const path = window.location.pathname;
                const currentQuery = window.location.search || "";

                const bar = document.createElement("div");
                bar.className = "awrel-views-bar";
                bar.innerHTML = '<span class="awrel-views-label">Views</span><div class="awrel-views-pills"></div><div class="awrel-views-actions"></div>';
                tableCtn.parentNode.insertBefore(bar, tableCtn);

                const pillsEl = bar.querySelector(".awrel-views-pills");
                const actionsEl = bar.querySelector(".awrel-views-actions");

                async function loadAndRender() {
                    let views = [];
                    try {
                        const res = await fetch(`${apiUrl}?path=${encodeURIComponent(path)}`, {
                            headers: { Accept: "application/json" },
                            credentials: "same-origin",
                        });
                        if (res.ok) {
                            const json = await res.json();
                            views = Array.isArray(json.views) ? json.views : [];
                        }
                    } catch {
                        // Ignore fetch errors.
                    }

                    const activeQuery = window.location.search || "";
                    const isAllActive = activeQuery === "" || !views.some((v) => (v.query_string || "") === activeQuery);

                    pillsEl.innerHTML = "";

                    const allBtn = document.createElement("button");
                    allBtn.type = "button";
                    allBtn.className = `awrel-view-pill ${isAllActive && activeQuery === "" ? "is-active" : ""}`;
                    allBtn.textContent = "All Records";
                    allBtn.addEventListener("click", () => navigateSpa(path));
                    pillsEl.appendChild(allBtn);

                    views.forEach((view) => {
                        const qs = view.query_string || "";
                        const isMatch = qs !== "" && activeQuery === qs;
                        const pill = document.createElement("div");
                        pill.className = `awrel-view-pill ${isMatch ? "is-active" : ""}`;

                        const linkBtn = document.createElement("button");
                        linkBtn.type = "button";
                        linkBtn.className = "awrel-view-pill-name";
                        linkBtn.textContent = view.name;
                        linkBtn.addEventListener("click", () => navigateSpa(path + qs));

                        const delBtn = document.createElement("button");
                        delBtn.type = "button";
                        delBtn.className = "awrel-view-pill-del";
                        delBtn.setAttribute("aria-label", `Delete view ${view.name}`);
                        delBtn.textContent = "×";
                        delBtn.addEventListener("click", async (e) => {
                            e.stopPropagation();
                            try {
                                await fetch(`${apiUrl}/${view.id}`, {
                                    method: "DELETE",
                                    headers: {
                                        Accept: "application/json",
                                        "X-CSRF-TOKEN": getCsrfToken(),
                                    },
                                    credentials: "same-origin",
                                });
                                loadAndRender();
                            } catch {}
                        });

                        pill.appendChild(linkBtn);
                        pill.appendChild(delBtn);
                        pillsEl.appendChild(pill);
                    });
                }

                function renderSaveTrigger() {
                    actionsEl.innerHTML = "";
                    const saveBtn = document.createElement("button");
                    saveBtn.type = "button";
                    saveBtn.className = "awrel-view-save-btn";
                    saveBtn.textContent = "+ Save View";
                    saveBtn.addEventListener("click", () => {
                        actionsEl.innerHTML = "";
                        const form = document.createElement("form");
                        form.className = "awrel-view-save-form";
                        form.setAttribute("data-awrel-ignore-dirty", "");
                        form.innerHTML =
                            '<input type="text" class="awrel-view-name-input" placeholder="View name..." maxlength="80" required />' +
                            '<button type="submit" class="awrel-view-confirm-btn">Save</button>' +
                            '<button type="button" class="awrel-view-cancel-btn">Cancel</button>';

                        const input = form.querySelector(".awrel-view-name-input");
                        form.querySelector(".awrel-view-cancel-btn").addEventListener("click", renderSaveTrigger);

                        form.addEventListener("submit", async (e) => {
                            e.preventDefault();
                            const name = input.value.trim();
                            if (!name) return;
                            try {
                                const res = await fetch(apiUrl, {
                                    method: "POST",
                                    headers: {
                                        "Content-Type": "application/json",
                                        Accept: "application/json",
                                        "X-CSRF-TOKEN": getCsrfToken(),
                                    },
                                    credentials: "same-origin",
                                    body: JSON.stringify({
                                        resource_path: path,
                                        name,
                                        query_string: window.location.search || currentQuery,
                                    }),
                                });
                                if (res.ok) {
                                    renderSaveTrigger();
                                    loadAndRender();
                                }
                            } catch {}
                        });

                        actionsEl.appendChild(form);
                        input.focus();
                    });
                    actionsEl.appendChild(saveBtn);
                }

                renderSaveTrigger();
                loadAndRender();
            }

            mountTableViewsBar();
            document.addEventListener("livewire:navigated", () => {
                setTimeout(mountTableViewsBar, 50);
            });
        }

        // ── PRESETS & SERVER PERSISTENCE ──

        const QUICK_PRESETS = [
            { key: "nextjs-minimal", label: "Next.js Minimal", color: "#18181b", font: "Geist", topbar: "minimal", card: "bordered", density: "compact", radius: "lg", sidebar: "left-bar" },
            { key: "awrel-amber", label: "Awrel Amber", color: "#f59e0b", font: "Plus Jakarta Sans", topbar: "glass", card: "elevated", density: "comfortable", radius: "2xl", sidebar: "left-bar" },
            { key: "midnight-indigo", label: "Midnight Indigo", color: "#6366f1", font: "Inter", topbar: "glass", card: "elevated", density: "comfortable", radius: "xl", sidebar: "left-bar" },
            { key: "emerald-glass", label: "Emerald Glass", color: "#10b981", font: "Plus Jakarta Sans", topbar: "glass", card: "glass", density: "comfortable", radius: "2xl", sidebar: "soft-glow" },
            { key: "rose-quartz", label: "Rose Quartz", color: "#f43f5e", font: "Instrument Sans", topbar: "minimal", card: "elevated", density: "spacious", radius: "xl", sidebar: "soft-glow" },
            { key: "oceanic-cyan", label: "Oceanic Cyan", color: "#06b6d4", font: "Plus Jakarta Sans", topbar: "solid", card: "bordered", density: "comfortable", radius: "lg", sidebar: "pill" },
        ];

        const QUICK_SWATCHES = ["#18181b", "#6366f1", "#3b82f6", "#06b6d4", "#10b981", "#f59e0b", "#f43f5e", "#8b5cf6"];

        // Clean up any old localStorage preview so DB is always single source of truth
        try { localStorage.removeItem("awrel_user_preview"); } catch {}

        let pendingServerPayload = {};
        let saveDebounceTimer = null;
        let statusHideTimer = null;
        let studioScope = "workspace";
        const PERSONAL_KEYS = new Set(["density", "topbar_style", "card_style", "sidebar_active_style", "sidebar_position", "table_striped_rows", "ambient_gradient"]);

        function setStudioStatus(text, stateClass = "") {
            const badge = document.querySelector(".awrel-drawer-status");
            if (!badge) return;
            badge.textContent = text;
            badge.className = `awrel-drawer-status is-visible ${stateClass}`.trim();
            if (statusHideTimer) clearTimeout(statusHideTimer);
            if (stateClass === "is-saved") {
                statusHideTimer = setTimeout(() => badge.classList.remove("is-visible"), 2200);
            }
        }

        function getCsrfToken() {
            return (
                document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") ||
                document.documentElement.dataset.awrelCsrf ||
                ""
            );
        }

        function persistThemeToServer(dbPatch) {
            const isPersonal = studioScope === "personal" && document.documentElement.dataset.awrelPerUserPrefs !== undefined;
            const targetUrl = isPersonal
                ? document.documentElement.dataset.awrelUserPrefsUrl
                : document.documentElement.dataset.awrelSaveUrl;
            if (!targetUrl) return;

            const filteredPatch = isPersonal
                ? Object.fromEntries(Object.entries(dbPatch).filter(([k]) => PERSONAL_KEYS.has(k)))
                : dbPatch;
            if (Object.keys(filteredPatch).length === 0) return;

            pendingServerPayload = { ...pendingServerPayload, ...filteredPatch };
            setStudioStatus("Saving...", "is-saving");

            if (saveDebounceTimer) clearTimeout(saveDebounceTimer);
            saveDebounceTimer = setTimeout(async () => {
                const payload = { ...pendingServerPayload };
                pendingServerPayload = {};
                try {
                    const res = await fetch(targetUrl, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": getCsrfToken(),
                        },
                        credentials: "same-origin",
                        body: JSON.stringify(payload),
                    });
                    if (res.ok) {
                        setStudioStatus(isPersonal ? "Saved for you ✓" : "Saved ✓", "is-saved");
                        if (!isPersonal && typeof Livewire !== "undefined" && typeof Livewire.dispatch === "function") {
                            Livewire.dispatch("awrel-studio-saved");
                        }
                    } else {
                        setStudioStatus("Save failed", "is-error");
                    }
                } catch {
                    setStudioStatus("Offline", "is-error");
                }
            }, 250);
        }

        function applyAndSaveTheme(patch) {
            const root = document.documentElement;
            const dbPatch = {};

            if (patch.color) {
                applyHexColorLive(patch.color);
                root.dataset.awrelPrimaryColor = patch.color;
                dbPatch.primary_color = patch.color;
            }
            if (patch.font) {
                ensureGoogleFontLoaded(patch.font);
                const fontStack = `"${patch.font}", ui-sans-serif, system-ui, sans-serif`;
                root.style.setProperty("--awrel-font-family", fontStack);
                root.style.setProperty("--font-sans", fontStack);
                root.style.setProperty("--font-family-sans", fontStack);
                document.body.style.fontFamily = fontStack;
                dbPatch.font_family = patch.font;
            }
            if (patch.radius && RADIUS_MAP[patch.radius]) {
                root.style.setProperty("--awrel-border-radius", RADIUS_MAP[patch.radius]);
                root.dataset.awrelRadius = patch.radius;
                dbPatch.border_radius = patch.radius;
            }
            if (patch.density) {
                root.dataset.awrelDensity = patch.density;
                dbPatch.density = patch.density;
            }
            if (patch.topbar) {
                root.dataset.awrelTopbarStyle = patch.topbar;
                dbPatch.topbar_style = patch.topbar;
            }
            if (patch.card) {
                root.dataset.awrelCardStyle = patch.card;
                dbPatch.card_style = patch.card;
            }
            if (patch.sidebar) {
                root.dataset.awrelSidebarActive = patch.sidebar;
                dbPatch.sidebar_active_style = patch.sidebar;
            }

            if (Object.keys(dbPatch).length > 0) {
                persistThemeToServer(dbPatch);
            }

            snapshotAwrelDataset();
            window.dispatchEvent(new CustomEvent("awrel-sync-drawer"));
        }

        // ── FLOATING LIVE THEME CUSTOMIZER DRAWER ──
        if (document.documentElement.dataset.awrelFloatingCustomizer !== undefined) {
            let drawerEl = null;
            let backdropEl = null;
            let triggerEl = null;

            function syncDrawerActiveStates() {
                if (!drawerEl) return;
                const d = document.documentElement.dataset;
                const isDark = document.documentElement.classList.contains("dark");
                const activeColor = (d.awrelPrimaryColor || "#f59e0b").toLowerCase();

                drawerEl.querySelectorAll("[data-awrel-scope]").forEach((b) => {
                    b.classList.toggle("is-active", b.dataset.awrelScope === studioScope);
                });
                drawerEl.querySelectorAll("[data-awrel-mode]").forEach((b) => {
                    b.classList.toggle("is-active", (b.dataset.awrelMode === "dark") === isDark);
                });
                drawerEl.querySelectorAll("[data-awrel-color]").forEach((b) => {
                    b.classList.toggle("is-active", b.dataset.awrelColor.toLowerCase() === activeColor);
                });
                drawerEl.querySelectorAll("[data-awrel-preset]").forEach((b) => {
                    const p = QUICK_PRESETS.find((x) => x.key === b.dataset.awrelPreset);
                    const match = p && p.color.toLowerCase() === activeColor && p.topbar === d.awrelTopbarStyle;
                    b.classList.toggle("is-active", Boolean(match));
                });
                drawerEl.querySelectorAll("[data-awrel-topbar]").forEach((b) => {
                    b.classList.toggle("is-active", b.dataset.awrelTopbar === d.awrelTopbarStyle);
                });
                drawerEl.querySelectorAll("[data-awrel-card]").forEach((b) => {
                    b.classList.toggle("is-active", b.dataset.awrelCard === d.awrelCardStyle);
                });
                drawerEl.querySelectorAll("[data-awrel-density]").forEach((b) => {
                    b.classList.toggle("is-active", b.dataset.awrelDensity === d.awrelDensity);
                });
                drawerEl.querySelectorAll("[data-awrel-sidebar]").forEach((b) => {
                    b.classList.toggle("is-active", b.dataset.awrelSidebar === d.awrelSidebarActive);
                });
                drawerEl.querySelectorAll("[data-awrel-radius]").forEach((b) => {
                    b.classList.toggle("is-active", b.dataset.awrelRadius === d.awrelRadius);
                });

                const picker = drawerEl.querySelector(".awrel-custom-color-input");
                if (picker && /^#[0-9a-f]{6}$/i.test(activeColor)) {
                    picker.value = activeColor;
                }
            }

            function ensureFloatingCustomizer() {
                if (triggerEl && triggerEl.isConnected) {
                    syncDrawerActiveStates();
                    return;
                }

                triggerEl = document.createElement("button");
                triggerEl.type = "button";
                triggerEl.className = "awrel-customizer-fab";
                triggerEl.title = "Awrel Theme Studio";
                triggerEl.setAttribute("aria-label", "Open Awrel Theme Studio");
                triggerEl.innerHTML =
                    '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="18" height="18"><path fill-rule="evenodd" d="M3.5 2A1.5 1.5 0 002 3.5V15a3 3 0 106 0V3.5A1.5 1.5 0 006.5 2h-3zm11.753 6.99L9.5 14.743V6.257l1.51-1.51a1.5 1.5 0 012.122 0l2.121 2.121a1.5 1.5 0 010 2.122zM8.364 18H16.5a1.5 1.5 0 001.5-1.5v-3a1.5 1.5 0 00-1.5-1.5h-2.136l-6 6zM5 16a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" /></svg>';

                backdropEl = document.createElement("div");
                backdropEl.className = "awrel-drawer-backdrop";

                drawerEl = document.createElement("aside");
                drawerEl.className = "awrel-drawer";
                drawerEl.setAttribute("aria-label", "Awrel Theme Studio");
                drawerEl.innerHTML = `
                    <div class="awrel-drawer-header">
                        <div>
                            <div class="awrel-drawer-title-row">
                                <h3>Awrel Theme Studio</h3>
                                <span class="awrel-drawer-status" aria-live="polite"></span>
                            </div>
                            <p>Changes save automatically</p>
                        </div>
                        <button type="button" class="awrel-drawer-close" aria-label="Close">&times;</button>
                    </div>
                    <div class="awrel-drawer-body">
                        ${document.documentElement.dataset.awrelPerUserPrefs !== undefined ? `
                        <div class="awrel-drawer-group">
                            <label>Save Scope</label>
                            <div class="awrel-seg-row">
                                <button type="button" data-awrel-scope="workspace">Workspace</button>
                                <button type="button" data-awrel-scope="personal">My Preferences</button>
                            </div>
                        </div>
                        ` : ""}
                        <div class="awrel-drawer-group">
                            <label>Color Mode</label>
                            <div class="awrel-seg-row">
                                <button type="button" data-awrel-mode="light">Light</button>
                                <button type="button" data-awrel-mode="dark">Dark</button>
                            </div>
                        </div>
                        <div class="awrel-drawer-group">
                            <label>One-Click Presets</label>
                            <div class="awrel-drawer-presets">
                                ${QUICK_PRESETS.map((p) => `<button type="button" class="awrel-mini-preset" data-awrel-preset="${p.key}"><span class="awrel-mini-swatch" style="background:${p.color}"></span><span class="awrel-mini-label">${p.label}</span><span class="awrel-mini-check" aria-hidden="true">✓</span></button>`).join("")}
                            </div>
                        </div>
                        <div class="awrel-drawer-group">
                            <label>Accent Color</label>
                            <div class="awrel-swatch-row">
                                ${QUICK_SWATCHES.map((c) => `<button type="button" class="awrel-swatch-dot" data-awrel-color="${c}" style="background:${c}" aria-label="${c}"></button>`).join("")}
                                <label class="awrel-custom-color-wrap" title="Pick custom hex color">
                                    <input type="color" class="awrel-custom-color-input" aria-label="Custom color" />
                                </label>
                            </div>
                        </div>
                        <div class="awrel-drawer-group">
                            <label>Topbar Style</label>
                            <div class="awrel-seg-row">
                                <button type="button" data-awrel-topbar="glass">Glass</button>
                                <button type="button" data-awrel-topbar="solid">Solid</button>
                                <button type="button" data-awrel-topbar="minimal">Minimal</button>
                            </div>
                        </div>
                        <div class="awrel-drawer-group">
                            <label>Card Surface</label>
                            <div class="awrel-seg-row">
                                <button type="button" data-awrel-card="elevated">Elevated</button>
                                <button type="button" data-awrel-card="bordered">Bordered</button>
                                <button type="button" data-awrel-card="glass">Glass</button>
                            </div>
                        </div>
                        <div class="awrel-drawer-group">
                            <label>UI Density</label>
                            <div class="awrel-seg-row">
                                <button type="button" data-awrel-density="compact">Compact</button>
                                <button type="button" data-awrel-density="comfortable">Default</button>
                                <button type="button" data-awrel-density="spacious">Spacious</button>
                            </div>
                        </div>
                        <div class="awrel-drawer-group">
                            <label>Sidebar Active Style</label>
                            <div class="awrel-seg-row">
                                <button type="button" data-awrel-sidebar="left-bar">Left Bar</button>
                                <button type="button" data-awrel-sidebar="soft-glow">Glow</button>
                                <button type="button" data-awrel-sidebar="pill">Pill</button>
                            </div>
                        </div>
                        <div class="awrel-drawer-group">
                            <label>Corner Radius</label>
                            <div class="awrel-seg-row">
                                <button type="button" data-awrel-radius="none">0</button>
                                <button type="button" data-awrel-radius="sm">SM</button>
                                <button type="button" data-awrel-radius="md">MD</button>
                                <button type="button" data-awrel-radius="lg">LG</button>
                                <button type="button" data-awrel-radius="xl">XL</button>
                                <button type="button" data-awrel-radius="2xl">2XL</button>
                            </div>
                        </div>
                    </div>
                    <div class="awrel-drawer-footer">
                        <button type="button" class="awrel-drawer-reset" data-awrel-reset-defaults>Reset Defaults</button>
                        <button type="button" class="awrel-drawer-zen" data-awrel-toggle-zen>Zen Mode</button>
                    </div>
                `;

                const setOpen = (open) => {
                    if (open) syncDrawerActiveStates();
                    drawerEl.classList.toggle("is-open", open);
                    backdropEl.classList.toggle("is-open", open);
                };

                triggerEl.addEventListener("click", () => setOpen(true));
                backdropEl.addEventListener("click", () => setOpen(false));
                drawerEl.querySelector(".awrel-drawer-close").addEventListener("click", () => setOpen(false));

                const customPicker = drawerEl.querySelector(".awrel-custom-color-input");
                customPicker.addEventListener("input", (e) => {
                    applyAndSaveTheme({ color: e.target.value });
                });

                drawerEl.addEventListener("click", async (e) => {
                    const btn = e.target.closest("button");
                    if (!btn) return;
                    if (btn.dataset.awrelScope) {
                        studioScope = btn.dataset.awrelScope === "personal" ? "personal" : "workspace";
                        syncDrawerActiveStates();
                        return;
                    }
                    if (btn.dataset.awrelMode) {
                        const wantDark = btn.dataset.awrelMode === "dark";
                        if (document.documentElement.classList.contains("dark") !== wantDark) {
                            toggleDarkMode();
                        }
                        syncDrawerActiveStates();
                    } else if (btn.dataset.awrelPreset) {
                        const p = QUICK_PRESETS.find((x) => x.key === btn.dataset.awrelPreset);
                        if (p) applyAndSaveTheme(p);
                    } else if (btn.dataset.awrelColor) {
                        applyAndSaveTheme({ color: btn.dataset.awrelColor });
                    } else if (btn.dataset.awrelTopbar) {
                        applyAndSaveTheme({ topbar: btn.dataset.awrelTopbar });
                    } else if (btn.dataset.awrelCard) {
                        applyAndSaveTheme({ card: btn.dataset.awrelCard });
                    } else if (btn.dataset.awrelDensity) {
                        applyAndSaveTheme({ density: btn.dataset.awrelDensity });
                    } else if (btn.dataset.awrelSidebar) {
                        applyAndSaveTheme({ sidebar: btn.dataset.awrelSidebar });
                    } else if (btn.dataset.awrelRadius) {
                        applyAndSaveTheme({ radius: btn.dataset.awrelRadius });
                    } else if (btn.hasAttribute("data-awrel-reset-defaults")) {
                        const isPersonal = studioScope === "personal" && document.documentElement.dataset.awrelPerUserPrefs !== undefined;
                        const resetUrl = isPersonal
                            ? document.documentElement.dataset.awrelUserPrefsUrl
                            : document.documentElement.dataset.awrelResetUrl;
                        if (resetUrl) {
                            setStudioStatus("Resetting...", "is-saving");
                            try {
                                await fetch(resetUrl, {
                                    method: isPersonal ? "DELETE" : "POST",
                                    headers: {
                                        "Accept": "application/json",
                                        "X-CSRF-TOKEN": getCsrfToken(),
                                    },
                                    credentials: "same-origin",
                                });
                            } catch {}
                        }
                        window.location.reload();
                    }
                });

                window.addEventListener("awrel-open-customizer", () => setOpen(true));
                window.addEventListener("awrel-sync-drawer", syncDrawerActiveStates);
                window.addEventListener("theme-changed", syncDrawerActiveStates);

                document.body.appendChild(backdropEl);
                document.body.appendChild(drawerEl);
                document.body.appendChild(triggerEl);
                syncDrawerActiveStates();
            }

            ensureFloatingCustomizer();
            document.addEventListener("livewire:navigated", ensureFloatingCustomizer);
        }

        // ── RAYCAST-STYLE QUICK COMMAND PALETTE (Ctrl/⌘ + J) ──
        if (document.documentElement.dataset.awrelCommandPalette !== undefined) {
            let cmdDialog = null;
            let activeIdx = 0;
            let filteredItems = [];

            function collectCommandItems() {
                const items = [];
                const seen = new Set();

                // 1. Pinned Favorites
                if (document.documentElement.dataset.awrelPinnedFavorites !== undefined) {
                    readStorageList("awrel_pinned_pages").forEach((p) => {
                        items.push({
                            group: "★ Pinned Favorites",
                            label: p.title,
                            hint: "Favorite",
                            run: () => navigateSpa(p.url || p.path),
                        });
                    });

                    // 2. Recent Pages
                    readStorageList("awrel_recent_pages")
                        .filter((p) => p.path !== window.location.pathname)
                        .slice(0, 4)
                        .forEach((p) => {
                            items.push({
                                group: "Recent Pages",
                                label: p.title,
                                hint: "Recent",
                                run: () => navigateSpa(p.url || p.path),
                            });
                        });
                }

                document.querySelectorAll("a.fi-sidebar-item-btn, a.fi-topbar-item-btn").forEach((link) => {
                    const label = (link.textContent || "").trim().replace(/\s+/g, " ");
                    const href = link.getAttribute("href");
                    if (!label || !href || seen.has(href)) return;
                    seen.add(href);
                    items.push({
                        group: "Navigation",
                        label,
                        hint: "Go to page",
                        run: () => link.click(),
                    });
                });

                items.push(
                    { group: "Actions", label: "Pin / Unpin Current Page", hint: "★ Favorite", run: togglePinCurrentPage },
                    { group: "Actions", label: "Toggle Dark / Light Mode", hint: "Alt+Shift+D", run: toggleDarkMode },
                    { group: "Actions", label: "Toggle Zen Focus Mode", hint: "Alt+Shift+Z", run: toggleZenMode },
                    { group: "Actions", label: "Open Live Theme Studio", hint: "Customize", run: () => window.dispatchEvent(new CustomEvent("awrel-open-customizer")) },
                    { group: "Actions", label: "Keyboard Shortcuts Guide", hint: "?", run: () => ensureShortcutsDialog().showModal() },
                );

                QUICK_PRESETS.forEach((p) => {
                    items.push({
                        group: "Theme Presets",
                        label: `Apply Preset: ${p.label}`,
                        hint: p.topbar,
                        swatch: p.color,
                        run: () => applyAndSaveTheme(p),
                    });
                });

                return items;
            }

            function ensureCmdDialog() {
                if (cmdDialog && cmdDialog.isConnected) return cmdDialog;

                cmdDialog = document.createElement("dialog");
                cmdDialog.className = "awrel-cmd-dialog";
                cmdDialog.setAttribute("aria-label", "Quick Command Palette");
                cmdDialog.innerHTML = `
                    <div class="awrel-cmd-search">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="17" height="17"><path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" /></svg>
                        <input type="text" class="awrel-cmd-input" placeholder="Type a command, page, or preset..." autocomplete="off" />
                        <kbd>Esc</kbd>
                    </div>
                    <div class="awrel-cmd-list"></div>
                    <div class="awrel-cmd-footer">
                        <span><kbd>↑</kbd><kbd>↓</kbd> Navigate</span>
                        <span><kbd>↵</kbd> Select</span>
                    </div>
                `;

                const input = cmdDialog.querySelector(".awrel-cmd-input");
                const list = cmdDialog.querySelector(".awrel-cmd-list");

                function renderList(query) {
                    const q = (query || "").trim().toLowerCase();
                    const all = collectCommandItems();
                    filteredItems = q
                        ? all.filter((it) => (it.label + " " + it.group + " " + it.hint).toLowerCase().includes(q))
                        : all;
                    activeIdx = 0;

                    if (filteredItems.length === 0) {
                        list.innerHTML = '<div class="awrel-cmd-empty">No matching commands found.</div>';
                        return;
                    }

                    let lastGroup = "";
                    list.innerHTML = filteredItems
                        .map((item, idx) => {
                            const groupHeader = item.group !== lastGroup
                                ? `<div class="awrel-cmd-group">${item.group}</div>`
                                : "";
                            lastGroup = item.group;
                            const dot = item.swatch
                                ? `<span class="awrel-cmd-swatch" style="background:${item.swatch}"></span>`
                                : "";
                            return `${groupHeader}<button type="button" class="awrel-cmd-item ${idx === activeIdx ? "is-active" : ""}" data-cmd-idx="${idx}"><span class="awrel-cmd-item-left">${dot}<span>${item.label}</span></span><span class="awrel-cmd-hint">${item.hint}</span></button>`;
                        })
                        .join("");
                }

                function updateHighlight() {
                    list.querySelectorAll(".awrel-cmd-item").forEach((el, idx) => {
                        el.classList.toggle("is-active", idx === activeIdx);
                        if (idx === activeIdx) el.scrollIntoView({ block: "nearest" });
                    });
                }

                function executeItem(idx) {
                    const item = filteredItems[idx];
                    if (!item) return;
                    cmdDialog.close();
                    item.run();
                }

                input.addEventListener("input", () => renderList(input.value));
                input.addEventListener("keydown", (e) => {
                    if (e.key === "ArrowDown") {
                        e.preventDefault();
                        activeIdx = (activeIdx + 1) % Math.max(1, filteredItems.length);
                        updateHighlight();
                    } else if (e.key === "ArrowUp") {
                        e.preventDefault();
                        activeIdx = (activeIdx - 1 + Math.max(1, filteredItems.length)) % Math.max(1, filteredItems.length);
                        updateHighlight();
                    } else if (e.key === "Enter") {
                        e.preventDefault();
                        executeItem(activeIdx);
                    }
                });

                list.addEventListener("click", (e) => {
                    const btn = e.target.closest("[data-cmd-idx]");
                    if (btn) executeItem(Number(btn.dataset.cmdIdx));
                });

                cmdDialog.addEventListener("click", (e) => {
                    if (e.target === cmdDialog) cmdDialog.close();
                });

                cmdDialog._openFresh = () => {
                    input.value = "";
                    renderList("");
                    cmdDialog.showModal();
                    requestAnimationFrame(() => input.focus());
                };

                document.body.appendChild(cmdDialog);
                return cmdDialog;
            }

            window.addEventListener("awrel-toggle-cmd", () => {
                const d = ensureCmdDialog();
                if (d.open) {
                    d.close();
                } else {
                    d._openFresh();
                }
            });
        }

        // ── ANNOUNCEMENT BANNER DISMISS PERSISTENCE ──
        function syncAnnouncementBanner() {
            document.querySelectorAll(".awrel-announcement[data-awrel-announcement-id]").forEach((el) => {
                const id = el.dataset.awrelAnnouncementId;
                try {
                    if (sessionStorage.getItem("awrel_dismissed_announcement_" + id) === "1") {
                        el.classList.add("is-dismissed");
                    }
                } catch {
                    // Ignore storage restrictions.
                }
            });
        }

        syncAnnouncementBanner();
        document.addEventListener("livewire:navigated", syncAnnouncementBanner);

        document.addEventListener("click", (e) => {
            const closeBtn = e.target.closest?.("[data-awrel-dismiss-announcement]");
            if (!closeBtn) return;
            const banner = closeBtn.closest(".awrel-announcement");
            if (!banner) return;
            banner.classList.add("is-dismissed");
            const id = banner.dataset.awrelAnnouncementId;
            if (id) {
                try {
                    sessionStorage.setItem("awrel_dismissed_announcement_" + id, "1");
                } catch {
                    // Ignore storage restrictions.
                }
            }
        });

        // ── CLICK-TO-COPY FLOATING PILL ──
        if (document.documentElement.dataset.awrelClickToCopy !== undefined) {
            let copyPill = null;
            let copyTimer = null;

            function showCopyPill(x, y) {
                if (!copyPill || !copyPill.isConnected) {
                    copyPill = document.createElement("div");
                    copyPill.className = "awrel-copy-pill";
                    copyPill.textContent = "Copied!";
                    document.body.appendChild(copyPill);
                }
                copyPill.style.left = `${x}px`;
                copyPill.style.top = `${y}px`;
                copyPill.classList.add("is-visible");
                if (copyTimer) clearTimeout(copyTimer);
                copyTimer = setTimeout(() => copyPill.classList.remove("is-visible"), 1100);
            }

            // Capture phase required because Filament v5 copyable columns use x-on:click.prevent.stop
            document.addEventListener("click", (e) => {
                const target = e.target.closest?.(".fi-copyable, [data-awrel-copy]");
                if (!target) return;
                const explicit = target.getAttribute("data-awrel-copy");
                if (explicit && navigator.clipboard?.writeText) {
                    navigator.clipboard.writeText(explicit).catch(() => {});
                }
                showCopyPill(e.clientX, e.clientY);
            }, true);
        }
    });
})();
