let currentIndex = 0;
const productCards = document.querySelectorAll('.product-card');
const totalProducts = productCards.length;

function showProduct(index) {
    if (index < 0) {
        currentIndex = totalProducts - 1;
    } else if (index >= totalProducts) {
        currentIndex = 0;
    }
    
    const offset = -currentIndex * 270; // 250px width of each product card + 20px gap
    document.querySelector('.product-carousel').style.transform = `translateX(${offset}px)`;
}

document.querySelector('.prev').addEventListener('click', () => {
    currentIndex--;
    showProduct(currentIndex);
});

document.querySelector('.next').addEventListener('click', () => {
    currentIndex++;
    showProduct(currentIndex);
});

// Initialize
    showProduct(currentIndex);