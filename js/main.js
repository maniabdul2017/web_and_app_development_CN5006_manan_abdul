document.addEventListener('DOMContentLoaded', () => {
    initThemeToggle();
    initMobileMenu();
    initSmoothScroll();
    // initCard3DEffects();
    initIntersectionAnimations();
    initActiveNavHighlight();
    initFormValidation();
    initLeafletMap();
    initFadeInObserver();
});

window.addEventListener('load', () => {
    document.body.style.opacity = '0';
    requestAnimationFrame(() => {
        document.body.style.transition = 'opacity 0.5s ease';
        document.body.style.opacity = '1';
    });
});


function initThemeToggle() {
    const toggle = document.getElementById('themeToggle');
    if (!toggle) return;

    const savedTheme = localStorage.getItem('theme') || 'light';
    setTheme(savedTheme);

    toggle.addEventListener('click', () => {
        const current = document.documentElement.getAttribute('data-theme');
        const next = current === 'dark' ? 'light' : 'dark';

        document.documentElement.style.transition = 'none';
        setTheme(next);

        toggle.style.transition = 'transform 0.6s cubic-bezier(0.68,-0.55,0.265,1.55)';
        toggle.style.transform = 'scale(0.8) rotate(360deg)';
        setTimeout(() => toggle.style.transform = 'scale(1) rotate(0deg)', 600);

        setTimeout(() => {
            document.documentElement.style.transition = '';
        }, 50);
    });

    function setTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
        updateIcons(theme);
    }

    function updateIcons(theme) {
        document.querySelector('.sun-icon')?.style.setProperty('opacity', theme === 'light' ? 1 : 0);
        document.querySelector('.moon-icon')?.style.setProperty('opacity', theme === 'dark' ? 1 : 0);
    }
}


function initMobileMenu() {
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks') || document.querySelector('.nav-links');
    if (!menuToggle || !navLinks) return;

    menuToggle.addEventListener('click', () => {
        menuToggle.classList.toggle('active');
        navLinks.classList.toggle('active');
        toggleHamburgerAnimation();
    });

    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', closeMenu);
    });

    document.addEventListener('click', (e) => {
        if (!navLinks.contains(e.target) && !menuToggle.contains(e.target)) {
            closeMenu();
        }
    });

    function toggleHamburgerAnimation() {
        const spans = menuToggle.querySelectorAll('span');
        const open = navLinks.classList.contains('active');

        if (spans.length < 3) return;

        spans[0].style.transform = open ? 'rotate(45deg) translate(7px, 7px)' : '';
        spans[1].style.opacity = open ? '0' : '1';
        spans[1].style.transform = open ? 'translateX(20px)' : '';
        spans[2].style.transform = open ? 'rotate(-45deg) translate(7px, -7px)' : '';
    }

    function closeMenu() {
        navLinks.classList.remove('active');
        menuToggle.classList.remove('active');
        toggleHamburgerAnimation();
    }
}


function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(link => {
        link.addEventListener('click', (e) => {
            const target = document.querySelector(link.getAttribute('href'));
            if (!target) return;

            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
}


// function initCard3DEffects() {
//     const cards = document.querySelectorAll('.card-3d');
//     if (!cards.length) return;

//     cards.forEach(card => {
//         card.addEventListener('mousemove', (e) => {
//             if (window.innerWidth <= 768) return;

//             const rect = card.getBoundingClientRect();
//             const x = e.clientX - rect.left - rect.width / 2;
//             const y = e.clientY - rect.top - rect.height / 2;

//             const rotateX = (y / rect.height) * 16;
//             const rotateY = -(x / rect.width) * 16;

//             card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-10px) scale(1.02)`;
//             card.style.transition = 'transform 0.1s ease-out';
//         });

//         card.addEventListener('mouseleave', () => {
//             card.style.transform = '';
//             card.style.transition = 'transform 0.5s cubic-bezier(0.4,0,0.2,1)';
//         });

//         card.addEventListener('touchstart', () => card.style.transform = 'scale(0.98)');
//         card.addEventListener('touchend', () => card.style.transform = 'scale(1)');
//     });
// }


function initIntersectionAnimations() {
    const elements = document.querySelectorAll('.card-3d, .feature-card, .dashboard-card');
    if (!elements.length) return;

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, i * 100);
                obs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -80px 0px' });

    elements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(40px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
}


function initActiveNavHighlight() {
    const sections = document.querySelectorAll('section[id]');
    const links = document.querySelectorAll('.nav-link[href^="#"]');
    if (!sections.length || !links.length) return;

    window.addEventListener('scroll', () => {
        const y = window.scrollY + 120;

        sections.forEach(sec => {
            const top = sec.offsetTop;
            const bottom = top + sec.offsetHeight;

            if (y >= top && y < bottom) {
                links.forEach(link => link.classList.remove('active'));
                const active = document.querySelector(`.nav-link[href="#${sec.id}"]`);
                active?.classList.add('active');
            }
        });
    });
}


function initFormValidation() {
    document.querySelectorAll('form').forEach(form => {
        form.querySelectorAll('.form-input').forEach(input => {

            input.addEventListener('focus', () =>
                input.parentElement.classList.add('focused')
            );

            input.addEventListener('blur', () => {
                input.parentElement.classList.remove('focused');
                validateField(input);
            });

            input.addEventListener('input', () => validateField(input));
        });
    });

    function validateField(input) {
        if (input.validity.valid) {
            input.style.borderColor = '#10b981';
        } else if (input.value.trim()) {
            input.style.borderColor = '#ef4444';
        } else {
            input.style.borderColor = '';
        }
    }
}


function initLeafletMap() {
    const mapEl = document.getElementById('map');
    if (!mapEl || typeof L === 'undefined') return;
    const coords = [38.04078, 23.8163];

    const map = L.map(mapEl).setView(coords, 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    L.marker(coords)
        .addTo(map)
        .bindPopup('<b>University Campus</b><br>Main Building')
        .openPopup();

   
}


function initFadeInObserver() {
    const elements = document.querySelectorAll('.fade-in');
    if (!elements.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -80px 0px' });

    elements.forEach(el => observer.observe(el));
}
