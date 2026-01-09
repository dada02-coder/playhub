<!-- Cart Sidebar -->
<div class="offcanvas offcanvas-end bg-dark text-light" tabindex="-1" id="cartSidebar"
    aria-labelledby="cartSidebarLabel">
    <div class="offcanvas-header border-bottom border-secondary">
        <h5 class="offcanvas-title font-display" id="cartSidebarLabel">Your Cart</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
        <div class="cart-items flex-grow-1" id="cart-items">
            <!-- Cart items will be dynamically inserted here -->
            <div class="text-center text-muted mt-5">
                <i class="fas fa-shopping-basket fa-3x mb-3"></i>
                <p>Your cart is empty</p>
            </div>
        </div>

        <div class="cart-footer mt-auto pt-3 border-top border-secondary">
            <div class="d-flex justify-content-between mb-3">
                <span class="h5">Total:</span>
                <span class="h5 text-accent" id="cart-total">₱0.00</span>
            </div>
            <!-- Check if the current page is a PHP file to determine the correct target -->
            <!-- Shop.js handles the click. The ID is #checkout-btn. wont proceed if not logged in -->
             <button class="btn btn-primary w-100" id="checkout-btn" data-user-id="<?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : ''; ?>"
                >Proceed to Checkout</button>
            
            <!-- <button class="btn btn-primary w-100" id="checkout-btn" disabled>Proceed to Checkout</button> -->
        </div>
    </div>
</div>

<!-- Checkout Modal -->
<div class="modal fade" id="checkoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-light border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title font-display">Checkout</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="checkout-form">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control bg-dark border-secondary text-light" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control bg-dark border-secondary text-light" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Shipping Address</label>
                        <textarea class="form-control bg-dark border-secondary text-light" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Payment Method</label>
                        <div class="d-flex gap-3 mb-2">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="paymentMethod" id="paymentCOD" value="cod" checked>
                                <label class="form-check-label" for="paymentCOD">COD</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="paymentMethod" id="paymentGCash" value="gcash">
                                <label class="form-check-label" for="paymentGCash">GCash</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="paymentMethod" id="paymentCard" value="card">
                                <label class="form-check-label" for="paymentCard">Credit Card</label>
                            </div>
                        </div>
                    </div>

                    <div id="gcash-details-container" class="mb-3 d-none">
                        <label class="form-label">Number Details</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-light"><i
                                    class="fas fa-hashtag"></i></span>
                            <input type="text" class="form-control bg-dark border-secondary text-light"
                                placeholder="0000-000-0000">
                        </div>
                    </div>

                    <div id="card-details-container" class="mb-3 d-none">
                        <label class="form-label">Card Details</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-light"><i
                                    class="fas fa-credit-card"></i></span>
                            <input type="text" class="form-control bg-dark border-secondary text-light"
                                placeholder="0000 0000 0000 0000">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirm-checkout">Pay Now</button>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-light border-secondary text-center p-4">
            <div class="modal-body">
                <div class="mb-4 text-success">
                    <i class="fas fa-check-circle fa-5x"></i>
                </div>
                <h3 class="font-display mb-3">Order Confirmed!</h3>
                <p class="text-secondary mb-4">Thank you for your purchase. Your gear is on its way!</p>
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Continue Shopping</button>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="footer py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 mb-4">
                <!-- <div class="col-4"> -->
                <h5 class="footer-title">
                    Nøøk Gaming cafe
                </h5>
                <p class="footer-text">
                    The ultimate destination for gamers. Experience the future of gaming with cutting-edge
                    technology and an unmatched atmosphere.
                </p>
                <div class="social-links">
                    <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-discord"></i></a>
                </div>
            </div>
            <div class="col-4">
                <h6 class="footer-subtitle">Quick Links</h6>
                <ul class="footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="pc.php">PC Games</a></li>
                    <li><a href="console.php">Console Games</a></li>
                    <li><a href="boardcard.php">Board Games</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="col-4">
                <h6 class="footer-subtitle">Gaming Categories</h6>
                <ul class="footer-links">
                    <li><a href="#">MOBA Games</a></li>
                    <li><a href="#">FPS Games</a></li>
                    <li><a href="#">Fighting Games</a></li>
                    <li><a href="#">Strategy Games</a></li>
                    <li><a href="#">Card Games</a></li>
                </ul>
            </div>
            <div class="col-4">
                <h6 class="footer-subtitle">Contact Info</h6>
                <div class="footer-contact">
                    <p><i class="fas fa-map-marker-alt me-2"></i>Anonas</p>
                    <p><i class="fas fa-phone me-2"></i>+1 234-567-8910</p>
                    <p><i class="fas fa-envelope me-2"></i>info@NookGaming</p>
                    <p><i class="fas fa-clock me-2"></i>Open 24/7</p>
                </div>
            </div>
        </div>
        <hr class="footer-divider">
        <div class="row">
            <div class="col-12 text-center">
                <p class="footer-copyright">
                    &copy; 2024 The Nøøk Gaming Lounge. All rights reserved.
                </p>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JS -->
<script src="../js/script.js"></script>
<script src="../js/shop.js"></script>
</body>

</html>