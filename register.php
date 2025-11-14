<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol - OtoParcam</title>
    <meta name="description" content="OtoParcam'a üye olarak araç sahiplerine ulaşın, stoklarınızı yönetin ve özel avantajlardan yararlanın.">
    <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="auth-body">
    <a href="index.html" class="back-home" aria-label="Anasayfaya dön">
        <i class="fas fa-home"></i>
    </a>

    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <div class="login-logo">
                    <i class="fas fa-car-side" aria-hidden="true"></i>
                    <span>OtoParcam</span>
                </div>
                <h1 class="login-title">Yeni Hesap Oluşturun</h1>
                <p class="login-subtitle">Bireysel veya mağaza hesabı seçin</p>
            </div>

            <div class="error-message" id="error-message" role="alert"></div>
            <div class="success-message" id="success-message" role="status"></div>

            <div class="register-tabs" role="tablist">
                <button class="register-tab active" data-tab="customer" type="button" role="tab" aria-selected="true">Bireysel Üyelik</button>
                <button class="register-tab" data-tab="store" type="button" role="tab" aria-selected="false">Mağaza Üyeliği</button>
            </div>

            <div class="register-forms">
                <form id="customer-form" class="register-form active" data-form="customer">
                    <div class="form-group">
                        <label for="customer-name" class="form-label">Ad Soyad</label>
                        <div class="input-group">
                            <input type="text" id="customer-name" class="form-input" placeholder="Adınız Soyadınız" autocomplete="name" required>
                            <i class="fas fa-user" aria-hidden="true"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="customer-email" class="form-label">E-posta</label>
                        <div class="input-group">
                            <input type="email" id="customer-email" class="form-input" placeholder="ornek@email.com" autocomplete="email" required>
                            <i class="fas fa-envelope" aria-hidden="true"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="customer-tc" class="form-label">TC Kimlik No</label>
                        <div class="input-group">
                            <input type="text" id="customer-tc" class="form-input" placeholder="11 haneli TC kimlik numarası" inputmode="numeric" required>
                            <i class="fas fa-id-card" aria-hidden="true"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="customer-phone" class="form-label">Telefon</label>
                        <div class="input-group">
                            <input type="tel" id="customer-phone" class="form-input" placeholder="05xx xxx xx xx" autocomplete="tel" required>
                            <i class="fas fa-phone" aria-hidden="true"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="customer-password" class="form-label">Şifre</label>
                        <div class="input-group">
                            <input type="password" id="customer-password" class="form-input" placeholder="En az 6 karakter" autocomplete="new-password" required>
                            <i class="fas fa-lock" aria-hidden="true"></i>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary full-width">
                        <i class="fas fa-user-plus" aria-hidden="true"></i>
                        Kayıt Ol
                    </button>
                </form>

                <form id="store-form" class="register-form" data-form="store">
                    <div class="form-group">
                        <label for="store-name" class="form-label">Mağaza Adı</label>
                        <div class="input-group">
                            <input type="text" id="store-name" class="form-input" placeholder="Şirket / Mağaza adı" required>
                            <i class="fas fa-store" aria-hidden="true"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="store-email" class="form-label">E-posta</label>
                        <div class="input-group">
                            <input type="email" id="store-email" class="form-input" placeholder="magaza@email.com" autocomplete="email" required>
                            <i class="fas fa-envelope" aria-hidden="true"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="store-phone" class="form-label">Telefon</label>
                        <div class="input-group">
                            <input type="tel" id="store-phone" class="form-input" placeholder="0xxx xxx xx xx" autocomplete="tel" required>
                            <i class="fas fa-phone" aria-hidden="true"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="store-address" class="form-label">Adres</label>
                        <div class="input-group">
                            <input type="text" id="store-address" class="form-input" placeholder="İşletme adresi" required>
                            <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="store-tax" class="form-label">Vergi No</label>
                        <div class="input-group">
                            <input type="text" id="store-tax" class="form-input" placeholder="10 haneli vergi numarası" inputmode="numeric" required>
                            <i class="fas fa-file-invoice" aria-hidden="true"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="store-password" class="form-label">Şifre</label>
                        <div class="input-group">
                            <input type="password" id="store-password" class="form-input" placeholder="En az 6 karakter" autocomplete="new-password" required>
                            <i class="fas fa-lock" aria-hidden="true"></i>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary full-width">
                        <i class="fas fa-store" aria-hidden="true"></i>
                        Mağaza Kaydı Oluştur
                    </button>
                </form>
            </div>

            <div class="login-footer">
                <p>Zaten hesabınız var mı? <a href="login.php">Giriş Yap</a></p>
            </div>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>
