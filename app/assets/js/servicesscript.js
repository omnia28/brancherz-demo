document.addEventListener('DOMContentLoaded', function () {
    if (document.querySelector('.services-page-wrapper')) {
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

    }
})

const horizontalScrollContainer = document.getElementById('horizontalScrollContainer');
const scrollIndicatorBar = document.getElementById('scrollIndicatorBar');
const scrollPercentageSpan = document.getElementById('scrollPercentage');

if (horizontalScrollContainer && scrollIndicatorBar && scrollPercentageSpan) {
    horizontalScrollContainer.addEventListener('scroll', function () {
        const scrollLeft = horizontalScrollContainer.scrollLeft;
        const scrollWidth = horizontalScrollContainer.scrollWidth - horizontalScrollContainer.clientWidth;

        if (scrollWidth > 0) {
            const percentage = (scrollLeft / scrollWidth) * 100;
            scrollIndicatorBar.style.width = `${percentage}%`;
            scrollPercentageSpan.textContent = `${Math.round(percentage)}%`;
        } else {
            scrollIndicatorBar.style.width = '0%';
            scrollPercentageSpan.textContent = '0%';
        }
    });

    horizontalScrollContainer.dispatchEvent(new Event('scroll'));

    document.addEventListener('keydown', function (event) {
        if (horizontalScrollContainer && horizontalScrollContainer.scrollWidth > horizontalScrollContainer.clientWidth) {
            const scrollAmount = 100;

            if (event.key === 'ArrowLeft') {
                horizontalScrollContainer.scrollLeft -= scrollAmount;
                event.preventDefault();
            } else if (event.key === 'ArrowRight') {
                horizontalScrollContainer.scrollLeft += scrollAmount;
                event.preventDefault();
            }
        }
    });
}

const serviceCards = document.querySelectorAll('.service-card');
let currentlyFlippedCard = null;

serviceCards.forEach(card => {
    card.addEventListener('click', function (event) {
        if (event.target.closest('a')) return;

        if (currentlyFlippedCard && currentlyFlippedCard !== card) {
            currentlyFlippedCard.classList.remove('flipped');
        }

        const isFlippingSameCard = currentlyFlippedCard === card;
        card.classList.toggle('flipped');

        currentlyFlippedCard = card.classList.contains('flipped') ? card : null;

        if (currentlyFlippedCard) {
            currentlyFlippedCard.scrollIntoView({
                behavior: "smooth",
                block: "center",
                inline: "nearest"
            });
        }
    });
});
