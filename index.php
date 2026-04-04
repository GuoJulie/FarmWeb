<?php
session_start();

$lang = isset($_GET['lang']) ? $_GET['lang'] : (isset($_SESSION['lang']) ? $_SESSION['lang'] : 'zh');
if (!in_array($lang, ['zh', 'en'])) {
    $lang = 'zh';
}
$_SESSION['lang'] = $lang;

$translations = require "lang/{$lang}.php";
$t = $translations;
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FarmWeb - <?php echo $t['hero']['title']; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="navbar">
                <div class="logo">
                    <a href="?lang=<?php echo $lang; ?>">
                        <span class="logo-icon">🌾</span>
                        <span class="logo-text">FarmWeb</span>
                    </a>
                </div>
                <ul class="nav-menu">
                    <li><a href="#home" class="nav-link"><?php echo $t['nav']['home']; ?></a></li>
                    <li><a href="#about" class="nav-link"><?php echo $t['nav']['about']; ?></a></li>
                    <li><a href="#products" class="nav-link"><?php echo $t['nav']['products']; ?></a></li>
                    <li><a href="#services" class="nav-link"><?php echo $t['nav']['services']; ?></a></li>
                    <li><a href="#gallery" class="nav-link"><?php echo $t['nav']['gallery']; ?></a></li>
                    <li><a href="#contact" class="nav-link"><?php echo $t['nav']['contact']; ?></a></li>
                </ul>
                <div class="lang-switcher">
                    <a href="?lang=zh" class="lang-btn <?php echo $lang === 'zh' ? 'active' : ''; ?>">中</a>
                    <span class="lang-divider">|</span>
                    <a href="?lang=en" class="lang-btn <?php echo $lang === 'en' ? 'active' : ''; ?>">EN</a>
                </div>
                <button class="hamburger" aria-label="Toggle menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </nav>
        </div>
    </header>

    <section id="home" class="hero">
        <div class="hero-bg">
            <div class="hero-overlay"></div>
        </div>
        <div class="container">
            <div class="hero-content">
                <span class="hero-subtitle"><?php echo $t['hero']['subtitle']; ?></span>
                <h1 class="hero-title"><?php echo $t['hero']['title']; ?></h1>
                <p class="hero-description"><?php echo $t['hero']['description']; ?></p>
                <a href="#about" class="btn btn-primary"><?php echo $t['hero']['button']; ?></a>
            </div>
        </div>
        <div class="scroll-indicator">
            <span><?php echo $lang === 'zh' ? '向下滚动' : 'Scroll Down'; ?></span>
            <div class="scroll-arrow"></div>
        </div>
    </section>

    <section id="about" class="about section">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle"><?php echo $t['about']['subtitle']; ?></span>
                <h2 class="section-title"><?php echo $t['about']['title']; ?></h2>
                <p class="section-description"><?php echo $t['about']['description']; ?></p>
            </div>
            <div class="about-content">
                <div class="about-image">
                    <div class="image-placeholder">
                        <span class="placeholder-icon">🌱</span>
                        <span class="placeholder-text"><?php echo $lang === 'zh' ? '农场图片' : 'Farm Image'; ?></span>
                    </div>
                </div>
                <div class="about-stats">
                    <?php foreach ($t['about']['stats'] as $stat): ?>
                    <div class="stat-card">
                        <span class="stat-number"><?php echo $stat['number']; ?></span>
                        <span class="stat-label"><?php echo $stat['label']; ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="text-center mt-4">
                <a href="#products" class="btn btn-outline"><?php echo $t['about']['button']; ?></a>
            </div>
        </div>
    </section>

    <section id="products" class="products section bg-light">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle"><?php echo $t['products']['subtitle']; ?></span>
                <h2 class="section-title"><?php echo $t['products']['title']; ?></h2>
                <p class="section-description"><?php echo $t['products']['description']; ?></p>
            </div>
            <div class="products-grid">
                <?php foreach ($t['products']['items'] as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <div class="image-placeholder product-placeholder">
                            <span class="placeholder-icon">🥬</span>
                        </div>
                    </div>
                    <div class="product-info">
                        <h3 class="product-name"><?php echo $product['name']; ?></h3>
                        <p class="product-description"><?php echo $product['description']; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-4">
                <a href="#services" class="btn btn-outline"><?php echo $t['products']['view_all']; ?></a>
            </div>
        </div>
    </section>

    <section id="services" class="services section">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle"><?php echo $t['services']['subtitle']; ?></span>
                <h2 class="section-title"><?php echo $t['services']['title']; ?></h2>
                <p class="section-description"><?php echo $t['services']['description']; ?></p>
            </div>
            <div class="services-grid">
                <?php foreach ($t['services']['items'] as $service): ?>
                <div class="service-card">
                    <div class="service-icon">
                        <span>🚜</span>
                    </div>
                    <h3 class="service-title"><?php echo $service['title']; ?></h3>
                    <p class="service-description"><?php echo $service['description']; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="gallery" class="gallery section bg-light">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle"><?php echo $t['gallery']['subtitle']; ?></span>
                <h2 class="section-title"><?php echo $t['gallery']['title']; ?></h2>
                <p class="section-description"><?php echo $t['gallery']['description']; ?></p>
            </div>
            <div class="gallery-grid">
                <?php for ($i = 0; $i < 6; $i++): ?>
                <div class="gallery-item">
                    <div class="image-placeholder gallery-placeholder">
                        <span class="placeholder-icon">🖼️</span>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <section class="testimonials section">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle"><?php echo $t['testimonials']['subtitle']; ?></span>
                <h2 class="section-title"><?php echo $t['testimonials']['title']; ?></h2>
                <p class="section-description"><?php echo $t['testimonials']['description']; ?></p>
            </div>
            <div class="testimonials-grid">
                <?php foreach ($t['testimonials']['items'] as $testimonial): ?>
                <div class="testimonial-card">
                    <div class="testimonial-quote">"</div>
                    <p class="testimonial-text"><?php echo $testimonial['text']; ?></p>
                    <div class="testimonial-author">
                        <span class="author-name"><?php echo $testimonial['name']; ?></span>
                        <span class="author-role"><?php echo $testimonial['role']; ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="contact" class="contact section bg-light">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle"><?php echo $t['contact']['subtitle']; ?></span>
                <h2 class="section-title"><?php echo $t['contact']['title']; ?></h2>
                <p class="section-description"><?php echo $t['contact']['description']; ?></p>
            </div>
            <div class="contact-content">
                <div class="contact-info">
                    <?php foreach ($t['contact']['info'] as $info): ?>
                    <div class="contact-info-item">
                        <h4><?php echo $info['title']; ?></h4>
                        <p><?php echo $info['content']; ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
                <form class="contact-form" action="submit.php" method="POST">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="<?php echo $t['contact']['form']['name']; ?>" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="<?php echo $t['contact']['form']['email']; ?>" required>
                    </div>
                    <div class="form-group">
                        <input type="tel" name="phone" placeholder="<?php echo $t['contact']['form']['phone']; ?>">
                    </div>
                    <div class="form-group">
                        <textarea name="message" placeholder="<?php echo $t['contact']['form']['message']; ?>" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-full"><?php echo $t['contact']['form']['submit']; ?></button>
                </form>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <span class="logo-icon">🌾</span>
                    <span class="logo-text">FarmWeb</span>
                </div>
                <div class="footer-social">
                    <span class="follow-text"><?php echo $t['footer']['follow_us']; ?></span>
                    <div class="social-links">
                        <a href="#" class="social-link">📘</a>
                        <a href="#" class="social-link">📷</a>
                        <a href="#" class="social-link">🐦</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p><?php echo $t['footer']['copyright']; ?></p>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>
