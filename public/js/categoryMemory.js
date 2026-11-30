const categoryButtons = document.querySelectorAll('.category-button');
const savedCategory = localStorage.getItem('activeCategory');
const activeButton = document.querySelector('.category-button.active');


categoryButtons.forEach(button => {
    button.addEventListener('click', () => {
        localStorage.setItem(
            'activeCategory',
            button.getAttribute('value')
        );
    });
});

if (
    savedCategory !== null &&
    activeButton !== null &&
    activeButton.getAttribute('value') !== savedCategory
) {
    categoryButtons.forEach(button => {
        if (button.getAttribute('value') === savedCategory) {
            button.click();
        }
    });
}