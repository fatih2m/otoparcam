<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap - OtoParcam</title>
    <meta name="description" content="OtoParcam hesabınıza giriş yaparak siparişlerinizi yönetin ve özel kampanyaları kaçırmayın.">
    <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="auth-body">
    <a href="index.html" class="back-home" aria-label="Anasayfaya dön">
        <i class="fas fa-home"></i>
    </a>

    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">
                    <i class="fas fa-car-side" aria-hidden="true"></i>
                    <span>OtoParcam</span>
                </div>
                <h1 class="login-title">Giriş Yap</h1>
                <p class="login-subtitle">Hesabınıza giriş yapın</p>
            </div>

            <div class="error-message" id="error-message" role="alert"></div>
            <div class="success-message" id="success-message" role="status"></div>

            <form id="login-form">
                <div class="form-group">
                    <label for="email" class="form-label">E-posta Adresi</label>
                    <div class="input-group">
                        <input type="email" id="email" name="email" class="form-input" placeholder="ornek@email.com" autocomplete="email" required>
                        <i class="fas fa-envelope" aria-hidden="true"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Şifre</label>
                    <div class="input-group">
                        <input type="password" id="password" name="password" class="form-input" placeholder="Şifrenizi girin" autocomplete="current-password" required>
                        <i class="fas fa-lock" aria-hidden="true"></i>
                    </div>
                </div>

                <div class="form-checkbox">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Beni hatırla</label>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
                    Giriş Yap
                </button>
            </form>

            <div class="login-footer">
                <p>Hesabınız yok mu? <a href="register.php">Kayıt Ol</a></p>
                <a href="contact.php" class="login-help">Destek mi lazım?</a>
            </div>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>
