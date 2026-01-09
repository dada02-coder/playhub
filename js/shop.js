// Shop Functionality

// State
let cart = JSON.parse(localStorage.getItem('Nook GamingCart')) || [];

// DOM Elements
const cartItemsContainer = document.getElementById('cart-items');
const cartTotalElement = document.getElementById('cart-total');
const cartBadge = document.getElementById('cart-badge');
const checkoutBtn = document.getElementById('checkout-btn');
const confirmCheckoutBtn = document.getElementById('confirm-checkout');
const checkoutForm = document.getElementById('checkout-form');

// Initialization
document.addEventListener('DOMContentLoaded', () => {
    updateCartUI();
    setupEventListeners();
});

// Event Listeners
function setupEventListeners() {
    // Checkout
    if (confirmCheckoutBtn) {
        confirmCheckoutBtn.addEventListener('click', handleCheckout);
    }

    // Payment Method Toggle for GCash
    const paymentMethods = document.querySelectorAll('input[name="paymentMethod"]');
    const gcashDetails = document.getElementById('gcash-details-container');
    const NumInputs = gcashDetails ? gcashDetails.querySelectorAll('input') : [];

    if (paymentMethods.length > 0 && gcashDetails) {
        paymentMethods.forEach(method => {
            method.addEventListener('change', (e) => {
                if (e.target.value === 'gcash') {
                    gcashDetails.classList.remove('d-none');
                    NumInputs.forEach(input => input.required = true);
                } else {
                    gcashDetails.classList.add('d-none');
                    NumInputs.forEach(input => input.required = false);
                }
            });
        });
    }

    // Payment Method Toggle for Card
    const cardDetails = document.getElementById('card-details-container');
    const cardInputs = cardDetails ? cardDetails.querySelectorAll('input') : [];

    if (paymentMethods.length > 0 && cardDetails) {
        paymentMethods.forEach(method => {
            method.addEventListener('change', (e) => {
                if (e.target.value === 'card') {
                    cardDetails.classList.remove('d-none');
                    cardInputs.forEach(input => input.required = true);
                } else {
                    cardDetails.classList.add('d-none');
                    cardInputs.forEach(input => input.required = false);
                }
            });
        });
    }
}

// Cart Functions
window.addToCart = function (productId, productName, productPrice, productImage) {
    const existingItem = cart.find(item => item.id === productId);

    if (existingItem) {
        existingItem.quantity++;
    } else {
        cart.push({
            id: productId,
            name: productName,
            price: parseFloat(productPrice),
            image: productImage,
            quantity: 1
        });
    }

    saveCart();
    updateCartUI();
    showToast(`Added ${productName} to cart!`);
};

window.removeFromCart = function (productId) {
    cart = cart.filter(item => item.id !== productId);
    saveCart();
    updateCartUI();
};

window.updateQuantity = function (productId, change) {
    const item = cart.find(item => item.id === productId);
    if (item) {
        item.quantity += change;
        if (item.quantity <= 0) {
            removeFromCart(productId);
        } else {
            saveCart();
            updateCartUI();
        }
    }
};

function saveCart() {
    localStorage.setItem('Nook GamingCart', JSON.stringify(cart));
}

function updateCartUI() {
    // Update Badge
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    cartBadge.textContent = totalItems;
    cartBadge.classList.remove('visually-hidden');
    if (totalItems === 0) cartBadge.classList.add('visually-hidden');

    // Update Items List
    if (cart.length === 0) {
        cartItemsContainer.innerHTML = `
            <div class="text-center text-muted mt-5">
                <i class="fas fa-shopping-basket fa-3x mb-3"></i>
                <p>Your cart is empty</p>
            </div>
        `;
        checkoutBtn.disabled = true;
    } else {
        cartItemsContainer.innerHTML = cart.map(item => `
            <div class="cart-item">
                <img src="${item.image}" alt="${item.name}" class="cart-item-image">
                <div class="cart-item-details">
                    <h4 class="cart-item-title">${item.name}</h4>
                    <div class="cart-item-price">₱${(item.price * item.quantity).toFixed(2)}</div>
                    <div class="cart-item-controls">
                        <button class="quantity-btn" onclick="updateQuantity(${item.id}, -1)">-</button>
                        <span>${item.quantity}</span>
                        <button class="quantity-btn" onclick="updateQuantity(${item.id}, 1)">+</button>
                        <i class="fas fa-trash-alt cart-item-remove" onclick="removeFromCart(${item.id})"></i>
                    </div>
                </div>
            </div>
        `).join('');
        checkoutBtn.disabled = false;
    }

    // Update Total
    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    cartTotalElement.textContent = `₱${total.toFixed(2)}`;
}

// Checkout Logic
function handleCheckout() {
    if (checkoutForm.checkValidity()) {
        // Simulate processing
        const btn = confirmCheckoutBtn;
        const originalText = btn.innerHTML;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
        btn.disabled = true;

        setTimeout(() => {
            // Reset UI
            btn.innerHTML = originalText;
            btn.disabled = false;

            // Close checkout modal
            const checkoutModal = bootstrap.Modal.getInstance(document.getElementById('checkoutModal'));
            checkoutModal.hide();

            // Show success modal
            const successModal = new bootstrap.Modal(document.getElementById('successModal'));
            successModal.show();

            // Clear cart
            cart = [];
            saveCart();
            updateCartUI();
            checkoutForm.reset();
        }, 2000);
    } else {
        checkoutForm.reportValidity();
    }
}

// Toast Notification Helper
function showToast(message) {
    // Create toast container if it doesn't exist
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    const toastEl = document.createElement('div');
    toastEl.className = 'toast toast-custom align-items-center show';
    toastEl.setAttribute('role', 'alert');
    toastEl.setAttribute('aria-live', 'assertive');
    toastEl.setAttribute('aria-atomic', 'true');

    toastEl.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-check-circle text-success me-2"></i>${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close" onclick="this.parentElement.parentElement.remove()"></button>
        </div>
    `;

    container.appendChild(toastEl);

    // Auto remove
    setTimeout(() => {
        toastEl.remove();
    }, 3000);
}

// Open checkout modal handler
if (checkoutBtn) {
    checkoutBtn.addEventListener('click', () => {
        const userId = checkoutBtn.getAttribute('data-user-id');
        if (!userId || userId === "") {
            // Redirect to login page
            window.location.href = "../login.php"; 
        } else {
            // User is logged in, show the existing checkout modal
            const checkoutModal = new bootstrap.Modal(document.getElementById('checkoutModal'));
            checkoutModal.show();
        }
        
    });
}
// if (checkoutBtn) {
//     checkoutBtn.addEventListener('click', () => {
//         const userId = checkoutBtn.getAttribute('data-user-id');
//  if (userId && userId !== "") {
//         //     // USER IS LOGGED IN: Show the real checkout modal
//         //     const checkoutModal = new bootstrap.Modal(document.getElementById('checkoutModal'));
        //     checkoutModal.show();
        // } else {
        //     // USER IS NOT LOGGED IN: Show the login prompt modal
        //     const loginModal = new bootstrap.Modal(document.getElementById('loginPromptModal'));
        //     loginModal.show();
        // }
        // Check if user_id is empty or null

// if (checkoutBtn) {
//     checkoutBtn.addEventListener('click', () => {
//         const checkoutModal = new bootstrap.Modal(document.getElementById('checkoutModal'));
//         checkoutModal.show();
//     });
// }

