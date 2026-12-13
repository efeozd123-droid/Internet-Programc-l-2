<?php
// Ekleme, güncelleme ve silme formları buraya gönderilir.
require 'fonksiyonlar.php';
giris_zorunlu();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    yonlendir('index.php');
}

$islem = metin_al($_POST, 'islem');
$id = metin_al($_POST, 'id');
$donus = 'index.php';

try {
    if ($islem === 'ekle' || $islem === 'guncelle') {
        $girdi = $_POST;
        if ($islem === 'ekle') {
            $girdi['durum'] = 'bekliyor'; // Yeni görev her zaman bekliyor olarak başlar.
        } else {
            $donus = 'duzenle.php?id=' . urlencode($id);
        }

        [$gorev, $hatalar] = gorev_dogrula($girdi);
        $_SESSION['eski_form'] = $gorev; // İşlem başarılı olursa aşağıda silinir.
        if ($hatalar !== []) {
            throw new RuntimeException(implode(' ', $hatalar));
        }

        json_guncelle(GOREV_DOSYASI, function (array $gorevler) use ($islem, $id, $gorev): array {
            if ($islem === 'ekle') {
                $gorevler[] = ['id' => bin2hex(random_bytes(8))] + $gorev;
            } else {
                $gorevler[gorev_yeri($gorevler, $id)] = ['id' => $id] + $gorev;
            }
            return $gorevler;
        });
        unset($_SESSION['eski_form']);
        mesaj_koy('basari', $islem === 'ekle' ? 'Görev eklendi.' : 'Görev güncellendi.');
        $donus = 'index.php';
    } elseif ($islem === 'sil') {
        json_guncelle(GOREV_DOSYASI, function (array $gorevler) use ($id): array {
            array_splice($gorevler, gorev_yeri($gorevler, $id), 1);
            return $gorevler;
        });
        mesaj_koy('basari', 'Görev silindi.');
    } else {
        throw new RuntimeException('Geçersiz işlem.');
    }
} catch (RuntimeException $sorun) {
    mesaj_koy('hata', $sorun->getMessage());
}

yonlendir($donus);
