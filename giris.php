<?php
require 'fonksiyonlar.php';

if (isset($_SESSION['kullanici_adi'])) {
    yonlendir('index.php');
}

$hata = '';
$kullanici_adi = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kullanici_adi = metin_al($_POST, 'kullanici_adi');
    $parola = $_POST['parola'] ?? '';

    if ($kullanici_adi === '' || !is_string($parola) || $parola === '') {
        $hata = 'Kullanıcı adı ve parola alanlarını doldurun.';
    } else {
        try {
            foreach (json_oku(KULLANICI_DOSYASI) as $kullanici) {
                if ($kullanici['kullanici_adi'] === $kullanici_adi
                    && password_verify($parola, $kullanici['parola_hash'])) {
                    session_regenerate_id(true); // Girişten sonra yeni oturum kimliği
                    $_SESSION['kullanici_adi'] = $kullanici_adi;
                    yonlendir('index.php');
                }
            }
            $hata = 'Kullanıcı adı veya parola hatalı.';
        } catch (RuntimeException $sorun) {
            $hata = $sorun->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Giriş | Görev Listem</title>
    <link rel="stylesheet" href="stil.css">
    <script src="tercihler.js"></script>
</head>
<body class="giris-sayfasi">
    <main class="kart">
        <h1>Görev Listem</h1>
        <p class="aciklama">Görevlerinizi görmek için giriş yapın.</p>
        <?php if ($hata !== ''): ?>
            <p class="mesaj mesaj-hata" role="alert"><?= e($hata) ?></p>
        <?php endif; ?>
        <form method="post" action="giris.php" class="dikey-form">
            <label>Kullanıcı adı
                <input type="text" name="kullanici_adi" value="<?= e($kullanici_adi) ?>" autocomplete="username" required>
            </label>
            <label>Parola
                <input type="password" name="parola" autocomplete="current-password" required>
            </label>
            <button type="submit">Giriş yap</button>
        </form>
    </main>
</body>
</html>
