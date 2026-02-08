<?php
/**
 * Footer Include - Footer & HTML Closure
 * Jaiwin Offset - Digital Print Services
 */
?>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-section">
                <h3 class="footer-title">Jaiwin Offset</h3>
                <p class="footer-subtitle">Premium Digital & Offset Printing Services</p>
                <div class="social-links">
                    <a href="#" class="social-icon" title="Facebook">f</a>
                    <a href="#" class="social-icon" title="Instagram">📷</a>
                    <a href="#" class="social-icon" title="LinkedIn">in</a>
                    <a href="#" class="social-icon" title="Twitter">𝕏</a>
                </div>
            </div>

            <div class="footer-section">
                <h4 class="footer-section-title">Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="./">Home</a></li>
                    <li><a href="./about.php">About Us</a></li>
                    <li><a href="./contact.php">Contact</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4 class="footer-section-title">Services</h4>
                <ul class="footer-links">
                    <li><a href="./#services">Bill Books</a></li>
                    <li><a href="./#services">Voucher Books</a></li>
                    <li><a href="./#services">Digital Printing</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4 class="footer-section-title">Contact Info</h4>
                <div class="contact-info">
                    <p><strong>📞 Phone:</strong><br>
                        <a href="tel:+919843119592">+91 9843 119 592</a><br>
                        <a href="tel:+919942885730">+91 9942 885 730</a>
                    </p>
                    <p><strong>📧 Email:</strong><br>
                        <a href="mailto:jaiwin587@gmail.com">jaiwin587@gmail.com</a>
                    </p>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 Jaiwin Offset. All rights reserved. | Premium Printing Services in Tiruppur</p>
        </div>
    </footer>

    <!-- Success Modal -->
    <div id="successModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div class="modal-body">
                <div class="success-icon">✓</div>
                <h2>Message Sent Successfully!</h2>
                <p>Thank you for contacting us. We'll get back to you soon.</p>
                <button class="btn btn-primary" onclick="closeModal()">Close</button>
            </div>
        </div>
    </div>

    <!-- Error Modal -->
    <div id="errorModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div class="modal-body">
                <div class="error-icon">✕</div>
                <h2>Error!</h2>
                <p id="errorMessage">Something went wrong. Please try again.</p>
                <button class="btn btn-primary" onclick="closeErrorModal()">Close</button>
            </div>
        </div>
    </div>

    <script src="./assets/js/script.js"></script>
</body>
</html>
