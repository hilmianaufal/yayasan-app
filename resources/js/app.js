import './bootstrap';

import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

window.addEventListener('load', () => {

    // ========================================
    // HERO SLIDER
    // ========================================

    const heroSlides = document.querySelectorAll('.hero-slide');
    const heroDots = document.querySelectorAll('.hero-dot');
    const heroPrev = document.getElementById('heroPrev');
    const heroNext = document.getElementById('heroNext');

    let currentHeroSlide = 0;
    let heroTimer = null;

    function animateHeroContent(slide) {
        const badge = slide.querySelector('.hero-badge');
        const title = slide.querySelector('.hero-title');
        const text = slide.querySelector('.hero-text');
        const button = slide.querySelector('.hero-button');
        const card = slide.querySelector('.hero-card');

        gsap.fromTo(
            [badge, title, text, button, card].filter(Boolean),
            {
                opacity: 0,
                y: 40,
            },
            {
                opacity: 1,
                y: 0,
                duration: 0.9,
                stagger: 0.12,
                ease: 'power3.out',
            }
        );
    }

    function updateHeroDots(index) {
        heroDots.forEach((dot) => {
            dot.classList.remove('bg-lime-300');
            dot.classList.add('bg-white/50');
        });

        if (heroDots[index]) {
            heroDots[index].classList.remove('bg-white/50');
            heroDots[index].classList.add('bg-lime-300');
        }
    }

    function showHeroSlide(index) {
        if (!heroSlides.length || index === currentHeroSlide) return;

        const currentSlide = heroSlides[currentHeroSlide];
        const nextSlide = heroSlides[index];

        nextSlide.classList.remove('hidden');
        nextSlide.classList.add('block');

        gsap.fromTo(
            nextSlide,
            {
                opacity: 0,
                scale: 1.03,
            },
            {
                opacity: 1,
                scale: 1,
                duration: 0.9,
                ease: 'power3.out',
            }
        );

        gsap.to(currentSlide, {
            opacity: 0,
            scale: 0.98,
            duration: 0.6,
            ease: 'power3.out',
            onComplete: () => {
                currentSlide.classList.add('hidden');
                currentSlide.classList.remove('block');
                currentSlide.style.opacity = '';
                currentSlide.style.transform = '';
            },
        });

        updateHeroDots(index);
        animateHeroContent(nextSlide);

        currentHeroSlide = index;
    }

    function nextHeroSlide() {
        if (!heroSlides.length) return;
        const next = (currentHeroSlide + 1) % heroSlides.length;
        showHeroSlide(next);
    }

    function prevHeroSlide() {
        if (!heroSlides.length) return;
        const prev = (currentHeroSlide - 1 + heroSlides.length) % heroSlides.length;
        showHeroSlide(prev);
    }

    function startHeroAutoPlay() {
        if (heroSlides.length > 1) {
            heroTimer = setInterval(nextHeroSlide, 6000);
        }
    }

    function resetHeroAutoPlay() {
        if (heroTimer) clearInterval(heroTimer);
        startHeroAutoPlay();
    }

    heroDots.forEach((dot) => {
        dot.addEventListener('click', () => {
            showHeroSlide(Number(dot.dataset.slide));
            resetHeroAutoPlay();
        });
    });

    if (heroNext) {
        heroNext.addEventListener('click', () => {
            nextHeroSlide();
            resetHeroAutoPlay();
        });
    }

    if (heroPrev) {
        heroPrev.addEventListener('click', () => {
            prevHeroSlide();
            resetHeroAutoPlay();
        });
    }

    if (heroSlides.length) {
        updateHeroDots(0);
        animateHeroContent(heroSlides[0]);
        startHeroAutoPlay();
    }

    // ========================================
    // INSTITUTION SECTION
    // ========================================

    gsap.from('.section-badge', {
        scrollTrigger: {
            trigger: '.section-badge',
            start: 'top 85%',
        },
        opacity: 0,
        y: 30,
        duration: 0.8,
        ease: 'power3.out',
    });

    gsap.from('.section-title', {
        scrollTrigger: {
            trigger: '.section-title',
            start: 'top 85%',
        },
        opacity: 0,
        y: 60,
        duration: 1,
        ease: 'power3.out',
    });

    gsap.from('.section-text', {
        scrollTrigger: {
            trigger: '.section-text',
            start: 'top 85%',
        },
        opacity: 0,
        y: 40,
        duration: 1,
        ease: 'power3.out',
    });

    document.querySelectorAll('.institution-card').forEach((card, index) => {
        gsap.fromTo(
            card,
            {
                opacity: 0,
                y: 100,
                scale: 0.95,
            },
            {
                opacity: 1,
                y: 0,
                scale: 1,
                duration: 1,
                delay: index * 0.2,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: card,
                    start: 'top 85%',
                    once: true,
                },
            }
        );
    });

    // ========================================
    // STATS SECTION
    // ========================================

    gsap.from('.stats-badge', {
        scrollTrigger: {
            trigger: '.stats-badge',
            start: 'top 85%',
        },
        opacity: 0,
        y: 30,
        duration: 0.8,
        ease: 'power3.out',
    });

    gsap.from('.stats-title', {
        scrollTrigger: {
            trigger: '.stats-title',
            start: 'top 85%',
        },
        opacity: 0,
        y: 60,
        duration: 1,
        ease: 'power3.out',
    });

    gsap.from('.stats-text', {
        scrollTrigger: {
            trigger: '.stats-text',
            start: 'top 85%',
        },
        opacity: 0,
        y: 40,
        duration: 1,
        ease: 'power3.out',
    });

    gsap.from('.stats-card', {
        scrollTrigger: {
            trigger: '.stats-card',
            start: 'top 85%',
        },
        opacity: 0,
        y: 80,
        scale: 0.95,
        duration: 1,
        stagger: 0.15,
        ease: 'power3.out',
    });


    // ========================================
// HERO UTAMA
// ========================================

const heroTl = gsap.timeline();

heroTl
.from('.main-hero-badge', {
    opacity: 0,
    y: 25,
    scale: 0.9,
    duration: 0.8,
    ease: 'back.out(1.7)',
})
.from('.main-hero-title', {
    opacity: 0,
    y: 60,
    duration: 1,
    ease: 'power3.out',
}, '-=0.4')
.from('.main-hero-text', {
    opacity: 0,
    y: 30,
    duration: 0.8,
    ease: 'power3.out',
}, '-=0.6')
.from('.main-hero-button', {
    opacity: 0,
    y: 30,
    scale: 0.95,
    duration: 0.7,
    stagger: 0.12,
    ease: 'back.out(1.7)',
}, '-=0.5')

.from('.main-hero-card', {
    opacity: 1,
    y: 40,
    scale: 0.92,
    duration: 0.8,
    stagger: 0.1,
    ease: 'power3.out',
}, '-=0.4')

.from('.hero-visual', {
    opacity: 0,
    x: 70,
    scale: 0.96,
    duration: 1,
    ease: 'power3.out',
}, '-=1');

gsap.to('.hero-visual', {
    y: -10,
    duration: 3,
    repeat: -1,
    yoyo: true,
    ease: 'sine.inOut',
});

gsap.to('.main-hero-card', {
    y: -6,
    duration: 2.5,
    repeat: -1,
    yoyo: true,
    stagger: 0.12,
    ease: 'sine.inOut',
});

    document.querySelectorAll('.counter').forEach((counter) => {
        let target = Number(counter.dataset.target);

        gsap.fromTo(
            counter,
            { innerText: 0 },
            {
                innerText: target,
                duration: 2,
                snap: { innerText: 1 },
                ease: 'power2.out',
                scrollTrigger: {
                    trigger: counter,
                    start: 'top 90%',
                    once: true,
                },
                onUpdate: function () {
                    counter.innerText = Math.floor(counter.innerText);
                },
            }
        );
    });

    // ========================================
    // NEWS SECTION
    // ========================================

    gsap.from('.news-badge', {
        scrollTrigger: {
            trigger: '.news-badge',
            start: 'top 85%',
        },
        opacity: 0,
        y: 30,
        duration: 0.8,
        ease: 'power3.out',
    });

    gsap.from('.news-title', {
        scrollTrigger: {
            trigger: '.news-title',
            start: 'top 85%',
        },
        opacity: 0,
        y: 60,
        duration: 1,
        ease: 'power3.out',
    });

    gsap.from('.news-text', {
        scrollTrigger: {
            trigger: '.news-text',
            start: 'top 85%',
        },
        opacity: 0,
        y: 40,
        duration: 1,
        ease: 'power3.out',
    });

    gsap.from('.news-button', {
        scrollTrigger: {
            trigger: '.news-button',
            start: 'top 85%',
        },
        opacity: 0,
        y: 30,
        duration: 0.8,
        ease: 'back.out(1.7)',
    });

    gsap.utils.toArray('.news-card').forEach((card, index) => {
        gsap.fromTo(
            card,
            {
                opacity: 0,
                y: 90,
                scale: 0.95,
            },
            {
                opacity: 1,
                y: 0,
                scale: 1,
                duration: 1,
                delay: index * 0.15,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: card,
                    start: 'top 88%',
                    once: true,
                },
            }
        );
    });

    // ========================================
    // GALLERY SECTION
    // ========================================

    gsap.from('.gallery-badge', {
        scrollTrigger: {
            trigger: '.gallery-badge',
            start: 'top 85%',
        },
        opacity: 0,
        y: 30,
        duration: 0.8,
        ease: 'power3.out',
    });

    gsap.from('.gallery-title', {
        scrollTrigger: {
            trigger: '.gallery-title',
            start: 'top 85%',
        },
        opacity: 0,
        y: 60,
        duration: 1,
        ease: 'power3.out',
    });

    gsap.from('.gallery-text', {
        scrollTrigger: {
            trigger: '.gallery-text',
            start: 'top 85%',
        },
        opacity: 0,
        y: 40,
        duration: 1,
        ease: 'power3.out',
    });

    gsap.utils.toArray('.gallery-item').forEach((item, index) => {
        gsap.fromTo(
            item,
            {
                opacity: 0,
                y: 80,
                scale: 0.94,
            },
            {
                opacity: 1,
                y: 0,
                scale: 1,
                duration: 1,
                delay: index * 0.1,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: item,
                    start: 'top 90%',
                    once: true,
                },
            }
        );
    });

    // ========================================
    // CTA SECTION
    // ========================================

    gsap.from('.cta-box', {
        scrollTrigger: {
            trigger: '.cta-box',
            start: 'top 85%',
        },
        opacity: 0,
        y: 90,
        scale: 0.95,
        duration: 1,
        ease: 'power3.out',
    });

    gsap.from('.cta-badge', {
        scrollTrigger: {
            trigger: '.cta-badge',
            start: 'top 85%',
        },
        opacity: 0,
        y: 30,
        duration: 0.8,
        delay: 0.2,
        ease: 'power3.out',
    });

    gsap.from('.cta-title', {
        scrollTrigger: {
            trigger: '.cta-title',
            start: 'top 85%',
        },
        opacity: 0,
        y: 50,
        duration: 1,
        delay: 0.3,
        ease: 'power3.out',
    });

    gsap.from('.cta-text', {
        scrollTrigger: {
            trigger: '.cta-text',
            start: 'top 85%',
        },
        opacity: 0,
        y: 40,
        duration: 1,
        delay: 0.4,
        ease: 'power3.out',
    });

    gsap.from('.cta-button', {
        scrollTrigger: {
            trigger: '.cta-button',
            start: 'top 85%',
        },
        opacity: 0,
        y: 30,
        duration: 0.8,
        delay: 0.5,
        stagger: 0.15,
        ease: 'back.out(1.7)',
    });

    // ========================================
    // PAGE / DETAIL ANIMATION
    // ========================================

    gsap.from('.page-badge', {
        opacity: 0,
        y: 30,
        duration: 0.8,
        ease: 'power3.out',
    });

    gsap.from('.page-title', {
        opacity: 0,
        y: 60,
        duration: 1,
        delay: 0.2,
        ease: 'power3.out',
    });

    gsap.from('.page-text', {
        opacity: 0,
        y: 40,
        duration: 1,
        delay: 0.4,
        ease: 'power3.out',
    });

    gsap.from('.page-card', {
        opacity: 0,
        y: 70,
        scale: 0.95,
        duration: 1,
        delay: 0.6,
        ease: 'power3.out',
    });

    gsap.utils.toArray('.about-card').forEach((card, index) => {
        gsap.fromTo(
            card,
            {
                opacity: 0,
                y: 80,
                scale: 0.95,
            },
            {
                opacity: 1,
                y: 0,
                scale: 1,
                duration: 1,
                delay: index * 0.15,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: card,
                    start: 'top 88%',
                    once: true,
                },
            }
        );
    });

    gsap.from('.story-card', {
        scrollTrigger: {
            trigger: '.story-card',
            start: 'top 85%',
        },
        opacity: 0,
        x: -80,
        duration: 1,
        ease: 'power3.out',
    });

    gsap.from('.vision-badge', {
        scrollTrigger: {
            trigger: '.vision-badge',
            start: 'top 85%',
        },
        opacity: 0,
        y: 30,
        duration: 0.8,
        ease: 'power3.out',
    });

    gsap.from('.vision-title', {
        scrollTrigger: {
            trigger: '.vision-title',
            start: 'top 85%',
        },
        opacity: 0,
        y: 50,
        duration: 1,
        ease: 'power3.out',
    });

    gsap.utils.toArray('.vision-item').forEach((item, index) => {
        gsap.fromTo(
            item,
            {
                opacity: 0,
                x: 60,
            },
            {
                opacity: 1,
                x: 0,
                duration: 1,
                delay: index * 0.15,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: item,
                    start: 'top 90%',
                    once: true,
                },
            }
        );
    });

    // ========================================
    // ADMIN ANIMATION
    // ========================================

    gsap.from('.admin-sidebar', {
        opacity: 0,
        x: -80,
        duration: 1,
        ease: 'power3.out',
        clearProps: 'opacity,transform',
    });

    gsap.from('.admin-topbar', {
        opacity: 0,
        y: -40,
        duration: 1,
        delay: 0.2,
        ease: 'power3.out',
        clearProps: 'opacity,transform',
    });

    gsap.from('.admin-stat', {
        opacity: 0,
        y: 60,
        scale: 0.95,
        duration: 1,
        delay: 0.35,
        stagger: 0.12,
        ease: 'power3.out',
        clearProps: 'opacity,transform',
    });

    gsap.from('.admin-panel', {
        opacity: 0,
        y: 70,
        scale: 0.96,
        duration: 1,
        delay: 0.55,
        stagger: 0.15,
        ease: 'power3.out',
        clearProps: 'opacity,transform',
    });

    gsap.utils.toArray('.admin-row').forEach((row, index) => {
        gsap.fromTo(
            row,
            {
                opacity: 0,
                y: 20,
            },
            {
                opacity: 1,
                y: 0,
                duration: 0.6,
                delay: index * 0.05,
                ease: 'power3.out',
                clearProps: 'opacity,transform',
            }
        );
    });

    gsap.from('.admin-card', {
        opacity: 0,
        y: 50,
        duration: 1,
        stagger: 0.1,
        ease: 'power3.out',
        clearProps: 'opacity,transform',
    });

    // ========================================
    // MOBILE SIDEBAR
    // ========================================

    const mobileMenuButton = document.getElementById('mobileMenuButton');
    const adminSidebar = document.getElementById('adminSidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    if (mobileMenuButton && adminSidebar && sidebarOverlay) {
        mobileMenuButton.addEventListener('click', () => {
            sidebarOverlay.classList.remove('hidden');

            gsap.to(adminSidebar, {
                x: 0,
                duration: 0.5,
                ease: 'power3.out',
            });

            gsap.fromTo(
                sidebarOverlay,
                { opacity: 0 },
                {
                    opacity: 1,
                    duration: 0.3,
                }
            );
        });

        sidebarOverlay.addEventListener('click', () => {
            gsap.to(adminSidebar, {
                x: '-100%',
                duration: 0.4,
                ease: 'power3.inOut',
            });

            gsap.to(sidebarOverlay, {
                opacity: 0,
                duration: 0.3,
                onComplete: () => {
                    sidebarOverlay.classList.add('hidden');
                },
            });
        });
    }
gsap.from('.hero-visual', {
    opacity: 0,
    x: 80,
    scale: 0.95,
    duration: 1.1,
    delay: 0.45,
    ease: 'power3.out',
});

gsap.to('.hero-visual', {
    y: -16,
    duration: 3,
    repeat: -1,
    yoyo: true,
    ease: 'sine.inOut',
});

// ========================================
// HERO MAIN PREMIUM ANIMATION
// ========================================

gsap.from('.hero-badge', {
    opacity: 0,
    y: 30,
    scale: 0.9,
    duration: 0.9,
    ease: 'back.out(1.7)',
});

gsap.from('.hero-title', {
    opacity: 0,
    y: 70,
    duration: 1.1,
    delay: 0.2,
    ease: 'power3.out',
});

gsap.from('.hero-text', {
    opacity: 0,
    y: 40,
    duration: 0.9,
    delay: 0.45,
    ease: 'power3.out',
});

gsap.from('.hero-button', {
    opacity: 0,
    y: 35,
    scale: 0.95,
    duration: 0.8,
    delay: 0.65,
    stagger: 0.15,
    ease: 'back.out(1.7)',
});

gsap.from('.hero-card', {
    opacity: 0,
    y: 50,
    scale: 0.92,
    duration: 0.9,
    delay: 0.85,
    stagger: 0.14,
    ease: 'power3.out',
});

gsap.to('.hero-badge', {
    y: -6,
    duration: 2.5,
    repeat: -1,
    yoyo: true,
    ease: 'sine.inOut',
});
    ScrollTrigger.refresh();
});