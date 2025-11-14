<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hakkımızda - OtoParcam</title>
    <meta name="description" content="OtoParcam'ın kuruluş hikâyesi, misyonu, vizyonu ve uzman ekibi hakkında daha fazla bilgi edinin.">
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
                        <li class="nav-item"><a href="about.php" class="nav-link active">Hakkımızda</a></li>
                        <li class="nav-item"><a href="contact.php" class="nav-link">İletişim</a></li>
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
        <!-- About Hero Section -->
        <section class="about-hero">
            <div class="container">
                <div class="about-content">
                    <div class="about-text">
                        <p class="page-kicker">Hakkımızda</p>
                        <h1 class="about-title">Otomobil tutkusunu dijital dünyaya taşıyoruz</h1>
                        <div class="about-description">
                            <p class="about-paragraph">
                                2015 yılında İstanbul'da kurulan OtoParcam, otomobil sahiplerinin yedek parça arayışını hızlandırmak ve güvenilir hale getirmek için geliştirildi. Bugün, Türkiye'nin dört bir yanına hizmet veren, binlerce ürün ve yüzlerce partner mağazayı tek çatı altında buluşturan bir teknoloji şirketiyiz.
                            </p>
                            <p class="about-paragraph">
                                Deneyimli otomotiv uzmanları, lojistik profesyonelleri ve yazılım geliştiricilerinden oluşan ekibimiz ile müşterilerimizin ve iş ortaklarımızın beklentilerini aşmayı hedefliyoruz. Orijinal, sertifikalı ve uygun fiyatlı ürünleri sunarken, şeffaf ve kullanıcı dostu bir deneyim tasarlıyoruz.
                            </p>
                        </div>
                        <div class="about-stats">
                            <div class="stat-item">
                                <div class="stat-number">8+</div>
                                <div class="stat-label">Yıl Deneyim</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">50K+</div>
                                <div class="stat-label">Ürün Çeşidi</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">10K+</div>
                                <div class="stat-label">Mutlu Müşteri</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">500+</div>
                                <div class="stat-label">Mağaza Partneri</div>
                            </div>
                        </div>
                    </div>

                    <div class="about-illustration" aria-hidden="true">
                        <div class="about-badge">
                            <i class="fas fa-award"></i>
                            <span>Güvenilir Marka</span>
                        </div>
                        <div class="about-highlight">
                            <h2>Türkiye'nin lider <br> yedek parça platformu</h2>
                            <p>Geniş ürün gamı, güçlü lojistik ağı ve uzman destek ekibiyle büyümeye devam ediyoruz.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Mission & Vision -->
        <section class="about-values">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Misyonumuz &amp; Vizyonumuz</h2>
                    <p class="section-subtitle">Her zaman daha iyisi için çalışıyoruz</p>
                </div>
                <div class="value-grid">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h3>Misyonumuz</h3>
                        <p>Otomobil sahiplerinin yedek parça arayışında en güvenilir, şeffaf ve hızlı çözümü sunmak. Her kullanıcıya ihtiyacına uygun en doğru ürünü ulaştırmak.</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h3>Vizyonumuz</h3>
                        <p>Türkiye'nin yedek parça ekosistemini dijitalleştiren lider marka olmak ve global pazarda rekabet edebilir bir servis ağı kurmak.</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h3>Değerlerimiz</h3>
                        <p>Güven, şeffaflık, sürdürülebilirlik ve müşteri odaklılık ilkelerimizden taviz vermeden çalışıyoruz.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Timeline -->
        <section class="about-timeline">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Yolculuğumuz</h2>
                    <p class="section-subtitle">Her yıl yeni başarılar ekledik</p>
                </div>
                <div class="timeline-grid">
                    <div class="timeline-item">
                        <span class="timeline-year">2015</span>
                        <p>OtoParcam kuruldu ve ilk 1000 ürün stoklara eklendi.</p>
                    </div>
                    <div class="timeline-item">
                        <span class="timeline-year">2017</span>
                        <p>Türkiye genelinde 100+ mağaza partnerine ulaştık.</p>
                    </div>
                    <div class="timeline-item">
                        <span class="timeline-year">2019</span>
                        <p>Mobil uygulamamız yayınlandı, 50.000 kullanıcıyı aştık.</p>
                    </div>
                    <div class="timeline-item">
                        <span class="timeline-year">2022</span>
                        <p>Türkiye'nin en hızlı büyüyen otomotiv girişimleri arasında gösterildik.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section class="team-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Ekibimiz</h2>
                    <p class="section-subtitle">Sizin için çalışan uzman ekibimiz</p>
                </div>

                <div class="team-grid">
                    <article class="team-card">
                        <div class="team-avatar" aria-hidden="true">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h3>Ahmet Yılmaz</h3>
                        <p class="team-position">Kurucu &amp; CEO</p>
                        <p class="team-description">8 yıllık sektör deneyimi ile OtoParcam'ın kurucusu ve yöneticisi.</p>
                    </article>

                    <article class="team-card">
                        <div class="team-avatar" aria-hidden="true">
                            <i class="fas fa-user-cog"></i>
                        </div>
                        <h3>Mehmet Kaya</h3>
                        <p class="team-position">Teknik Direktör</p>
                        <p class="team-description">Otomobil parçaları konusunda uzman, teknik destek ekibinin lideri.</p>
                    </article>

                    <article class="team-card">
                        <div class="team-avatar" aria-hidden="true">
                            <i class="fas fa-user-headset"></i>
                        </div>
                        <h3>Ayşe Demir</h3>
                        <p class="team-position">Müşteri Hizmetleri</p>
                        <p class="team-description">Müşteri memnuniyeti odaklı hizmet anlayışı ile ekibimizin gururu.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="cta" aria-labelledby="cta-title">
            <div class="container">
                <div class="cta-card">
                    <div>
                        <h2 class="section-title" id="cta-title">Mağaza Partnerimiz Olun</h2>
                        <p class="section-subtitle">OtoParcam ile stoklarınızı tüm Türkiye'ye ulaştırın.</p>
                    </div>
                    <div class="cta-actions">
                        <a href="register.php" class="btn btn-primary">Mağaza Başvurusu</a>
                        <a href="contact.php" class="btn btn-outline">Detaylı Bilgi Al</a>
                    </div>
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
