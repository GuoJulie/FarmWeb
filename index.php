<?php
// 检测语言设置
$language = isset($_GET['lang']) ? $_GET['lang'] : 'zh';

// 语言文件
$translations = [
    'zh' => [
        'title' => '农场之家 - 有机农产品',
        'nav_home' => '首页',
        'nav_about' => '关于我们',
        'nav_products' => '产品',
        'nav_farm' => '农场',
        'nav_why' => '为什么选择我们',
        'nav_testimonials' => '客户评价',
        'nav_news' => '新闻',
        'nav_contact' => '联系我们',
        'hero_title' => '有机食品，从农场到餐桌',
        'hero_subtitle' => '我们致力于为您提供最优质的有机农产品，从农场直接送到您的餐桌',
        'hero_btn' => '了解更多',
        'about_title' => '关于我们',
        'about_subtitle' => '一个有大使命的有机农场',
        'about_desc' => '我们是一家专注于有机农业的农场，致力于为您提供最优质的有机农产品。我们采用可持续的种植方式，不使用化学农药和化肥，确保每一份产品都是健康、安全的。',
        'about_feature1' => '100% 有机产品',
        'about_feature2' => '无 cruelty',
        'about_feature3' => '支持当地社区',
        'about_btn' => '了解更多',
        'products_title' => '我们的产品',
        'products_subtitle' => '高品质有机产品',
        'products_desc' => '我们提供各种新鲜的有机农产品，从蔬菜到水果，从鸡蛋到肉类，应有尽有。',
        'products_btn' => '查看产品',
        'farm_title' => '我们的农场',
        'farm_subtitle' => 'Farm背后的故事',
        'farm_desc' => '我们的农场位于美丽的乡村，拥有广阔的土地和丰富的自然资源。我们采用传统的有机种植方法，结合现代的农业技术，确保每一份产品都是最好的。',
        'farm_btn' => '了解更多',
        'stats_products' => '36+',
        'stats_products_label' => '产品',
        'stats_experience' => '20+',
        'stats_experience_label' => '年经验',
        'stats_clients' => '2,850+',
        'stats_clients_label' => '满意客户',
        'stats_team' => '25',
        'stats_team_label' => '当地团队成员',
        'why_title' => '为什么选择Farm',
        'why_subtitle' => '一个与众不同的农场',
        'why_desc' => '我们不仅仅是一个农场，更是一个致力于可持续发展和健康生活的社区。我们相信，好的食物来自于好的土地和用心的种植。',
        'why_btn' => '了解更多',
        'testimonials_title' => '客户评价',
        'testimonials_subtitle' => '不要只听我们说',
        'testimonials_desc' => '听听我们的客户怎么说',
        'testimonials_btn' => '查看全部',
        'testimonial1' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sollicitudin facilisis mollis quis hendrerit sagittis. Quisque ultrices proin pellentesque nibh cursus tristique. Aliquet potenti at pulvinar elementum molestie.',
        'testimonial1_author' => 'Sophie Moore',
        'testimonial1_location' => '洛杉矶，加利福尼亚',
        'testimonial2' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sollicitudin facilisis mollis quis hendrerit sagittis. Quisque ultrices proin pellentesque nibh cursus tristique. Aliquet potenti at pulvinar elementum molestie.',
        'testimonial2_author' => 'Peter Maxwell',
        'testimonial2_location' => '洛杉矶，加利福尼亚',
        'testimonial3' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sollicitudin facilisis mollis quis hendrerit sagittis. Quisque ultrices proin pellentesque nibh cursus tristique. Aliquet potenti at pulvinar elementum molestie.',
        'testimonial3_author' => 'Emma Morgan',
        'testimonial3_location' => '洛杉矶，加利福尼亚',
        'testimonial4' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sollicitudin facilisis mollis quis hendrerit sagittis. Quisque ultrices proin pellentesque nibh cursus tristique. Aliquet potenti at pulvinar elementum molestie.',
        'testimonial4_author' => 'Elena Summers',
        'testimonial4_location' => '洛杉矶，加利福尼亚',
        'news_title' => '新闻与文章',
        'news_subtitle' => '发现关于有机食品、食谱等的每周内容',
        'news_btn' => '查看全部文章',
        'contact_title' => '联系我们',
        'contact_name' => '姓名',
        'contact_email' => '邮箱',
        'contact_message' => '留言',
        'contact_btn' => '发送',
        'footer_copyright' => '© 2024 农场之家. 保留所有权利.',
        'footer_address' => '地址：中国某省某市某县某镇',
        'footer_phone' => '电话：123-4567-8910',
        'footer_email' => '邮箱：info@farmweb.com',
        'lang_zh' => '中文',
        'lang_en' => 'English'
    ],
    'en' => [
        'title' => 'Farm House - Organic Products',
        'nav_home' => 'Home',
        'nav_about' => 'About Us',
        'nav_products' => 'Products',
        'nav_farm' => 'Our Farm',
        'nav_why' => 'Why Farm',
        'nav_testimonials' => 'Testimonials',
        'nav_news' => 'News',
        'nav_contact' => 'Contact',
        'hero_title' => 'Organic food from the ground to your table',
        'hero_subtitle' => 'We are committed to providing you with the highest quality organic agricultural products, directly from the farm to your table',
        'hero_btn' => 'Learn More',
        'about_title' => 'About Us',
        'about_subtitle' => 'An organic farm with a big mission behind',
        'about_desc' => 'We are a farm focused on organic agriculture, dedicated to providing you with the highest quality organic agricultural products. We adopt sustainable planting methods, do not use chemical pesticides and fertilizers, ensuring every product is healthy and safe.',
        'about_feature1' => '100% Organic Products',
        'about_feature2' => 'Cruelty Free',
        'about_feature3' => 'Support Local Community',
        'about_btn' => 'Learn More',
        'products_title' => 'Our Products',
        'products_subtitle' => 'High Quality Organic Products',
        'products_desc' => 'We offer a variety of fresh organic agricultural products, from vegetables to fruits, from eggs to meat, everything you need.',
        'products_btn' => 'View Products',
        'farm_title' => 'Our Farm',
        'farm_subtitle' => 'The story behind Farm',
        'farm_desc' => 'Our farm is located in the beautiful countryside, with vast land and rich natural resources. We adopt traditional organic farming methods combined with modern agricultural technology to ensure every product is the best.',
        'farm_btn' => 'Learn More',
        'stats_products' => '36+',
        'stats_products_label' => 'products',
        'stats_experience' => '20+',
        'stats_experience_label' => 'Years of Experience',
        'stats_clients' => '2,850+',
        'stats_clients_label' => 'Satisfied Clients',
        'stats_team' => '25',
        'stats_team_label' => 'LOCAL TEAM MEMBERS',
        'why_title' => 'Why Farm',
        'why_subtitle' => 'A farm that is unlike any other',
        'why_desc' => 'We are not just a farm, but a community dedicated to sustainable development and healthy living. We believe that good food comes from good land and careful planting.',
        'why_btn' => 'Learn More',
        'testimonials_title' => 'Testimonials',
        'testimonials_subtitle' => 'Don\'t take our word for it',
        'testimonials_desc' => 'Listen to what our customers have to say',
        'testimonials_btn' => 'View All',
        'testimonial1' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sollicitudin facilisis mollis quis hendrerit sagittis. Quisque ultrices proin pellentesque nibh cursus tristique. Aliquet potenti at pulvinar elementum molestie.',
        'testimonial1_author' => 'Sophie Moore',
        'testimonial1_location' => 'Los Angeles, California',
        'testimonial2' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sollicitudin facilisis mollis quis hendrerit sagittis. Quisque ultrices proin pellentesque nibh cursus tristique. Aliquet potenti at pulvinar elementum molestie.',
        'testimonial2_author' => 'Peter Maxwell',
        'testimonial2_location' => 'Los Angeles, California',
        'testimonial3' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sollicitudin facilisis mollis quis hendrerit sagittis. Quisque ultrices proin pellentesque nibh cursus tristique. Aliquet potenti at pulvinar elementum molestie.',
        'testimonial3_author' => 'Emma Morgan',
        'testimonial3_location' => 'Los Angeles, California',
        'testimonial4' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sollicitudin facilisis mollis quis hendrerit sagittis. Quisque ultrices proin pellentesque nibh cursus tristique. Aliquet potenti at pulvinar elementum molestie.',
        'testimonial4_author' => 'Elena Summers',
        'testimonial4_location' => 'Los Angeles, California',
        'news_title' => 'News & Articles',
        'news_subtitle' => 'Discover weekly content about organic food, recipes, and more',
        'news_btn' => 'View All Articles',
        'contact_title' => 'Contact Us',
        'contact_name' => 'Name',
        'contact_email' => 'Email',
        'contact_message' => 'Message',
        'contact_btn' => 'Send',
        'footer_copyright' => '© 2024 Farm House. All rights reserved.',
        'footer_address' => 'Address: Some Town, Some County, Some City, Some Province, China',
        'footer_phone' => 'Phone: 123-4567-8910',
        'footer_email' => 'Email: info@farmweb.com',
        'lang_zh' => '中文',
        'lang_en' => 'English'
    ]
];

$trans = $translations[$language];
?>
<!DOCTYPE html>
<html lang="<?php echo $language; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $trans['title']; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>
    <!-- 导航栏 -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="index.php?lang=<?php echo $language; ?>" class="logo">
                    <img src="images/logo.png" alt="Farm House Logo">
                </a>
                <nav class="nav">
                    <ul class="nav-links">
                        <li><a href="index.php?lang=<?php echo $language; ?>"><?php echo $trans['nav_home']; ?></a></li>
                        <li><a href="#about"><?php echo $trans['nav_about']; ?></a></li>
                        <li><a href="#products"><?php echo $trans['nav_products']; ?></a></li>
                        <li><a href="#farm"><?php echo $trans['nav_farm']; ?></a></li>
                        <li><a href="#why"><?php echo $trans['nav_why']; ?></a></li>
                        <li><a href="#testimonials"><?php echo $trans['nav_testimonials']; ?></a></li>
                        <li><a href="#news"><?php echo $trans['nav_news']; ?></a></li>
                        <li><a href="#contact"><?php echo $trans['nav_contact']; ?></a></li>
                    </ul>
                </nav>
                <div class="lang-switch">
                    <a href="index.php?lang=zh" <?php if($language == 'zh') echo 'class="active"'; ?>><?php echo $trans['lang_zh']; ?></a>
                    <a href="index.php?lang=en" <?php if($language == 'en') echo 'class="active"'; ?>><?php echo $trans['lang_en']; ?></a>
                </div>
                <div class="mobile-menu">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
        </div>
    </header>

    <!-- 英雄区域 -->
    <section class="hero">
        <div class="hero-content">
            <h1><?php echo $trans['hero_title']; ?></h1>
            <p><?php echo $trans['hero_subtitle']; ?></p>
            <a href="#about" class="btn"><?php echo $trans['hero_btn']; ?></a>
        </div>
    </section>

    <!-- 关于我们 -->
    <section id="about" class="about">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2><?php echo $trans['about_title']; ?></h2>
                    <h3><?php echo $trans['about_subtitle']; ?></h3>
                    <p><?php echo $trans['about_desc']; ?></p>
                    <div class="about-features">
                        <div class="feature-item">
                            <p><?php echo $trans['about_feature1']; ?></p>
                        </div>
                        <div class="feature-item">
                            <p><?php echo $trans['about_feature2']; ?></p>
                        </div>
                        <div class="feature-item">
                            <p><?php echo $trans['about_feature3']; ?></p>
                        </div>
                    </div>
                    <a href="#" class="btn"><?php echo $trans['about_btn']; ?></a>
                </div>
                <div class="about-image">
                    <img src="images/about.jpg" alt="About Image">
                </div>
            </div>
        </div>
    </section>

    <!-- 产品 -->
    <section id="products" class="products">
        <div class="container">
            <div class="section-header">
                <h2><?php echo $trans['products_title']; ?></h2>
                <h3><?php echo $trans['products_subtitle']; ?></h3>
                <p><?php echo $trans['products_desc']; ?></p>
            </div>
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-image">
                        <img src="images/vegetables.jpg" alt="Organic Vegetables">
                    </div>
                    <div class="product-info">
                        <h4>有机蔬菜</h4>
                        <p>新鲜采摘的有机蔬菜，富含营养</p>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image">
                        <img src="images/fruits.jpg" alt="Organic Fruits">
                    </div>
                    <div class="product-info">
                        <h4>有机水果</h4>
                        <p>当季有机水果，口感鲜美</p>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image">
                        <img src="images/eggs.jpg" alt="Organic Eggs">
                    </div>
                    <div class="product-info">
                        <h4>有机鸡蛋</h4>
                        <p>散养土鸡下的蛋，营养丰富</p>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image">
                        <img src="images/meat.jpg" alt="Organic Meat">
                    </div>
                    <div class="product-info">
                        <h4>有机肉类</h4>
                        <p>自由放养的有机肉类，肉质鲜美</p>
                    </div>
                </div>
            </div>
            <div class="section-footer">
                <a href="#" class="btn"><?php echo $trans['products_btn']; ?></a>
            </div>
        </div>
    </section>

    <!-- 我们的农场 -->
    <section id="farm" class="farm">
        <div class="container">
            <div class="farm-content">
                <div class="farm-image">
                    <img src="images/farm.jpg" alt="Farm Image">
                </div>
                <div class="farm-text">
                    <h2><?php echo $trans['farm_title']; ?></h2>
                    <h3><?php echo $trans['farm_subtitle']; ?></h3>
                    <p><?php echo $trans['farm_desc']; ?></p>
                    <a href="#" class="btn"><?php echo $trans['farm_btn']; ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- 数据统计 -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stats-item">
                    <h3><?php echo $trans['stats_products']; ?></h3>
                    <p><?php echo $trans['stats_products_label']; ?></p>
                </div>
                <div class="stats-item">
                    <h3><?php echo $trans['stats_experience']; ?></h3>
                    <p><?php echo $trans['stats_experience_label']; ?></p>
                </div>
                <div class="stats-item">
                    <h3><?php echo $trans['stats_clients']; ?></h3>
                    <p><?php echo $trans['stats_clients_label']; ?></p>
                </div>
                <div class="stats-item">
                    <h3><?php echo $trans['stats_team']; ?></h3>
                    <p><?php echo $trans['stats_team_label']; ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- 为什么选择我们 -->
    <section id="why" class="why">
        <div class="container">
            <div class="why-content">
                <div class="why-text">
                    <h2><?php echo $trans['why_title']; ?></h2>
                    <h3><?php echo $trans['why_subtitle']; ?></h3>
                    <p><?php echo $trans['why_desc']; ?></p>
                    <a href="#" class="btn"><?php echo $trans['why_btn']; ?></a>
                </div>
                <div class="why-image">
                    <img src="images/why.jpg" alt="Why Choose Us">
                </div>
            </div>
        </div>
    </section>

    <!-- 客户评价 -->
    <section id="testimonials" class="testimonials">
        <div class="container">
            <div class="section-header">
                <h2><?php echo $trans['testimonials_title']; ?></h2>
                <h3><?php echo $trans['testimonials_subtitle']; ?></h3>
                <p><?php echo $trans['testimonials_desc']; ?></p>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <p><?php echo $trans['testimonial1']; ?></p>
                    <div class="testimonial-author">
                        <h4><?php echo $trans['testimonial1_author']; ?></h4>
                        <p><?php echo $trans['testimonial1_location']; ?></p>
                    </div>
                </div>
                <div class="testimonial-card">
                    <p><?php echo $trans['testimonial2']; ?></p>
                    <div class="testimonial-author">
                        <h4><?php echo $trans['testimonial2_author']; ?></h4>
                        <p><?php echo $trans['testimonial2_location']; ?></p>
                    </div>
                </div>
                <div class="testimonial-card">
                    <p><?php echo $trans['testimonial3']; ?></p>
                    <div class="testimonial-author">
                        <h4><?php echo $trans['testimonial3_author']; ?></h4>
                        <p><?php echo $trans['testimonial3_location']; ?></p>
                    </div>
                </div>
                <div class="testimonial-card">
                    <p><?php echo $trans['testimonial4']; ?></p>
                    <div class="testimonial-author">
                        <h4><?php echo $trans['testimonial4_author']; ?></h4>
                        <p><?php echo $trans['testimonial4_location']; ?></p>
                    </div>
                </div>
            </div>
            <div class="section-footer">
                <a href="#" class="btn"><?php echo $trans['testimonials_btn']; ?></a>
            </div>
        </div>
    </section>

    <!-- 新闻与文章 -->
    <section id="news" class="news">
        <div class="container">
            <div class="section-header">
                <h2><?php echo $trans['news_title']; ?></h2>
                <h3><?php echo $trans['news_subtitle']; ?></h3>
            </div>
            <div class="news-grid">
                <div class="news-card">
                    <div class="news-image">
                        <img src="images/blog1.jpg" alt="News Image 1">
                    </div>
                    <div class="news-info">
                        <h4>有机农业的好处</h4>
                        <p>了解有机农业对环境和健康的益处</p>
                    </div>
                </div>
                <div class="news-card">
                    <div class="news-image">
                        <img src="images/blog2.jpg" alt="News Image 2">
                    </div>
                    <div class="news-info">
                        <h4>如何辨别有机产品</h4>
                        <p>学习如何识别真正的有机产品</p>
                    </div>
                </div>
                <div class="news-card">
                    <div class="news-image">
                        <img src="images/blog3.jpg" alt="News Image 3">
                    </div>
                    <div class="news-info">
                        <h4>农场生活日记</h4>
                        <p>记录农场的日常点滴</p>
                    </div>
                </div>
            </div>
            <div class="section-footer">
                <a href="#" class="btn"><?php echo $trans['news_btn']; ?></a>
            </div>
        </div>
    </section>

    <!-- 联系我们 -->
    <section id="contact" class="contact">
        <div class="container">
            <h2><?php echo $trans['contact_title']; ?></h2>
            <div class="contact-content">
                <form class="contact-form">
                    <div class="form-group">
                        <label for="name"><?php echo $trans['contact_name']; ?></label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email"><?php echo $trans['contact_email']; ?></label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="message"><?php echo $trans['contact_message']; ?></label>
                        <textarea id="message" name="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn"><?php echo $trans['contact_btn']; ?></button>
                </form>
                <div class="contact-info">
                    <p><?php echo $trans['footer_address']; ?></p>
                    <p><?php echo $trans['footer_phone']; ?></p>
                    <p><?php echo $trans['footer_email']; ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- 页脚 -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <img src="images/logo.png" alt="Farm House Logo">
                </div>
                <div class="footer-links">
                    <a href="index.php?lang=<?php echo $language; ?>"><?php echo $trans['nav_home']; ?></a>
                    <a href="#about"><?php echo $trans['nav_about']; ?></a>
                    <a href="#products"><?php echo $trans['nav_products']; ?></a>
                    <a href="#farm"><?php echo $trans['nav_farm']; ?></a>
                    <a href="#why"><?php echo $trans['nav_why']; ?></a>
                    <a href="#testimonials"><?php echo $trans['nav_testimonials']; ?></a>
                    <a href="#news"><?php echo $trans['nav_news']; ?></a>
                    <a href="#contact"><?php echo $trans['nav_contact']; ?></a>
                </div>
                <div class="footer-copyright">
                    <p><?php echo $trans['footer_copyright']; ?></p>
                </div>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>