<?php
require 'fonksiyonlar.php';
giris_zorunlu();

$form = eski_form_al() ?? ['baslik' => '', 'son_tarih' => '', 'oncelik' => 'orta'];
$mesaj = mesaj_al();
$gorevler = null; // null: dosya okunamadı, []: henüz görev yok

try {
    $gorevler = json_oku(GOREV_DOSYASI);
} catch (RuntimeException $sorun) {
    $mesaj = ['tur' => 'hata', 'metin' => $sorun->getMessage()];
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Görev Listem</title>
    <link rel="stylesheet" href="stil.css">
    <script src="tercihler.js"></script>
</head>
<body>
    <header class="ust">
        <h1>Görev Listem</h1>
        <div class="ust-islemler">
            <button type="button" id="tema-dugmesi" class="ikincil">Koyu tema</button>
            <a href="cikis.php">Çıkış</a>
        </div>
    </header>

    <main>
        <?php if ($mesaj): ?>
            <p class="mesaj mesaj-<?= e($mesaj['tur']) ?>" role="alert"><?= e($mesaj['metin']) ?></p>
        <?php endif; ?>

        <form method="post" action="islem.php" class="ekle-formu">
            <input type="hidden" name="islem" value="ekle">
            <label class="genis">Başlık
                <input type="text" name="baslik" value="<?= e($form['baslik']) ?>" maxlength="100" required>
            </label>
            <label>Son tarih
                <input type="date" name="son_tarih" value="<?= e($form['son_tarih']) ?>" required>
            </label>
            <label>Öncelik
                <select name="oncelik"><?= secenekler(ONCELIKLER, $form['oncelik']) ?></select>
            </label>
            <button type="submit">Görev ekle</button>
        </form>

        <?php if ($gorevler === []): ?>
            <p class="bos">Henüz kayıt eklenmedi. İlk görevinizi yukarıdan ekleyin.</p>
        <?php elseif ($gorevler !== null): ?>
            <div class="secimler">
                <label>Göster
                    <select id="filtre"><?= secenekler(['tumu' => 'Tümü'] + DURUMLAR, 'tumu') ?></select>
                </label>
                <label>Sırala
                    <select id="siralama">
                        <option value="tarih">Son tarih</option>
                        <option value="oncelik">Öncelik</option>
                        <option value="baslik">Başlık</option>
                    </select>
                </label>
            </div>
            <p class="bos" id="sonuc-yok" hidden>Uygun kayıt bulunamadı.</p>
            <table id="gorev-tablosu">
                <thead>
                    <tr><th>Başlık</th><th>Son tarih</th><th>Öncelik</th><th>Durum</th><th>İşlemler</th></tr>
                </thead>
                <tbody>
                <?php foreach ($gorevler as $gorev): ?>
                    <tr class="gorev" data-durum="<?= e($gorev['durum']) ?>" data-oncelik="<?= e($gorev['oncelik']) ?>"
                        data-tarih="<?= e($gorev['son_tarih']) ?>" data-baslik="<?= e($gorev['baslik']) ?>">
                        <td class="baslik"><?= e($gorev['baslik']) ?></td>
                        <td><?= e(date('d.m.Y', strtotime($gorev['son_tarih']))) ?></td>
                        <td><span class="oncelik"><?= e(ONCELIKLER[$gorev['oncelik']]) ?></span></td>
                        <td><?= e(DURUMLAR[$gorev['durum']]) ?></td>
                        <td class="islemler">
                            <a href="duzenle.php?id=<?= e($gorev['id']) ?>">Düzenle</a>
                            <form method="post" action="islem.php" class="sil-formu">
                                <input type="hidden" name="islem" value="sil">
                                <input type="hidden" name="id" value="<?= e($gorev['id']) ?>">
                                <button type="submit" class="sil">Sil</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>
