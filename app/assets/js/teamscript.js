document.addEventListener('DOMContentLoaded', function () {
    if (document.querySelector('.home-page-wrapper')) {
        const mobileNavToggle = document.getElementById('mobileNavToggle');
        const mobileNavOverlay = document.getElementById('mobileNavOverlay');
        const closeMobileNav = document.getElementById('closeMobileNav');
        const mobileLoginIcon = document.getElementById('mobileLoginIcon');
        if (mobileNavToggle && mobileNavOverlay) {
            mobileNavToggle.addEventListener('click', function () {
                mobileNavOverlay.style.width = '100%';
            });
        }
        if (closeMobileNav) {
            closeMobileNav.addEventListener('click', function () {
                mobileNavOverlay.style.width = '0';
            });
        }
        const loginButton = document.getElementById('loginButton');
        if (loginButton) {
            loginButton.addEventListener('click', function () {
                window.location.href = '../entry/login.html';
            });
        }
        const animatedPhoto = document.getElementById('animated-photo');
        if (animatedPhoto) {
            const imageFrames = [
                'assets/img/Property 1=Default (1).png',
                'assets/img/Property 1=Variant2 (2).png'
            ];
            animatedPhoto.src = imageFrames[0];
            setTimeout(() => {
                animatedPhoto.src = imageFrames[1];
            }, 250);
        }
        window.addEventListener('scroll', function () {
            const header = document.querySelector('header');
            if (header) {
                if (window.scrollY > 50) {
                    header.style.backgroundColor = 'rgba(13, 13, 13, 0.9)';
                } else {
                    header.style.backgroundColor = 'transparent';
                }
            }
        });
    }
    const gradientOverlay = document.getElementById('gradientOverlay')
    const contactFooter = document.getElementById('contactFooter')
    const overlayContent = document.getElementById('overlayContent')
    function toggleFooter() {
        const isShown = contactFooter.classList.contains('show')
        contactFooter.classList.toggle('show')
        if (isShown) {
            overlayContent.style.display = 'block'
        } else {
            overlayContent.style.display = 'none'
        }
    }
    if (gradientOverlay) {
        gradientOverlay.addEventListener('click', toggleFooter)
    }
    if (contactFooter) {
        contactFooter.addEventListener('click', toggleFooter)
    }
    const scrollToFooterBtn = document.getElementById('scrollToFooter');
    if (scrollToFooterBtn && contactFooter) {
        scrollToFooterBtn.addEventListener('click', function (e) {
            e.preventDefault();
            contactFooter.scrollIntoView({ behavior: 'smooth' });
            if (window.innerWidth <= 768) {
                contactFooter.classList.add('show');
                if (overlayContent) overlayContent.style.display = 'none';
                scrollToFooterBtn.style.display = 'none';
            }
        });
    }
});
