# Görev Listem

İnternet Programcılığı II dersi için hazırlanmış, kullanıcı girişi olan bir PHP görev listesi. Görevler son tarih, öncelik ve durum bilgisiyle JSON dosyasında kalıcı olarak saklanır.

## Çalışan özellikler

- Görev ekleme, listeleme, güncelleme ve silme
- Hashlenmiş parolayla giriş, oturum kontrolü ve çıkış
- PHP tarafında alan kontrolü; başarı, hata ve boş liste mesajları
- Durum filtresi, sıralama, açık ve koyu tema
- Telefon ekranına uyum

## Çalıştırma

Framework veya veritabanı kurulumu gerekmez. PHP 8.1 veya üstü yeterlidir.

### XAMPP

1. Depoyu indirin (**Code → Download ZIP**) ve zip dosyasını açın.
2. Klasörün adını `gorev-listesi` yapın ve `C:\xampp\htdocs\` içine taşıyın. `index.php` dosyası `C:\xampp\htdocs\gorev-listesi\index.php` konumunda olmalıdır.
3. XAMPP Control Panel'de **Apache**'yi başlatın. MySQL gerekmez.
4. Tarayıcıda <http://localhost/gorev-listesi/> adresini açın. Apache 80 dışında bir port kullanıyorsa adrese ekleyin, örneğin `http://localhost:8080/gorev-listesi/`.

### MAMP

Klasörü `MAMP/htdocs/` içine koyun, sunucuyu başlatın ve <http://localhost:8888/gorev-listesi/> adresini açın. macOS'ta kayıt yapılamazsa `data` klasörüne yazma izni verin.

GitHub Pages PHP çalıştırmadığı için uygulama yalnızca yerel sunucuda açılır.

## Deneme hesabı

Yalnızca bu projeye aittir.

| Kullanıcı adı | Parola |
|---|---|
| `demo` | `Gorev2026!` |

## Veriler

| Dosya | İçerik |
|---|---|
| `data/gorevler.json` | Görevler: `id`, `baslik`, `son_tarih`, `oncelik`, `durum` |
| `data/kullanicilar.json` | Kullanıcı adı ve `password_hash` ile oluşturulmuş parola hashi |

`data/.htaccess` bu klasöre tarayıcıdan erişimi kapatır. Dosya bozulursa uygulama hata gösterir ve üzerine yazmaz.

## localStorage

| Anahtar | Saklanan tercih |
|---|---|
| `tema` | Açık veya koyu tema |
| `filtre` | Gösterilen durum |
| `siralama` | Son tarih, öncelik veya başlık |

Tercihler sayfa açılırken okunup uygulanır. Parola ve oturum bilgisi burada saklanmaz.

## Dosyalar

| Dosya | Görevi |
|---|---|
| `index.php` | Görev listesi ve ekleme formu |
| `duzenle.php` | Düzenleme formu |
| `islem.php` | Ekleme, güncelleme ve silme |
| `giris.php`, `cikis.php` | Giriş ve çıkış |
| `fonksiyonlar.php` | JSON, oturum ve doğrulama işlevleri |
| `tercihler.js` | Tema, filtre ve sıralama |
| `stil.css` | Görünüm |

## Bilinen eksikler

- Üyelik ekranı ve parola değiştirme yoktur.
- Bütün görevler tek listededir; kullanıcıya göre ayrılmaz.
- `data` klasörünün koruması Apache'ye bağlıdır. PHP'nin yerleşik sunucusu (`php -S`) `.htaccess` dosyasını uygulamaz.
