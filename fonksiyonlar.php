<?php
// Bütün sayfaların kullandığı ortak işlevler.

const GOREV_DOSYASI = __DIR__ . '/data/gorevler.json';
const KULLANICI_DOSYASI = __DIR__ . '/data/kullanicilar.json';

session_name('gorev_listesi');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

// ---------- JSON dosyaları ----------

// JSON metnini diziye çevirir. Metin bozuksa boş liste döndürmez, hata verir.
function json_coz($metin): array
{
    $veri = json_decode((string) $metin, true);
    if (!is_array($veri) || !array_is_list($veri)) {
        throw new RuntimeException('Veri dosyası okunamadı veya bozuk. Mevcut veriler değiştirilmedi.');
    }
    return $veri;
}

function json_oku(string $dosya): array
{
    $dosya_kolu = @fopen($dosya, 'r');
    if ($dosya_kolu === false) {
        throw new RuntimeException('Veri dosyası okunamadı.');
    }
    flock($dosya_kolu, LOCK_SH);
    $metin = stream_get_contents($dosya_kolu);
    fclose($dosya_kolu);
    return json_coz($metin);
}

// Dosyayı kilitler, okur, $degistir işlevine verir ve dönen listeyi yazar.
// Okuma veya değiştirme sırasında hata olursa yazma satırlarına hiç gelinmez.
function json_guncelle(string $dosya, callable $degistir): void
{
    $dosya_kolu = @fopen($dosya, 'r+');
    if ($dosya_kolu === false) {
        throw new RuntimeException('Veri dosyası açılamadı.');
    }
    try {
        flock($dosya_kolu, LOCK_EX);
        $liste = $degistir(json_coz(stream_get_contents($dosya_kolu)));
        $metin = json_encode($liste, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if ($metin === false) {
            throw new RuntimeException('Veri kaydedilemedi.');
        }
        rewind($dosya_kolu);
        ftruncate($dosya_kolu, 0);
        fwrite($dosya_kolu, $metin);
    } finally {
        fclose($dosya_kolu); // Kilidi de bırakır.
    }
}

// ---------- Oturum ve mesajlar ----------

function yonlendir(string $adres): void
{
    header('Location: ' . $adres);
    exit;
}

// Giriş yapılmamışsa sayfanın geri kalanını çalıştırmaz.
function giris_zorunlu(): void
{
    if (!isset($_SESSION['kullanici_adi'])) {
        yonlendir('giris.php');
    }
}

// Mesaj oturumda bekler, yönlendirmeden sonra bir kez gösterilir.
function mesaj_koy(string $tur, string $metin): void
{
    $_SESSION['mesaj'] = ['tur' => $tur, 'metin' => $metin];
}

function mesaj_al(): ?array
{
    $mesaj = $_SESSION['mesaj'] ?? null;
    unset($_SESSION['mesaj']);
    return $mesaj;
}

// ---------- Girdi ve çıktı ----------

// Formdan gelen alanı metin olarak alır. Alan yoksa veya metin değilse '' döner.
function metin_al(array $girdi, string $alan): string
{
    $deger = $girdi[$alan] ?? '';
    return is_string($deger) ? trim($deger) : '';
}

// Veriyi HTML içine güvenle yazmak için özel karakterleri dönüştürür.
function e(string $metin): string
{
    return htmlspecialchars($metin, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
