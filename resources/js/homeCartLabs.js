const labsSlider = document.getElementById('labsSlider');
const prevBtn = document.getElementById('labsPrev');
const nextBtn = document.getElementById('labsNext');

// کارت اندازه معلومول
function getCardWidth() {
    const card = labsSlider.querySelector('div');
    if(!card) return 300;
    const style = getComputedStyle(card);
    return card.offsetWidth + parseInt(style.marginRight);
}

// Prev / Next Button
prevBtn.addEventListener('click', () => {
    labsSlider.scrollBy({ left: -getCardWidth(), behavior: 'smooth' });
});
nextBtn.addEventListener('click', () => {
    labsSlider.scrollBy({ left: getCardWidth(), behavior: 'smooth' });
});

// Auto-slide + Infinite Loop
let labsTimer = setInterval(() => {
    labsSlider.scrollBy({ left: getCardWidth(), behavior: 'smooth' });
    if(labsSlider.scrollLeft + labsSlider.clientWidth >= labsSlider.scrollWidth) {
        labsSlider.scrollTo({ left: 0, behavior: 'smooth' });
    }
}, 5000);

// Pause on hover
labsSlider.addEventListener('mouseenter', () => clearInterval(labsTimer));
labsSlider.addEventListener('mouseleave', () => {
    labsTimer = setInterval(() => {
        labsSlider.scrollBy({ left: getCardWidth(), behavior: 'smooth' });
        if(labsSlider.scrollLeft + labsSlider.clientWidth >= labsSlider.scrollWidth) {
            labsSlider.scrollTo({ left: 0, behavior: 'smooth' });
        }
    }, 5000);
});

// Drag-to-scroll
let isDown = false, startX, scrollLeft;
labsSlider.addEventListener('mousedown', (e) => {
    isDown = true;
    labsSlider.classList.add('cursor-grabbing');
    startX = e.pageX - labsSlider.offsetLeft;
    scrollLeft = labsSlider.scrollLeft;
});
labsSlider.addEventListener('mouseleave', () => isDown = false);
labsSlider.addEventListener('mouseup', () => {
    isDown = false;
    labsSlider.classList.remove('cursor-grabbing');
});
labsSlider.addEventListener('mousemove', (e) => {
    if(!isDown) return;
    e.preventDefault();
    const x = e.pageX - labsSlider.offsetLeft;
    const walk = (x - startX) * 2;
    labsSlider.scrollLeft = scrollLeft - walk;
});
