<?php
require 'fonksiyonlar.php';
giris_zorunlu();

$id = metin_al($_GET, 'id');
$eski_form = eski_form_al();

try {
    $gorevler = json_oku(GOREV_DOSYASI);
    $gorev = $gorevler[gorev_yeri($gorevler, $id)];
} catch (RuntimeException $sorun) {
    mesaj_koy('hata', $sorun->getMessage());
    yonlendir('index.php');
}

$form = $eski_form ?? $gorev;
$mesaj = mesaj_al();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Görevi düzenle | Görev Listem</title>
    <link rel="stylesheet" href="stil.css">
    <script src="tercihler.js"></script>
</head>
<body class="giris-sayfasi">
    <main class="kart">
        <h1>Görevi düzenle</h1>
        <?php if ($mesaj): ?>
            <p class="mesaj mesaj-<?= e($mesaj['tur']) ?>" role="alert"><?= e($mesaj['metin']) ?></p>
        <?php endif; ?>
        <form method="post" action="islem.php" class="dikey-form">
            <input type="hidden" name="islem" value="guncelle">
            <input type="hidden" name="id" value="<?= e($id) ?>">
            <label>Başlık
                <input type="text" name="baslik" value="<?= e($form['baslik']) ?>" maxlength="100" required>
            </label>
            <label>Son tarih
                <input type="date" name="son_tarih" value="<?= e($form['son_tarih']) ?>" required>
            </label>
            <label>Öncelik
                <select name="oncelik"><?= secenekler(ONCELIKLER, $form['oncelik']) ?></select>
            </label>
            <label>Durum
                <select name="durum"><?= secenekler(DURUMLAR, $form['durum']) ?></select>
            </label>
            <button type="submit">Değişiklikleri kaydet</button>
            <a href="index.php">Vazgeç</a>
        </form>
    </main>
</body>
</html>
