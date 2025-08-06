
const slider = document.querySelector('.slider');
const slides = document.querySelectorAll('.slide');
const prevBtn = document.querySelector('.prev-btn');
const nextBtn = document.querySelector('.next-btn');
const dotsContainer = document.querySelector('.dots-container');

let currentIndex = 0;

// Create Pagination Dots
slides.forEach((_, index) => {
    const dot = document.createElement('div');
    dot.classList.add('dot');
    if (index === 0) dot.classList.add('active');
    dot.setAttribute('data-index', index);
    dotsContainer.appendChild(dot);
});

// Update Slider Position
function updateSlider() {
    slider.style.transform = `translateX(-${currentIndex * 100}%)`;
    document.querySelectorAll('.dot').forEach((dot, index) => {
        dot.classList.toggle('active', index === currentIndex);
    });
}

// Show Next Slide
nextBtn.addEventListener('click', () => {
    currentIndex = (currentIndex + 1) % slides.length;
    updateSlider();
});

// Show Previous Slide
prevBtn.addEventListener('click', () => {
    currentIndex = (currentIndex - 1 + slides.length) % slides.length;
    updateSlider();
});

// Handle Pagination Dot Clicks
dotsContainer.addEventListener('click', (e) => {
    if (e.target.classList.contains('dot')) {
        currentIndex = parseInt(e.target.getAttribute('data-index'));
        updateSlider();
    }
});

// Optional: Auto-slide every 5 seconds
setInterval(() => {
    currentIndex = (currentIndex + 1) % slides.length;
    updateSlider();
}, 5000);

// Swipe Gesture for Mobile
let startX = 0;
let endX = 0;

slider.addEventListener('touchstart', (e) => {
    startX = e.touches[0].clientX;
});

slider.addEventListener('touchend', (e) => {
    endX = e.changedTouches[0].clientX;
    if (startX > endX + 50) {
        currentIndex = (currentIndex + 1) % slides.length;
        updateSlider();
    } else if (startX < endX - 50) {
        currentIndex = (currentIndex - 1 + slides.length) % slides.length;
        updateSlider();
    }
});


<script>
const slider = document.querySelector('.slider');
const slides = document.querySelectorAll('.slide');
const prevBtn = document.querySelector('.prev-btn');
const nextBtn = document.querySelector('.next-btn');
const dotsContainer = document.querySelector('.dots-container');
let currentIndex = 0;
// Create Pagination Dots
slides.forEach((_, index) => {
    const dot = document.createElement('div');
    dot.classList.add('dot');
    if (index === 0) dot.classList.add('active');
    dot.setAttribute('data-index', index);
    dotsContainer.appendChild(dot);
});
// Update Slider Position
function updateSlider() {
    slider.style.transform = `translateX(-${currentIndex * 100}%)`;
    document.querySelectorAll('.dot').forEach((dot, index) => {
        dot.classList.toggle('active', index === currentIndex);
    });
}
// Show Next Slide
nextBtn.addEventListener('click', () => {
    currentIndex = (currentIndex + 1) % slides.length;
    updateSlider();
});
// Show Previous Slide
prevBtn.addEventListener('click', () => {
    currentIndex = (currentIndex - 1 + slides.length) % slides.length;
    updateSlider();
});
// Handle Pagination Dot Clicks
dotsContainer.addEventListener('click', (e) => {
    if (e.target.classList.contains('dot')) {
        currentIndex = parseInt(e.target.getAttribute('data-index'));
        updateSlider();
    }
});
// Optional: Auto-slide every 5 seconds
setInterval(() => {
    currentIndex = (currentIndex + 1) % slides.length;
    updateSlider();
}, 5000);
// Swipe Gesture for Mobile
let startX = 0;
let endX = 0;
slider.addEventListener('touchstart', (e) => {
    startX = e.touches[0].clientX;
});
slider.addEventListener('touchend', (e) => {
    endX = e.changedTouches[0].clientX;
    if (startX > endX + 50) {
        currentIndex = (currentIndex + 1) % slides.length;
        updateSlider();
    } else if (startX < endX - 50) {
        currentIndex = (currentIndex - 1 + slides.length) % slides.length;
        updateSlider();
    }
});