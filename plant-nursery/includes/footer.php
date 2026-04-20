    </main>
    <!-- Main content ends here -->
    
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div>
                    <a href="#" class="logo mb-1" style="display:inline-block">
                        <i class="fas fa-leaf"></i> EcoPlant
                    </a>
                    <p class="text-muted">Your premier destination for high-quality indoor and outdoor plants, bringing nature closer to your home.</p>
                </div>
                <div>
                    <h3>Quick Links</h3>
                    <ul class="mt-1">
                        <li><a href="<?php echo BASE_URL; ?>/index.php">Home</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/plants.php">Shop</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/about.php">About Us</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/contact.php">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Customer Service</h3>
                    <ul class="mt-1">
                        <li><a href="<?php echo BASE_URL; ?>/faq.php">FAQ</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/track-order.php">Track Order</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/shipping.php">Shipping Policy</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Stay Connected</h3>
                    <p class="text-muted mb-1">Subscribe to our newsletter for 10% off your first order!</p>
                    <form action="<?php echo BASE_URL; ?>/subscribe.php" method="POST" style="display:flex;">
                        <input type="email" name="email" class="form-control" placeholder="Enter your email" required style="border-radius: 8px 0 0 8px;">
                        <button type="submit" class="btn" style="border-radius: 0 8px 8px 0; padding: 0.5rem 1rem;"><i class="fas fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> EcoPlant Nursery. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <script src="<?php echo BASE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
