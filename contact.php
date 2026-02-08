<?php
/**
 * Contact Us Page - Jaiwin Offset
 * Digital & Offset Printing Services - Tiruppur
 */
$page_title = 'Contact Us';
include 'includes/header.php';
?>

    <!-- Contact Banner -->
    <section class="hero" style="min-height: 50vh;">
        <div class="hero-content">
            <h1>Get in Touch</h1>
            <p>We'd love to hear from you. Contact us for a quote or consultation.</p>
        </div>
    </section>

    <!-- Contact Information & Form -->
    <section class="section">
        <div class="contact-wrapper">
            <!-- Contact Form -->
            <div class="contact-form-container">
                <h2>Send us a Message</h2>
                <form id="contactForm" method="POST">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            placeholder="Your full name" 
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input 
                            type="tel" 
                            id="phone" 
                            name="phone" 
                            placeholder="10-digit phone number" 
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            placeholder="your.email@example.com" 
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea 
                            id="message" 
                            name="message" 
                            placeholder="Tell us about your printing project..." 
                            required
                        ></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
                </form>
            </div>

            <!-- Contact Information -->
            <div class="contact-info-section">
                <div class="contact-info-card">
                    <h3>📍 Address</h3>
                    <p>
                        R M Velu Nilayam<br>
                        Puchakkadu, Second Street<br>
                        Mangalam Road<br>
                        Tiruppur, Tamil Nadu<br>
                        India - 641001
                    </p>
                </div>

                <div class="contact-info-card">
                    <h3>📞 Phone</h3>
                    <p>
                        <a href="tel:+919843119592">+91 9843 119 592</a><br>
                        <a href="tel:+919942885730">+91 9942 885 730</a>
                    </p>
                </div>

                <div class="contact-info-card">
                    <h3>📧 Email</h3>
                    <p>
                        <a href="mailto:jaiwin587@gmail.com">jaiwin587@gmail.com</a>
                    </p>
                </div>

                <div class="contact-info-card">
                    <h3>🕐 Working Hours</h3>
                    <p>
                        Monday - Friday: 9:00 AM - 6:00 PM<br>
                        Saturday: 9:00 AM - 2:00 PM<br>
                        Sunday: Closed
                    </p>
                </div>

                <div id="map">
                    📍 Tiruppur, Tamil Nadu, India<br>
                    <small>Interactive map coming soon</small>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="section" style="background: linear-gradient(135deg, rgba(248, 249, 250, 0.5), rgba(255, 255, 255, 0.8));">
        <h2 class="section-title">Frequently Asked Questions</h2>
        <p class="section-subtitle">Quick answers to common printing queries</p>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
            <div class="why-card">
                <h4>What file formats do you accept?</h4>
                <p>We accept PDF, AI, PSD, CDR, and high-resolution image files. PDF is recommended for best results. Our design team can also assist with file preparation.</p>
            </div>

            <div class="why-card">
                <h4>What is your minimum order quantity?</h4>
                <p>Minimum order varies by product. Digital printing: 50 units. Offset printing: 500 units. Contact us for specific requirements.</p>
            </div>

            <div class="why-card">
                <h4>How long does printing take?</h4>
                <p>Standard turnaround is 3-5 business days. Rush orders can be completed in 24-48 hours. Express services available at premium rates.</p>
            </div>

            <div class="why-card">
                <h4>Do you offer design services?</h4>
                <p>Yes! Our professional design team can create custom designs or modify your existing designs at competitive rates.</p>
            </div>

            <div class="why-card">
                <h4>What payment methods do you accept?</h4>
                <p>We accept bank transfers, cheques, cash, and online payments. 50% advance required for orders. Payment before delivery for rush orders.</p>
            </div>

            <div class="why-card">
                <h4>Do you deliver outside Tiruppur?</h4>
                <p>Yes! We deliver across India. Shipping charges apply based on destination. We use reliable courier services for all out-of-town deliveries.</p>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="section">
        <h2 class="section-title">What Our Clients Say</h2>
        <p class="section-subtitle">Trusted by businesses across Tiruppur for quality printing</p>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; margin-top: 2rem;">
            <div class="contact-info-card">
                <p style="font-style: italic; margin-bottom: 1rem;">⭐⭐⭐⭐⭐</p>
                <p>"Excellent quality and fast delivery. Jaiwin Offset is our go-to printing partner for all our business needs. Highly recommended!"</p>
                <p style="font-weight: 600; margin-top: 1rem;">- Raj Kumar, Business Owner</p>
            </div>

            <div class="contact-info-card">
                <p style="font-style: italic; margin-bottom: 1rem;">⭐⭐⭐⭐⭐</p>
                <p>"Professional service with attention to detail. They understood exactly what we needed and delivered beyond expectations."</p>
                <p style="font-weight: 600; margin-top: 1rem;">- Priya Singh, Marketing Manager</p>
            </div>

            <div class="contact-info-card">
                <p style="font-style: italic; margin-bottom: 1rem;">⭐⭐⭐⭐⭐</p>
                <p>"Best prices in town without compromising quality. Been using their services for 5 years and never disappointed."</p>
                <p style="font-weight: 600; margin-top: 1rem;">- Vikram Reddy, Entrepreneur</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); color: white; text-align: center; border-radius: 15px; margin: 3rem 2rem;">
        <h2 style="font-size: 2rem; margin-bottom: 1rem;">Ready to Print?</h2>
        <p style="font-size: 1.1rem; margin-bottom: 2rem; color: rgba(255, 255, 255, 0.9);">Fill out the form above or call us directly for immediate assistance.</p>
        <a href="tel:+919843119592" class="btn btn-secondary">Call Now</a>
    </section>

<?php include 'includes/footer.php'; ?>
