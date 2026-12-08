<?php

require_once __DIR__ . '/../src/includes/config.php';
require_once __DIR__ . '/../src/includes/functions.php';

// Check and initialize database if needed
checkDatabaseInitialization();

$pageTitle = SITE_NAME . ' - Home';
$navbarType = 'public';
include __DIR__ . '/../src/partials/header.php';
?>
    <main class="main-content">
    <!-- Flash Messages -->

    <!-- Hero Section -->
                <section class="hero-section">
                <div class="container hero-content">
                    <div class="hero-text">
                        <h1>We provide <span class="highlight">Lot of Codes</span> for developers</h1>
                        <p class="hero-desc">A comprehensive platform for managing and sharing code templates across different programming languages and categories.</p>
                        <div class="hero-buttons">
                            <a href="register.php" class="btn btn-primary">Get Started</a>
                            <a href="#services" class="btn btn-secondary">Our Services</a>
                        </div>
                    </div>
                    <div class="hero-image">
                        <img src="/code-templates-website/public/images/hero-coding.avif" alt="Coding Illustration">
                    </div>
                </div>
            </section>

    <!-- Services Section -->
    <section id="services" class="services-section">
        <div class="container">
            <h2 class="section-title">Our Services</h2>
            <p class="section-desc">Discover what we offer to help you become a better developer</p>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">💻</div>
                    <h3>Code Templates</h3>
                    <p>Access a vast collection of reusable code templates across multiple programming languages and frameworks.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">🔍</div>
                    <h3>Easy Search</h3>
                    <p>Find the perfect code snippet quickly with our advanced search and filtering system.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">📚</div>
                    <h3>Learning Resources</h3>
                    <p>Learn from real-world examples and improve your coding skills with practical templates.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">🤝</div>
                    <h3>Community</h3>
                    <p>Join a community of developers and share your knowledge with others.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <?php
                // Get real statistics from database
                $stats = getStatistics();
                ?>
                <div class="stat-item">
                    <span class="stat-number"><?php echo $stats['programming_languages']; ?></span>
                    <span class="stat-label">Programming Languages</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php echo $stats['codes']; ?></span>
                    <span class="stat-label">Code Templates</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php echo $stats['categories']; ?></span>
                    <span class="stat-label">Categories</span>
                </div>
            </div>
        </div>
    </section>
    <!-- About Section -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2>About Us</h2>
                    <p>Programming is the process of writing instructions and directing commands to a computer or any other device. Our site develops simple templates that facilitate access to code. As for preserving visitors, it will be by placing a place dedicated to the opinions of visitors, and the visitor will see the opinions of people on the site. As for the way of collecting programming languages, they can be collected through what we have studied or through the search engine.</p>
                </div>
                <div class="about-image">
                    <img src="/code-templates-website/public/images/about-icon.png" alt="About Icon">
                </div>
            </div>
        </div>
    </section>
    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-content">
                <div class="contact-info">
                    <h2>Contact Us</h2>
                    <ul class="contact-list">
                        <li><span>📍</span> King Fahad Street, 12345</li>
                        <li><span>✉️</span> info@example.com</li>
                        <li><span>📞</span> +96651234567</li>
                    </ul>
                    <form class="contact-form">
                        <input type="text" placeholder="Your Name" required>
                        <input type="email" placeholder="Your Email" required>
                        <input type="text" placeholder="Subject">
                        <textarea placeholder="Message" required></textarea>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
                <div class="contact-map">
                    <iframe src="https://www.google.com/maps?q=King+Fahad+Street,+Riyadh,+Saudi+Arabia&output=embed" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include __DIR__ . '/../src/partials/footer.php'; ?>

    <script src="js/main.js"></script>
</body>
</html>
