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
    // array_is_list PHP 8.1 ister; eski XAMPP sürümlerinde de çalışsın diye elle kontrol edilir.
    if (!is_array($veri) || array_values($veri) !== $veri) {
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

// ---------- Görevler ----------

const ONCELIKLER = ['dusuk' => 'Düşük', 'orta' => 'Orta', 'yuksek' => 'Yüksek'];
const DURUMLAR = ['bekliyor' => 'Bekliyor', 'yapiliyor' => 'Yapılıyor', 'tamamlandi' => 'Tamamlandı'];

// Formdan gelen görevi kontrol eder: [görev, hata mesajları] döndürür.
function gorev_dogrula(array $girdi): array
{
    $gorev = [
        'baslik' => metin_al($girdi, 'baslik'),
        'son_tarih' => metin_al($girdi, 'son_tarih'),
        'oncelik' => metin_al($girdi, 'oncelik'),
        'durum' => metin_al($girdi, 'durum'),
    ];
    $hatalar = [];

    if ($gorev['baslik'] === '') {
        $hatalar[] = 'Başlık boş bırakılamaz.';
    } elseif (!mb_check_encoding($gorev['baslik'], 'UTF-8') || mb_strlen($gorev['baslik'], 'UTF-8') > 100) {
        $hatalar[] = 'Başlık en çok 100 karakter olabilir ve geçerli metin içermelidir.';
    }

    // 2026-02-30 gibi tarihleri PHP 2 Mart'a çevirir; geri yazıp karşılaştırınca yakalanır.
    $tarih = DateTime::createFromFormat('Y-m-d', $gorev['son_tarih']);
    if ($tarih === false || $tarih->format('Y-m-d') !== $gorev['son_tarih']) {
        $hatalar[] = 'Son tarih için geçerli bir tarih seçin.';
    }
    if (!isset(ONCELIKLER[$gorev['oncelik']])) {
        $hatalar[] = 'Öncelik listeden seçilmelidir.';
    }
    if (!isset(DURUMLAR[$gorev['durum']])) {
        $hatalar[] = 'Durum listeden seçilmelidir.';
    }
    return [$gorev, $hatalar];
}

// Kimliği verilen görevin listedeki yerini bulur.
function gorev_yeri(array $gorevler, string $id): int
{
    foreach ($gorevler as $yer => $gorev) {
        if ($gorev['id'] === $id) {
            return $yer;
        }
    }
    throw new RuntimeException('Görev bulunamadı. Silinmiş olabilir.');
}

// Hatalı gönderilen form bilgisini, formda yeniden göstermek için verir.
function eski_form_al(): ?array
{
    $form = $_SESSION['eski_form'] ?? null;
    unset($_SESSION['eski_form']);
    return $form;
}

// <select> içindeki seçenekleri yazar.
function secenekler(array $liste, string $secili): string
{
    $html = '';
    foreach ($liste as $deger => $ad) {
        $html .= '<option value="' . e($deger) . '"' . ($deger === $secili ? ' selected' : '') . '>' . e($ad) . '</option>';
    }
    return $html;
}
