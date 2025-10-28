/**
 * app-animations.js
 * Moteur d'animation global pour tout le site Joshua Cooker.
 * S'adapte intelligemment aux éléments présents sur la page.
 */
document.addEventListener("DOMContentLoaded", function () {
    if (typeof gsap === "undefined") {
        console.warn(
            "GSAP n'est pas chargé. Toutes les animations sont désactivées."
        );
        return;
    }
    gsap.registerPlugin(ScrollTrigger);

    const prefersReducedMotion =
        window.matchMedia &&
        window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    // --- 1. Animations Communes (Titres, Lignes) ---
    // S'appliquent sur toutes les pages qui utilisent ces classes

    gsap.utils.toArray(".reveal").forEach((el) => {
        gsap.from(el, {
            opacity: 0,
            y: prefersReducedMotion ? 0 : 30,
            filter: prefersReducedMotion ? "none" : "blur(4px)",
            duration: prefersReducedMotion ? 0.3 : 0.8,
            ease: "power3.out",
            scrollTrigger: {
                trigger: el,
                start: "top 85%",
                toggleActions: "play none none none",
            },
            clearProps: "filter",
        });
    });

    const lineSelectors = [".underline-animate", ".reveal-line"];
    gsap.utils.toArray(lineSelectors.join(",")).forEach((line) => {
        gsap.from(line, {
            scaleX: 0,
            transformOrigin: "left center",
            duration: prefersReducedMotion ? 0.4 : 1.0,
            ease: "expo.out",
            scrollTrigger: {
                trigger: line,
                start: "top 90%",
                toggleActions: "play none none none",
            },
        });
    });

    // Révélation de sections (conteneurs) avec légère montée et fade
    gsap.utils.toArray(".reveal-section").forEach((section) => {
        gsap.from(section, {
            opacity: 0,
            y: prefersReducedMotion ? 0 : 40,
            duration: prefersReducedMotion ? 0.4 : 0.9,
            ease: "power3.out",
            scrollTrigger: {
                trigger: section,
                start: "top 85%",
                toggleActions: "play none none none",
            },
        });
    });

    // --- 2. Animations SPÉCIFIQUES à la Page d'Accueil ---
    // Ne s'exécutent que si des cartes de recettes sont trouvées

    const recipeCards = document.querySelectorAll(".tilt-card");
    if (recipeCards.length > 0) {
        // Animation d'entrée en cascade
        gsap.from(recipeCards, {
            opacity: 0,
            y: prefersReducedMotion ? 0 : 50,
            scale: prefersReducedMotion ? 1 : 0.98,
            filter: prefersReducedMotion ? "none" : "blur(6px)",
            duration: prefersReducedMotion ? 0.4 : 0.7,
            stagger: 0.08,
            ease: "power3.out",
            scrollTrigger: {
                trigger: recipeCards[0].parentNode,
                start: "top 85%",
                toggleActions: "play none none none",
            },
            clearProps: "filter",
        });

        // Effet Tilt 3D au survol
        if (!prefersReducedMotion) {
            recipeCards.forEach((card) => {
                const maxRotation = 8;
                card.addEventListener("mousemove", (e) => {
                    const rect = card.getBoundingClientRect();
                    const { left, top, width, height } = rect;
                    const mouseX = e.clientX - left;
                    const mouseY = e.clientY - top;
                    const rotateY = (mouseX / width - 0.5) * 2 * -maxRotation;
                    const rotateX = (mouseY / height - 0.5) * 2 * maxRotation;
                    gsap.to(card, {
                        rotationY: rotateY,
                        rotationX: rotateX,
                        transformPerspective: 1000,
                        ease: "power1.out",
                        duration: 0.4,
                    });
                });
                card.addEventListener("mouseleave", () => {
                    gsap.to(card, {
                        rotationY: 0,
                        rotationX: 0,
                        duration: 0.8,
                        ease: "elastic.out(1, 0.5)",
                    });
                });
            });
        }
    }

    // Parallax doux pour le hero de la home si présent
    const heroEl = document.querySelector("header.hero-bg");
    if (heroEl) {
        gsap.to(heroEl, {
            backgroundPositionY: prefersReducedMotion ? "50%" : "40%",
            ease: "none",
            scrollTrigger: {
                trigger: heroEl,
                start: "top top",
                end: "bottom top",
                scrub: prefersReducedMotion ? false : true,
            },
        });
    }

    // Animations quand la grille de recettes se met à jour via Livewire
    window.addEventListener("recipes-updated", () => {
        const cards = document.querySelectorAll(".recipe-card");
        if (cards.length) {
            gsap.from(cards, {
                opacity: 0,
                y: prefersReducedMotion ? 0 : 20,
                duration: prefersReducedMotion ? 0.2 : 0.5,
                stagger: 0.05,
                ease: "power2.out",
            });
        }
    });

    // --- 3. Animations SPÉCIFIQUES à la Page des Événements ---
    // Ne s'exécutent que si des cartes d'événements (affiches) sont trouvées

    const eventCards = document.querySelectorAll(".event-card");
    if (eventCards.length > 0) {
        // Animation d'entrée en cascade (déjà gérée par le reveal de section, mais on peut la garder pour plus de contrôle)
        // L'effet de survol "lift & magnetic"
        eventCards.forEach((card) => {
            const img = card.querySelector(".poster-image");
            const liftAmount = 8;
            const rotateAmount = 5;

            card.addEventListener("pointerenter", () => {
                card.classList.add("lifted");
                gsap.to(card, {
                    y: -liftAmount,
                    duration: 0.4,
                    ease: "power2.out",
                });
                if (img)
                    gsap.to(img, {
                        scale: 1.05,
                        duration: 0.6,
                        ease: "power3.out",
                    });
            });
            card.addEventListener("pointermove", (e) => {
                const rect = card.getBoundingClientRect();
                const percentX = (e.clientX - rect.left) / rect.width;
                const percentY = (e.clientY - rect.top) / rect.height;
                const rotateY = (percentX - 0.5) * 2 * -rotateAmount;
                const rotateX = (percentY - 0.5) * 2 * rotateAmount;
                gsap.to(card, {
                    rotationY: rotateY,
                    rotationX: rotateX,
                    y: -liftAmount,
                    transformPerspective: 1000,
                    ease: "power1.out",
                    duration: 0.3,
                });
            });
            card.addEventListener("pointerleave", () => {
                card.classList.remove("lifted");
                gsap.to(card, {
                    rotationY: 0,
                    rotationX: 0,
                    y: 0,
                    duration: 0.8,
                    ease: "elastic.out(1, 0.6)",
                });
                if (img)
                    gsap.to(img, {
                        scale: 1,
                        duration: 0.6,
                        ease: "power3.out",
                    });
            });
        });
    }
    // ... juste avant la dernière ligne du fichier ...

    // --- 4. Logique Spécifique : Compteur de Jours pour l'Événement ---
    // Ne s'exécute que si l'élément #event-countdown est trouvé sur la page

    // ... dans app-animations.js ...

    // --- 4. Logique Spécifique : Compteur de Jours pour l'Événement ---
    const countdownContainer = document.getElementById("event-countdown");
    if (countdownContainer) {
        const eventDateStr = countdownContainer.dataset.eventDate;
        const countDaysEl = document.getElementById("count-days");
        // On cible le petit texte sous le chiffre
        const countLabelEl = countdownContainer.querySelector(".text-xs");

        if (eventDateStr && countDaysEl && countLabelEl) {
            const eventDate = new Date(eventDateStr + "T00:00:00");
            const now = new Date();
            now.setHours(0, 0, 0, 0);

            const diffTime = eventDate - now;
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            // Mise à jour du chiffre et du libellé
            if (diffDays >= 0) {
                countDaysEl.textContent = diffDays;
                if (diffDays <= 1) {
                    countLabelEl.textContent = "jour"; // Met "jour" au singulier si c'est 0 ou 1
                } else {
                    countLabelEl.textContent = "jours";
                }
            } else {
                countDaysEl.textContent = "✓"; // Une coche pour indiquer que c'est terminé
                countLabelEl.textContent = "Passé";
            }
        }
    }

    // ... la fin de ton fichier ...

    // --- 5. Animations spécifiques à la page Contact ---
    const contactHero = document.querySelector(".contact-hero");
    if (contactHero) {
        const title = contactHero.querySelector(".contact-hero-title");
        const subtitle = contactHero.querySelector(".contact-hero-subtitle");
        if (title) {
            gsap.from(title, {
                opacity: 0,
                y: prefersReducedMotion ? 0 : 20,
                scale: prefersReducedMotion ? 1 : 0.98,
                duration: prefersReducedMotion ? 0.3 : 0.8,
                ease: "power3.out",
            });
        }
        if (subtitle) {
            gsap.from(subtitle, {
                opacity: 0,
                y: prefersReducedMotion ? 0 : 16,
                delay: prefersReducedMotion ? 0 : 0.1,
                duration: prefersReducedMotion ? 0.3 : 0.7,
                ease: "power3.out",
            });
        }
    }

    const contactForm = document.querySelector(".contact-form");
    if (contactForm) {
        const fields = contactForm.querySelectorAll(".contact-field");
        if (fields.length) {
            gsap.from(fields, {
                opacity: 0,
                y: prefersReducedMotion ? 0 : 24,
                duration: prefersReducedMotion ? 0.2 : 0.6,
                stagger: 0.06,
                ease: "power2.out",
                scrollTrigger: {
                    trigger: contactForm,
                    start: "top 85%",
                    toggleActions: "play none none none",
                },
            });
        }
    }

    const successEl = document.querySelector(".contact-success");
    if (successEl) {
        gsap.from(successEl, {
            scale: prefersReducedMotion ? 1 : 0.9,
            opacity: 0,
            duration: prefersReducedMotion ? 0.2 : 0.6,
            ease: prefersReducedMotion ? "power1.out" : "back.out(1.6)",
        });
    }

    // --- 7. Page Détail Recette ---
    const recipeDetail = document.querySelector(".recipe-right");
    const recipeHero = document.querySelector(".recipe-hero-image");
    if (recipeDetail) {
        // Entrée séquentielle des blocs
        const blocks = recipeDetail.querySelectorAll(
            ".recipe-title, .recipe-desc, .recipe-section"
        );
        if (blocks.length) {
            gsap.from(blocks, {
                opacity: 0,
                y: prefersReducedMotion ? 0 : 20,
                duration: prefersReducedMotion ? 0.25 : 0.6,
                stagger: 0.15,
                ease: "power2.out",
                scrollTrigger: {
                    trigger: recipeDetail,
                    start: "top 80%",
                    toggleActions: "play none none none",
                },
            });
        }
        // Stagger des ingrédients
        const ingredients = recipeDetail.querySelectorAll(".ingredient-item");
        if (ingredients.length) {
            gsap.from(ingredients, {
                opacity: 0,
                y: prefersReducedMotion ? 0 : 10,
                duration: prefersReducedMotion ? 0.2 : 0.45,
                stagger: 0.08,
                ease: "power2.out",
                scrollTrigger: {
                    trigger: ingredients[0].parentElement,
                    start: "top 85%",
                    toggleActions: "play none none none",
                },
            });
        }
    }
    if (recipeHero) {
        // Zoom lent + parallaxe légère sur scroll
        gsap.fromTo(
            recipeHero,
            { scale: prefersReducedMotion ? 1 : 1.05, y: 0 },
            {
                scale: prefersReducedMotion ? 1 : 1.12,
                y: prefersReducedMotion ? 0 : -30,
                ease: "none",
                scrollTrigger: {
                    trigger: recipeHero,
                    start: "top top",
                    end: "bottom top",
                    scrub: prefersReducedMotion ? false : true,
                },
            }
        );
    }

    // --- 6. Audio global avec reprise entre pages ---
    const audioEl = document.getElementById("site-audio");
    const enableBtn = document.getElementById("enable-audio-btn");
    const controls = document.getElementById("audio-controls");
    const btnPlay = document.getElementById("audio-toggle-play");
    const btnMute = document.getElementById("audio-toggle-mute");
    const KEY_ENABLED = "siteAudioEnabled";
    const KEY_START_TS = "siteAudioStartTs"; // epoch ms du premier démarrage
    const KEY_LAST_POS = "siteAudioLastPos"; // dernière position connue en secondes
    const KEY_MUTED = "siteAudioMuted"; // état muet persistant
    const RESUME_WINDOW_MS = 600 * 1000; // 10 minutes
    const DEFAULT_FADE_MS = 600; // fade d'entrée
    const wantsAudio = localStorage.getItem(KEY_ENABLED) === "true";

    function showEnableButton() {
        if (enableBtn) enableBtn.classList.remove("hidden");
    }
    function hideEnableButton() {
        if (enableBtn) enableBtn.classList.add("hidden");
    }
    function showControls() {
        if (controls) {
            controls.classList.remove("hidden");
            controls.classList.add("flex");
        }
    }
    function hideControls() {
        if (controls) {
            controls.classList.add("hidden");
            controls.classList.remove("flex");
        }
    }
    function updateControlsUI() {
        if (!audioEl) return;
        if (btnPlay) btnPlay.textContent = audioEl.paused ? "Lire" : "Pause";
        if (btnMute) btnMute.textContent = audioEl.muted ? "Son" : "Muet";
    }
    function fadeVolume(el, target, ms) {
        try {
            const startVol = el.volume;
            const startAt = performance.now();
            const step = (now) => {
                const t = Math.min(1, (now - startAt) / ms);
                el.volume = startVol + (target - startVol) * t;
                if (t < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        } catch (_) {}
    }

    function tryPlay() {
        if (!audioEl) return;
        // Prépare un fade-in doux
        try {
            audioEl.volume = 0;
        } catch (_) {}
        audioEl
            .play()
            .then(() => {
                localStorage.setItem(KEY_ENABLED, "true");
                if (!localStorage.getItem(KEY_START_TS)) {
                    localStorage.setItem(KEY_START_TS, String(Date.now()));
                }
                hideEnableButton();
                window.removeEventListener("click", gesturePlay, {
                    capture: true,
                });
                window.removeEventListener("keydown", gesturePlay, {
                    capture: true,
                });
                window.removeEventListener("touchstart", gesturePlay, {
                    capture: true,
                });
                // Lance le fade-in jusqu'au volume normal si non muet
                if (!audioEl.muted) fadeVolume(audioEl, 1, DEFAULT_FADE_MS);
                hideEnableButton();
                showControls();
                updateControlsUI();
            })
            .catch(() => {
                showEnableButton();
            });
    }
    function gesturePlay() {
        tryPlay();
    }

    if (audioEl) {
        // Tente de reprendre la position si dans la fenêtre de 1 minute
        const startTsStr = localStorage.getItem(KEY_START_TS);
        const lastPosStr = localStorage.getItem(KEY_LAST_POS);
        const now = Date.now();
        let plannedPos = null;
        if (startTsStr) {
            const startTs = parseInt(startTsStr, 10);
            const elapsedMs = now - startTs;
            if (elapsedMs >= 0 && elapsedMs <= RESUME_WINDOW_MS) {
                plannedPos = Math.floor(elapsedMs / 1000);
            }
        }
        if (plannedPos === null && lastPosStr) {
            plannedPos = parseFloat(lastPosStr);
        }

        if (plannedPos !== null) {
            const setPos = () => {
                try {
                    if (
                        Number.isFinite(audioEl.duration) &&
                        audioEl.duration > 0
                    ) {
                        const duration = audioEl.duration;
                        const seekTo =
                            ((plannedPos % duration) + duration) % duration;
                        audioEl.currentTime = seekTo;
                    } else {
                        // Si la durée n'est pas encore connue, on réessaie au prochain tick
                        setTimeout(setPos, 50);
                    }
                } catch (_) {}
            };
            if (audioEl.readyState >= 1) {
                setPos();
            } else {
                audioEl.addEventListener("loadedmetadata", setPos, {
                    once: true,
                });
            }
        }

        // Applique l'état muet persistant si présent
        const mutedPersisted = localStorage.getItem(KEY_MUTED) === "true";
        if (mutedPersisted) {
            try {
                audioEl.muted = true;
            } catch (_) {}
        }

        // Sauvegarde périodique de la position
        audioEl.addEventListener("timeupdate", () => {
            try {
                localStorage.setItem(
                    KEY_LAST_POS,
                    String(audioEl.currentTime || 0)
                );
            } catch (_) {}
            updateControlsUI();
        });
        window.addEventListener("beforeunload", () => {
            try {
                localStorage.setItem(
                    KEY_LAST_POS,
                    String(audioEl.currentTime || 0)
                );
            } catch (_) {}
        });

        // MàJ UI sur changements de lecture
        audioEl.addEventListener("play", updateControlsUI);
        audioEl.addEventListener("pause", updateControlsUI);

        if (wantsAudio) {
            // Tente un autoplay; si bloqué, on affichera le bouton
            tryPlay();
            showControls();
        } else {
            showEnableButton();
            hideControls();
        }

        // N'ajoute les gestures que si l'audio est en pause (autoplay bloqué)
        if (enableBtn) enableBtn.addEventListener("click", tryPlay);
        const addGestureIfPaused = () => {
            if (audioEl.paused) {
                window.addEventListener("click", gesturePlay, {
                    capture: true,
                });
                window.addEventListener("keydown", gesturePlay, {
                    capture: true,
                });
                window.addEventListener("touchstart", gesturePlay, {
                    capture: true,
                });
            }
        };
        addGestureIfPaused();

        // Contrôles UI
        if (btnPlay) {
            btnPlay.addEventListener("click", () => {
                if (!audioEl) return;
                if (audioEl.paused) {
                    // Reprend avec fade si non muet
                    try {
                        if (!audioEl.muted) audioEl.volume = 0;
                    } catch (_) {}
                    audioEl
                        .play()
                        .then(() => {
                            if (!audioEl.muted)
                                fadeVolume(audioEl, 1, DEFAULT_FADE_MS);
                            updateControlsUI();
                        })
                        .catch(() => {
                            showEnableButton();
                        });
                } else {
                    audioEl.pause();
                    updateControlsUI();
                }
            });
        }
        if (btnMute) {
            btnMute.addEventListener("click", () => {
                if (!audioEl) return;
                audioEl.muted = !audioEl.muted;
                try {
                    localStorage.setItem(KEY_MUTED, String(audioEl.muted));
                } catch (_) {}
                if (!audioEl.muted && !audioEl.paused) {
                    // repasse à volume normal en douceur
                    try {
                        audioEl.volume = 0;
                    } catch (_) {}
                    fadeVolume(audioEl, 1, DEFAULT_FADE_MS);
                }
                updateControlsUI();
            });
        }
        updateControlsUI();
    }

    console.log("Moteur d'animation global (app-animations.js) chargé.");
});
