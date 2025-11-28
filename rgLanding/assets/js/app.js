



//Carrossel
document.addEventListener('DOMContentLoaded', () => {
    const carousel = document.getElementById('valuesCarousel');
    const items = carousel.querySelectorAll('.carousel-item');
    const prevButton = document.querySelector('.carousel-control.prev');
    const nextButton = document.querySelector('.carousel-control.next');
    const indicatorsContainer = document.querySelector('.carousel-indicators');
    let currentIndex = 0;

    function createIndicators() {
        indicatorsContainer.innerHTML = '';
        items.forEach((item, index) => {
            const indicator = document.createElement('div');
            indicator.classList.add('indicator');
            if (index === 0) {
                indicator.classList.add('active');
            }
            indicator.addEventListener('click', () => goToSlide(index));
            indicatorsContainer.appendChild(indicator);
        });
    }

    function goToSlide(index) {
        if (index < 0) {
            index = items.length - 1;
        } else if (index >= items.length) {
            index = 0;
        }

        currentIndex = index;
        const offset = -currentIndex * 100;
        carousel.style.transform = `translateX(${offset}%)`;

        const indicators = indicatorsContainer.querySelectorAll('.indicator');
        indicators.forEach((indicator, i) => {
            indicator.classList.toggle('active', i === currentIndex);
        });
    }

    prevButton.addEventListener('click', () => goToSlide(currentIndex - 1));
    nextButton.addEventListener('click', () => goToSlide(currentIndex + 1));

    let autoPlayInterval = setInterval(() => {
        goToSlide(currentIndex + 1);
    }, 5000);

    carousel.closest('.values-carousel-container').addEventListener('mouseenter', () => {
        clearInterval(autoPlayInterval);
    });
    carousel.closest('.values-carousel-container').addEventListener('mouseleave', () => {
        autoPlayInterval = setInterval(() => {
            goToSlide(currentIndex + 1);
        }, 5000);
    });

    createIndicators();
    goToSlide(0);
});