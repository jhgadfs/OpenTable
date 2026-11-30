console.log("test msg");

let quantityInput = document.getElementById("quantity");
let basePrice = parseFloat(document.getElementById("price").textContent);

let ingredientCheckboxes = document.querySelectorAll("input[type='checkbox']");

function updatePrice() {
    const quantity = parseInt(quantityInput.value) || 1;
    let ingredientsPrice = 0;

    ingredientCheckboxes.forEach(function (checkbox) {
        if (checkbox.checked) {
            ingredientsPrice += parseFloat(checkbox.dataset.price);
        }
    });

    const totalPrice = (basePrice + ingredientsPrice) * quantity;
    document.getElementById("price").textContent = totalPrice.toFixed(2) + "€";
}

quantityInput.addEventListener("input", updatePrice);

ingredientCheckboxes.forEach(function (checkbox) {
    checkbox.addEventListener("change", updatePrice);
});

updatePrice();

const productId = document.querySelector('input[name="product_id"]').value;

const storageKey = `ingredients-product-${productId}`;

function saveSelectedIngredients() 
{
    const selectedIds = [];

    ingredientCheckboxes.forEach(checkbox => {
        if (checkbox.checked) {
            selectedIds.push(checkbox.value);
        }
    });

    localStorage.setItem(storageKey, JSON.stringify(selectedIds));
};

ingredientCheckboxes.forEach(checkbox => 
{
    checkbox.addEventListener('change', saveSelectedIngredients);
});

ingredientCheckboxes.forEach(checkbox => 
{
    if(JSON.parse(localStorage.getItem(storageKey)).includes(checkbox.value)){
        checkbox.checked = true;
    }
});