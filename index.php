<?php
/**
 * Home Page - Jaiwin Offset
 * Digital & Offset Printing Services - Tiruppur
 */
$page_title = 'Home';
include 'includes/header.php';
?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>High Quality Digital & Offset Printing in Tiruppur</h1>
            <p>Premium printing solutions for your business. Bill books, voucher books, invoices, and more with precision and speed.</p>
            <div class="hero-buttons">
                <a href="#services" class="btn btn-primary">View Services</a>
                <a href="./contact.php" class="btn btn-secondary">Contact Now</a>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="section">
        <h2 class="section-title">Our Services</h2>
        <p class="section-subtitle">Complete printing solutions tailored to your business needs</p>

        <div class="services-grid">
            <!-- Bill Books -->
            <div class="service-card">
                <div class="service-icon">📖</div>
                <h3>Bill Books</h3>
                <p>Professional bill books with customizable designs, sequential numbering, and carbon-less options for seamless transactions.</p>
            </div>

            <!-- Voucher Books -->
            <div class="service-card">
                <div class="service-icon">✓</div>
                <h3>Voucher Books</h3>
                <p>High-quality voucher books with secure printing, perforated edges, and durable paper stock for accounting records.</p>
            </div>

            <!-- Invoice Books -->
            <div class="service-card">
                <div class="service-icon">📝</div>
                <h3>Invoice Books</h3>
                <p>Custom invoice books with your branding, NCR technology, sequential numbering, and professional finishing touches.</p>
            </div>

            <!-- Delivery Note Books -->
            <div class="service-card">
                <div class="service-icon">📦</div>
                <h3>Delivery Note Books</h3>
                <p>Efficient delivery note books with clear sections, automatic numbering, and carbonless copies for logistics tracking.</p>
            </div>

            <!-- Invitations -->
            <div class="service-card">
                <div class="service-icon">💌</div>
                <h3>Invitations</h3>
                <p>Elegant custom invitations for weddings, corporate events, and special occasions with premium finishes and colors.</p>
            </div>

            <!-- Visiting Cards -->
            <div class="service-card">
                <div class="service-icon">🎴</div>
                <h3>Visiting Cards</h3>
                <p>Professional visiting cards with die-cut options, spot UV, foil printing, and premium paper selections to impress.</p>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="section" style="background: linear-gradient(135deg, rgba(248, 249, 250, 0.5), rgba(255, 255, 255, 0.8));">
        <h2 class="section-title">Why Choose Jaiwin Offset?</h2>
        <p class="section-subtitle">Experience excellence in printing with our dedicated team</p>

        <div class="why-choose-us">
            <div class="why-card">
                <h4>⚡ Fast Delivery</h4>
                <p>Quick turnaround times without compromising quality. Rush orders accepted for urgent printing needs.</p>
            </div>

            <div class="why-card">
                <h4>✅ Quality Assurance</h4>
                <p>Rigorous quality control at every step. Color matching, registration accuracy, and durability guaranteed.</p>
            </div>

            <div class="why-card">
                <h4>💰 Affordable Pricing</h4>
                <p>Competitive rates with bulk discounts. Maximum value for your investment in quality printing.</p>
            </div>

            <div class="why-card">
                <h4>🎨 Custom Design Support</h4>
                <p>Professional design assistance included. Our team helps bring your vision to life exactly as intended.</p>
            </div>

            <div class="why-card">
                <h4>📞 Dedicated Support</h4>
                <p>Responsive customer service team available to assist. Regular updates on your print orders.</p>
            </div>

            <div class="why-card">
                <h4>🖨️ Modern Technology</h4>
                <p>Latest printing equipment and digital technology for superior results and consistent output quality.</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); color: white; text-align: center; border-radius: 15px; margin: 3rem 2rem;">
        <h2 style="font-size: 2rem; margin-bottom: 1rem;">Ready to Print Your Success?</h2>
        <p style="font-size: 1.1rem; margin-bottom: 2rem; color: rgba(255, 255, 255, 0.9);">Get in touch with our team for a custom quote and professional consultation.</p>
        <a href="./contact.php" class="btn btn-secondary">Start Your Project Today</a>
    </section>

<?php include 'includes/footer.php'; ?>
