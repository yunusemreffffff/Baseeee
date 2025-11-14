<?php
// İletişim Formu PHP Kodu
$form_message = '';
$form_message_type = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Form verilerini al (Güvenlik için temizle)
    $name = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $subject = strip_tags(trim($_POST["subject"]));
    $message = strip_tags(trim($_POST["message"]));

    // Basit doğrulama
    if (empty($name) || empty($email) || empty($subject) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $form_message = 'Lütfen tüm alanları doğru bir şekilde doldurun.';
        $form_message_type = 'error';
    } else {
        // Normalde burada e-posta gönderim kodu olur (örn: mail() fonksiyonu)
        // Örnek olarak, e-postanın gönderildiğini varsayalım.
        // $to = 'sirket@email.com';
        // $headers = "From: $name <$email>";
        // mail($to, $subject, $message, $headers);

        $form_message = 'Mesajınız başarıyla gönderildi. Teşekkür ederiz!';
        $form_message_type = 'success';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İngiltere'de Şirket Kurulumu | Hızlı & Online</title>
    <meta name="description" content="İngiltere'de 1 günde, tamamen online olarak Limited şirketinizi kurun. Global pazarlara açılın, Stripe ve PayPal gibi ödeme ağ geçitlerine anında erişim sağlayın.">

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* --- TEMEL AYARLAR VE DEĞİŞKENLER --- */
        :root {
            --bg-color: #0F0F1A;
            --primary-text-color: #F0F0F0;
            --secondary-text-color: #A0A0B0;
            --card-bg-color: rgba(255, 255, 255, 0.05);
            --card-border-color: rgba(255, 255, 255, 0.1);
            --blur-effect: blur(12px);
            --gradient-1: #6a11cb;
            --gradient-2: #2575fc;
            --gradient-premium: #F7971E;
            --gradient-premium-2: #FFD200;
            --success-color: #28a745;
            --error-color: #dc3545;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--primary-text-color);
            background-image:
                radial-gradient(at 20% 20%, hsla(224, 71%, 25%, 0.3) 0px, transparent 50%),
                radial-gradient(at 80% 80%, hsla(276, 71%, 25%, 0.3) 0px, transparent 50%);
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* --- GENEL STİLLER --- */
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }

        section {
            padding: 80px 0;
        }

        h1, h2, h3 {
            font-weight: 700;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 3.5rem;
            line-height: 1.1;
            letter-spacing: -1.5px;
        }

        h2 {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 40px;
        }

        h2 .gradient-text {
             background: linear-gradient(90deg, var(--gradient-1), var(--gradient-2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-fill-color: transparent;
        }

        p {
            color: var(--secondary-text-color);
            font-size: 1.1rem;
            margin-bottom: 20px;
        }

        .cta-button {
            display: inline-block;
            padding: 15px 30px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            color: #fff;
            background: linear-gradient(90deg, var(--gradient-1), var(--gradient-2));
            border-radius: 50px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        /* --- HERO BÖLÜMÜ --- */
        .hero {
            height: 100vh;
            display: flex;
            align-items: center;
            text-align: center;
            position: relative;
        }

        .hero .container {
            max-width: 800px;
        }

        .hero p {
            font-size: 1.25rem;
            max-width: 600px;
            margin: 0 auto 30px auto;
        }

        /* --- AVANTAJLAR BÖLÜMÜ --- */
        .advantages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }

        .advantage-card {
            background: var(--card-bg-color);
            border: 1px solid var(--card-border-color);
            border-radius: 15px;
            padding: 30px;
            backdrop-filter: var(--blur-effect);
            -webkit-backdrop-filter: var(--blur-effect);
            transition: transform 0.3s ease, background-color 0.3s ease;
        }

        .advantage-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.08);
        }

        .advantage-card .icon {
            font-size: 2rem;
            margin-bottom: 15px;
            background: linear-gradient(90deg, var(--gradient-1), var(--gradient-2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-fill-color: transparent;
        }

        .advantage-card h3 {
            font-size: 1.25rem;
            color: var(--primary-text-color);
        }

        /* --- SÜREÇ BÖLÜMÜ --- */
        .process-wrapper {
            display: flex;
            justify-content: space-between;
            position: relative;
            padding: 20px 0;
        }

        .process-line {
            position: absolute;
            top: 25px;
            left: 50px;
            right: 50px;
            height: 2px;
            background: var(--card-border-color);
            z-index: -1;
        }

        .process-step {
            text-align: center;
            width: 23%;
        }

        .step-number {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(90deg, var(--gradient-1), var(--gradient-2));
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 auto 20px auto;
            border: 3px solid var(--bg-color);
        }

        .process-step h3 {
            font-size: 1.2rem;
        }

        /* --- PAKETLER BÖLÜMÜ --- */
        .packages-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 30px;
            align-items: center;
        }

        .package-card {
            background: var(--card-bg-color);
            border: 1px solid var(--card-border-color);
            border-radius: 15px;
            padding: 40px;
            backdrop-filter: var(--blur-effect);
            -webkit-backdrop-filter: var(--blur-effect);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .package-card:hover {
             transform: translateY(-10px);
        }

        .package-card.premium {
            transform: scale(1.05);
            border: 2px solid var(--gradient-premium);
        }

        .package-card.premium .cta-button {
             background: linear-gradient(90deg, var(--gradient-premium), var(--gradient-premium-2));
        }

        .package-card h3 {
            font-size: 1.5rem;
            font-weight: 600;
        }

        .price {
            font-size: 3rem;
            font-weight: 800;
            margin: 10px 0;
        }

        .price .currency {
             font-size: 1.5rem;
             font-weight: 400;
             vertical-align: super;
        }

        .package-card ul {
            list-style: none;
            margin: 30px 0;
            text-align: left;
        }

        .package-card ul li {
            margin-bottom: 15px;
            color: var(--secondary-text-color);
            display: flex;
            align-items: center;
        }

        .package-card ul li svg {
            width: 16px;
            height: 16px;
            margin-right: 10px;
            color: var(--success-color);
        }

        /* --- İLETİŞİM FORMU BÖLÜMÜ --- */
        .contact-form {
            max-width: 600px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 15px;
            background: var(--card-bg-color);
            border: 1px solid var(--card-border-color);
            border-radius: 10px;
            color: var(--primary-text-color);
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--gradient-2);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 150px;
        }

        .form-message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        .form-message.success {
            background-color: rgba(40, 167, 69, 0.2);
            color: #d1e7dd;
            border: 1px solid var(--success-color);
        }

        .form-message.error {
            background-color: rgba(220, 53, 69, 0.2);
            color: #f8d7da;
            border: 1px solid var(--error-color);
        }

        /* --- FOOTER --- */
        footer {
            text-align: center;
            padding: 40px 0;
            border-top: 1px solid var(--card-border-color);
            color: var(--secondary-text-color);
        }

        /* --- MOBİL UYUMLULUK --- */
        @media (max-width: 992px) {
            h1 { font-size: 2.8rem; }
            h2 { font-size: 2.2rem; }
            .packages-grid {
                grid-template-columns: 1fr;
            }
            .package-card.premium {
                transform: scale(1);
            }
        }

        @media (max-width: 768px) {
            .hero { height: auto; padding: 150px 0 100px 0; }
            h1 { font-size: 2.2rem; }

            .process-wrapper {
                flex-direction: column;
                align-items: flex-start;
            }
            .process-line {
                top: 25px;
                left: 25px;
                width: 2px;
                height: calc(100% - 50px);
            }
            .process-step {
                width: 100%;
                text-align: left;
                padding-left: 50px;
                margin-bottom: 30px;
            }
            .step-number {
                margin: 0 0 15px 0;
            }
        }

    </style>
</head>
<body>

    <!-- HERO BÖLÜMÜ -->
    <header class="hero">
        <div class="container">
            <h1>İngiltere'de 1 Günde Ltd Şirket Kurun</h1>
            <p>Global pazarlara açılın, Stripe ve PayPal gibi ödeme ağ geçitlerine anında erişim sağlayın. Tüm süreci sizin için online yönetiyoruz.</p>
            <a href="#packages" class="cta-button">Paketleri Gör</a>
        </div>
    </header>

    <main>
        <!-- AVANTAJLAR BÖLÜMÜ -->
        <section id="advantages">
            <div class="container">
                <h2>Neden <span class="gradient-text">İngiltere'de</span> Şirket Kurmalısınız?</h2>
                <div class="advantages-grid">
                    <div class="advantage-card">
                        <div class="icon">🌍</div>
                        <h3>Global Prestij</h3>
                        <p>İngiltere merkezli bir şirketle uluslararası arenada güvenilirlik ve prestij kazanın.</p>
                    </div>
                    <div class="advantage-card">
                        <div class="icon">💳</div>
                        <h3>Stripe & PayPal Uyumlu</h3>
                        <p>Global ödeme sistemlerine tam uyumlu banka hesapları açarak dünya genelinden ödeme alın.</p>
                    </div>
                    <div class="advantage-card">
                        <div class="icon">🚀</div>
                        <h3>Online ve Hızlı Kurulum</h3>
                        <p>Fiziksel olarak orada olmadan, tüm işlemleri 24 saat içinde online tamamlayın.</p>
                    </div>
                    <div class="advantage-card">
                        <div class="icon">💰</div>
                        <h3>Düşük Vergi Oranları</h3>
                        <p>İngiltere'nin sunduğu rekabetçi kurumlar vergisi oranları ile kârlılığınızı artırın.</p>
                    </div>
                    <div class="advantage-card">
                        <div class="icon">🛒</div>
                        <h3>E-ticaret Odaklı</h3>
                        <p>Amazon, Etsy gibi global pazar yerlerinde kolayca satış yapın ve işinizi büyütün.</p>
                    </div>
                    <div class="advantage-card">
                        <div class="icon">🛡️</div>
                        <h3>Gizlilik ve Güvenlik</h3>
                        <p>Şirket direktör bilgilerinizi koruyan adres hizmetleri ile kişisel gizliliğinizi sağlayın.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- SÜREÇ BÖLÜMÜ -->
        <section id="process">
            <div class="container">
                <h2>4 Adımda <span class="gradient-text">Kolay Kurulum</span> Süreci</h2>
                <div class="process-wrapper">
                    <div class="process-line"></div>
                    <div class="process-step">
                        <div class="step-number">1</div>
                        <h3>Paket Seçimi</h3>
                        <p>İhtiyaçlarınıza en uygun başlangıç paketini seçerek ilk adımı atın.</p>
                    </div>
                    <div class="process-step">
                        <div class="step-number">2</div>
                        <h3>Bilgi Formu</h3>
                        <p>Gerekli şirket ve ortak bilgilerini güvenli online formumuz üzerinden doldurun.</p>
                    </div>
                    <div class="process-step">
                        <div class="step-number">3</div>
                        <h3>Onay & Kurulum</h3>
                        <p>Ekibimiz başvurunuzu inceler, doğrular ve şirket kurulum işlemlerinizi başlatır.</p>
                    </div>
                    <div class="process-step">
                        <div class="step-number">4</div>
                        <h3>Belgeler Teslim</h3>
                        <p>Şirketinizin tüm resmi belgeleri dijital olarak size güvenli bir şekilde iletilir.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- PAKETLER BÖLÜMÜ -->
        <section id="packages">
            <div class="container">
                <h2>Size Özel <span class="gradient-text">Fiyat Paketlerimiz</span></h2>
                <div class="packages-grid">
                    <div class="package-card">
                        <h3>Starter</h3>
                        <div class="price"><span class="currency">£</span>399</div>
                        <p>Tek başına hızlı bir başlangıç için.</p>
                        <ul>
                            <li><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>İngiltere'de Ltd. Şirket Kurulumu</li>
                            <li><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>Dijital Kurulum Belgeleri</li>
                            <li><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>Companies House Kaydı</li>
                            <li><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>E-posta Desteği</li>
                        </ul>
                        <a href="#contact" class="cta-button">Başvur</a>
                    </div>
                    <div class="package-card premium">
                        <h3>Growth + Address</h3>
                        <div class="price"><span class="currency">£</span>649</div>
                        <p>En popüler seçim, adres hizmeti dahil.</p>
                        <ul>
                            <li><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>Tüm Starter özellikleri</li>
                            <li><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg><strong>Prestijli Londra Sanal Ofis Adresi (1 Yıl)</strong></li>
                            <li><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg><strong>Yasal Posta Taraması ve İletimi</strong></li>
                            <li><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>Wise Business Banka Hesabı Desteği</li>
                        </ul>
                        <a href="#contact" class="cta-button">Hemen Başla</a>
                    </div>
                    <div class="package-card">
                        <h3>Premium</h3>
                        <div class="price"><span class="currency">£</span>899</div>
                        <p>Her şey dahil, tam kapsamlı hizmet.</p>
                         <ul>
                            <li><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>Tüm Growth + Address özellikleri</li>
                            <li><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg><strong>Confirmation Statement Hazırlama</strong></li>
                            <li><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>Öncelikli Telefon & E-posta Desteği</li>
                             <li><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>1 Saat Danışmanlık</li>
                        </ul>
                        <a href="#contact" class="cta-button">Başvur</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- İLETİŞİM BÖLÜMÜ -->
        <section id="contact">
            <div class="container">
                <h2>Aklınıza Takılan Bir Soru mu Var? <br><span class="gradient-text">Bize Ulaşın</span></h2>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>#contact" method="post" class="contact-form">
                    <?php if ($form_message): ?>
                        <div class="form-message <?php echo $form_message_type; ?>">
                            <?php echo $form_message; ?>
                        </div>
                    <?php endif; ?>
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Adınız Soyadınız" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="E-posta Adresiniz" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="subject" placeholder="Konu" required>
                    </div>
                    <div class="form-group">
                        <textarea name="message" placeholder="Mesajınız" required></textarea>
                    </div>
                    <button type="submit" class="cta-button" style="width: 100%; border: none; cursor: pointer;">Mesajı Gönder</button>
                </form>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <p>&copy; <?php echo date("Y"); ?> UK Company Services. Tüm Hakları Saklıdır.</p>
        </div>
    </footer>

</body>
</html>
