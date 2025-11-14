<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İletişim - OtoParcam</title>
    <meta name="description" content="OtoParcam ekibine ulaşmak için iletişim formunu doldurun veya destek kanallarımızı kullanın.">
    <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <a class="skip-link" href="#main-content">İçeriğe geç</a>

    <!-- Loading Screen -->
    <div id="loading-screen" role="status" aria-live="polite">
        <div class="loading-content">
            <div class="car-animation">
                <i class="fas fa-car-side" aria-hidden="true"></i>
            </div>
            <div class="loading-text">OtoParcam Yükleniyor...</div>
            <div class="loading-bar" aria-hidden="true">
                <div class="loading-progress"></div>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="header" role="banner">
        <nav class="navbar" aria-label="Ana menü">
            <div class="nav-container">
                <a href="index.html" class="nav-logo" aria-label="OtoParcam anasayfa">
                    <i class="fas fa-car-side" aria-hidden="true"></i>
                    <span>OtoParcam</span>
                </a>

                <div class="nav-menu" id="nav-menu">
                    <ul class="nav-list">
                        <li class="nav-item"><a href="index.html#home" class="nav-link">Anasayfa</a></li>
                        <li class="nav-item"><a href="index.html#categories" class="nav-link">Kategoriler</a></li>
                        <li class="nav-item"><a href="index.html#solutions" class="nav-link">Çözümler</a></li>
                        <li class="nav-item"><a href="index.html#testimonials" class="nav-link">Müşteri Yorumları</a></li>
                        <li class="nav-item"><a href="index.html#faq" class="nav-link">SSS</a></li>
                        <li class="nav-item"><a href="about.php" class="nav-link">Hakkımızda</a></li>
                        <li class="nav-item"><a href="contact.php" class="nav-link active">İletişim</a></li>
                    </ul>
                </div>

                <div class="nav-actions">
                    <form class="search-box" role="search" aria-label="Site içi arama">
                        <label for="global-search" class="sr-only">Parça ara</label>
                        <input type="text" id="global-search" placeholder="Parça ara..." class="search-input" autocomplete="off">
                        <button type="button" class="search-btn" aria-label="Ara"><i class="fas fa-search" aria-hidden="true"></i></button>
                    </form>
                    <div class="user-actions">
                        <a href="#" class="action-btn" id="cart-btn" aria-label="Alışveriş sepeti">
                            <i class="fas fa-shopping-cart" aria-hidden="true"></i>
                            <span class="cart-count" aria-live="polite">0</span>
                        </a>
                        <a href="login.php" class="action-btn" id="user-btn" aria-label="Hesabım">
                            <i class="fas fa-user" aria-hidden="true"></i>
                        </a>
                        <a href="register.php" class="btn btn-outline">Mağaza Ol</a>
                    </div>
                </div>

                <button class="nav-toggle" id="nav-toggle" aria-label="Menüyü aç/kapat" aria-expanded="false">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </button>
            </div>
        </nav>
    </header>

    <main id="main-content">
        <!-- Contact Hero Section -->
        <section class="contact-hero">
            <div class="container">
                <div class="contact-header">
                    <p class="page-kicker">İletişim</p>
                    <h1 class="contact-title">Size yardımcı olmaya hazırız</h1>
                    <p class="contact-subtitle">Sorularınız, önerileriniz veya iş ortaklığı talepleriniz için bize ulaşın.</p>
                </div>
            </div>
        </section>

        <!-- Contact Content Section -->
        <section class="contact-content">
            <div class="container">
                <div class="contact-grid">
                    <!-- Contact Info Card -->
                    <div class="contact-info-card">
                        <div class="contact-info-header">
                            <h2>İletişim Kanallarımız</h2>
                            <p>Size en hızlı şekilde ulaşabilmemiz için aşağıdaki kanalları kullanabilirsiniz.</p>
                        </div>

                        <div class="contact-info-items">
                            <div class="contact-info-item">
                                <div class="contact-icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="contact-details">
                                    <h3>Telefon</h3>
                                    <p><a href="tel:08501234567">0850 123 45 67</a></p>
                                    <p><a href="tel:+902121234567">+90 212 123 45 67</a></p>
                                </div>
                            </div>

                            <div class="contact-info-item">
                                <div class="contact-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="contact-details">
                                    <h3>E-posta</h3>
                                    <p><a href="mailto:info@otoparcam.com">info@otoparcam.com</a></p>
                                    <p><a href="mailto:destek@otoparcam.com">destek@otoparcam.com</a></p>
                                </div>
                            </div>

                            <div class="contact-info-item">
                                <div class="contact-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="contact-details">
                                    <h3>Adres</h3>
                                    <p>OtoParcam Plaza</p>
                                    <p>Levent Mah. Otomobil Cad. No:123</p>
                                    <p>Beşiktaş / İstanbul</p>
                                </div>
                            </div>

                            <div class="contact-info-item">
                                <div class="contact-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="contact-details">
                                    <h3>Çalışma Saatleri</h3>
                                    <p>Pazartesi - Cuma: 08:00 - 18:00</p>
                                    <p>Cumartesi: 09:00 - 16:00</p>
                                    <p>Pazar: Kapalı</p>
                                </div>
                            </div>
                        </div>

                        <div class="contact-highlights">
                            <div class="highlight-item">
                                <i class="fas fa-headset"></i>
                                <div>
                                    <h4>Öncelikli Destek</h4>
                                    <p>Mağaza ortaklarımız için 7/24 çağrı merkezi.</p>
                                </div>
                            </div>
                            <div class="highlight-item">
                                <i class="fas fa-comments"></i>
                                <div>
                                    <h4>Canlı Sohbet</h4>
                                    <p>Hafta içi 09:00 - 23:00 arası çevrim içi destek.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Form Card -->
                    <div class="contact-form-card">
                        <div class="contact-form-header">
                            <h2>Mesaj Gönderin</h2>
                            <p>Sorularınız için aşağıdaki formu doldurabilirsiniz.</p>
                        </div>

                        <form class="contact-form" id="contactForm">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="firstName" class="form-label">Ad *</label>
                                    <input type="text" id="firstName" name="firstName" class="form-input" autocomplete="given-name" required>
                                </div>
                                <div class="form-group">
                                    <label for="lastName" class="form-label">Soyad *</label>
                                    <input type="text" id="lastName" name="lastName" class="form-input" autocomplete="family-name" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="email" class="form-label">E-posta *</label>
                                    <input type="email" id="email" name="email" class="form-input" autocomplete="email" required>
                                </div>
                                <div class="form-group">
                                    <label for="phone" class="form-label">Telefon</label>
                                    <input type="tel" id="phone" name="phone" class="form-input" autocomplete="tel">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="subject" class="form-label">Konu *</label>
                                <select id="subject" name="subject" class="form-select" required>
                                    <option value="">Konu seçiniz</option>
                                    <option value="genel">Genel Bilgi</option>
                                    <option value="siparis">Sipariş Takibi</option>
                                    <option value="iade">İade &amp; Değişim</option>
                                    <option value="teknik">Teknik Destek</option>
                                    <option value="oneri">Öneri &amp; Şikayet</option>
                                    <option value="diger">Diğer</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="message" class="form-label">Mesajınız *</label>
                                <textarea id="message" name="message" class="form-input" rows="6" placeholder="Mesajınızı buraya yazın..." required></textarea>
                            </div>

                            <div class="form-checkbox">
                                <input type="checkbox" id="privacy" name="privacy" required>
                                <label for="privacy">KVKK aydınlatma metnini okudum ve kabul ediyorum.</label>
                            </div>

                            <button type="submit" class="btn btn-primary contact-submit">
                                <i class="fas fa-paper-plane" aria-hidden="true"></i>
                                Mesaj Gönder
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- Map / Support Section -->
        <section class="contact-map" aria-label="OtoParcam ofis konumu">
            <div class="container">
                <div class="map-card">
                    <div class="map-placeholder" role="img" aria-label="Harita gösterimi">
                        <i class="fas fa-map"></i>
                        <p>Google Haritalar entegrasyonu yakında!</p>
                    </div>
                    <div class="map-details">
                        <h2>Ofisimize Ulaşın</h2>
                        <p>Metro Levent istasyonuna 3 dakika, Etiler çıkışına 5 dakika mesafedeyiz. Misafir otoparkımız mevcuttur.</p>
                        <ul>
                            <li><i class="fas fa-bus"></i> 29Ş, 29C, 59Ş otobüs hatları</li>
                            <li><i class="fas fa-train"></i> M2 Metro Hattı - Levent Durağı</li>
                            <li><i class="fas fa-parking"></i> Ziyaretçi otoparkı ücretsizdir</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ CTA -->
        <section class="faq-cta" aria-labelledby="faq-cta-title">
            <div class="container">
                <div class="faq-cta-card">
                    <div>
                        <h2 class="section-title" id="faq-cta-title">Sorunuz mu var?</h2>
                        <p class="section-subtitle">Sıkça sorulan sorular sayfamızı ziyaret ederek hızlıca yanıt bulun.</p>
                    </div>
                    <a href="index.html#faq" class="btn btn-outline">SSS Bölümüne Git</a>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer" role="contentinfo">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <a href="index.html" class="footer-logo">
                        <i class="fas fa-car-side" aria-hidden="true"></i>
                        <span>OtoParcam</span>
                    </a>
                    <p>Türkiye'nin en güvenilir otomobil yedek parça platformu. Kaliteli parçalar, uygun fiyatlar ve hızlı teslimat ile hizmetinizdeyiz.</p>
                    <div class="social-links" aria-label="Sosyal medya bağlantıları">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>

                <div class="footer-section">
                    <h3>Hızlı Linkler</h3>
                    <ul>
                        <li><a href="index.html#home">Anasayfa</a></li>
                        <li><a href="index.html#categories">Kategoriler</a></li>
                        <li><a href="index.html#featured">Öne Çıkanlar</a></li>
                        <li><a href="index.html#faq">SSS</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3>Müşteri Hizmetleri</h3>
                    <ul>
                        <li><a href="contact.php">İletişim</a></li>
                        <li><a href="#">Sipariş Takibi</a></li>
                        <li><a href="#">İade &amp; Değişim</a></li>
                        <li><a href="#">Kargo Takibi</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3>İletişim</h3>
                    <div class="contact-info">
                        <p><i class="fas fa-phone" aria-hidden="true"></i> <a href="tel:08501234567">0850 123 45 67</a></p>
                        <p><i class="fas fa-envelope" aria-hidden="true"></i> <a href="mailto:info@otoparcam.com">info@otoparcam.com</a></p>
                        <p><i class="fas fa-map-marker-alt" aria-hidden="true"></i> İstanbul, Türkiye</p>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2024 OtoParcam. Tüm hakları saklıdır.</p>
                <a href="#main-content" class="back-to-top" aria-label="Başa dön"><i class="fas fa-arrow-up"></i></a>
            </div>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>
