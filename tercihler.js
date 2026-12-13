// Tema, filtre ve sıralama tercihleri localStorage'da saklanır.

// Saklı değer yoksa veya geçersizse varsayılanı döndürür.
function tercihOku(anahtar, gecerliler, varsayilan) {
    const deger = localStorage.getItem(anahtar);
    return gecerliler.includes(deger) ? deger : varsayilan;
}

// Tema, sayfa çizilmeden önce uygulanır; böylece açılışta renk değişimi görünmez.
let tema = tercihOku('tema', ['acik', 'koyu'], 'acik');
document.documentElement.dataset.tema = tema;

document.addEventListener('DOMContentLoaded', function () {
    const temaDugmesi = document.getElementById('tema-dugmesi');
    if (temaDugmesi) {
        const dugmeyiYaz = function () {
            temaDugmesi.textContent = tema === 'koyu' ? 'Açık tema' : 'Koyu tema';
        };
        dugmeyiYaz();
        temaDugmesi.addEventListener('click', function () {
            tema = tema === 'koyu' ? 'acik' : 'koyu';
            localStorage.setItem('tema', tema);
            document.documentElement.dataset.tema = tema;
            dugmeyiYaz();
        });
    }

    document.querySelectorAll('.sil-formu').forEach(function (form) {
        form.addEventListener('submit', function (olay) {
            if (!confirm('Bu görev silinsin mi?')) {
                olay.preventDefault();
            }
        });
    });

    const tablo = document.getElementById('gorev-tablosu');
    if (!tablo) {
        return; // Liste boşsa filtre ve sıralama yoktur.
    }

    const filtre = document.getElementById('filtre');
    const siralama = document.getElementById('siralama');
    const sonucYok = document.getElementById('sonuc-yok');
    const govde = tablo.querySelector('tbody');
    const oncelikSirasi = { yuksek: 0, orta: 1, dusuk: 2 };

    function karsilastir(a, b) {
        if (siralama.value === 'baslik') {
            return a.dataset.baslik.localeCompare(b.dataset.baslik, 'tr');
        }
        if (siralama.value === 'oncelik') {
            return oncelikSirasi[a.dataset.oncelik] - oncelikSirasi[b.dataset.oncelik];
        }
        return a.dataset.tarih.localeCompare(b.dataset.tarih);
    }

    function listeyiUygula() {
        const satirlar = Array.from(govde.querySelectorAll('.gorev'));
        let gorunen = 0;
        satirlar.sort(karsilastir).forEach(function (satir) {
            satir.hidden = filtre.value !== 'tumu' && satir.dataset.durum !== filtre.value;
            if (!satir.hidden) {
                gorunen++;
            }
            govde.appendChild(satir); // Satırı yeni sırasına taşır.
        });
        tablo.hidden = gorunen === 0;
        sonucYok.hidden = gorunen > 0;
    }

    filtre.value = tercihOku('filtre', ['tumu', 'bekliyor', 'yapiliyor', 'tamamlandi'], 'tumu');
    siralama.value = tercihOku('siralama', ['tarih', 'oncelik', 'baslik'], 'tarih');
    listeyiUygula();

    filtre.addEventListener('change', function () {
        localStorage.setItem('filtre', filtre.value);
        listeyiUygula();
    });
    siralama.addEventListener('change', function () {
        localStorage.setItem('siralama', siralama.value);
        listeyiUygula();
    });
});
