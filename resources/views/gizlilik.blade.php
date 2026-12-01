<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gizlilik | Lab Portal</title>
    <link href="/assets/bootstrap-5.3.2/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN">
    <style>
        .belge { max-width: 760px; }
        .belge h2 { font-size: 1.15rem; margin-top: 2rem; }
        .belge h3 { font-size: 1rem; margin-top: 1.25rem; }
    </style>
</head>
<body class="bg-body-tertiary">

<nav class="navbar navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">Lab Portal</a>
    </div>
</nav>

<main class="container belge bg-white shadow-sm rounded my-4 p-4 p-md-5">
    <h1 class="h3 fw-bold">Gizlilik ve Aydınlatma Metni</h1>
    <p class="text-muted small mb-0">Son güncelleme: Aralık 2026</p>

    <p class="alert alert-warning mt-4 mb-0">
        Lab Portal bir portföy projesidir ve tanıtım amacıyla yayındadır. Sistemdeki tüm hasta ve tahlil
        verileri kurgusaldır; demo salt okunur olduğu için siteye veri girilemez.
    </p>

    <p class="mt-4">
        Bu metin, 6698 sayılı Kişisel Verilerin Korunması Kanunu (KVKK) 10. maddesi uyarınca hazırlanan
        aydınlatma metnidir. Bu sitede hangi kişisel verilerin, neden ve nasıl işlendiğini ve haklarınızı anlatır.
    </p>

    <h2>Veri sorumlusu</h2>
    <p>
        Ali Özel (aliozel.dev). Sorularınız ve başvurularınız için:
        {{-- Adres kaynakta ters çevrilmiş durur, yalnızca düğmeye basılınca gösterilir --}}
        <button type="button" class="btn btn-link p-0 align-baseline" id="revealEmail" data-r="ved.lezoila@olleh">e-posta adresini göster</button>
    </p>

    <h2>Hangi verileri işliyoruz?</h2>

    <h3>Sonuç sorgulayan ziyaretçiler</h3>
    <p>
        Sorgu için girdiğiniz barkod, sorgunun sonucu (başarılı, başarısız ya da kilitli) ve sorgu zamanı kaydedilir.
        T.C. Kimlik Numarasının son 4 hanesi yalnızca eşleşmeyi doğrulamak için kullanılır, kaydedilmez.
        <strong>IP adresiniz ve tarayıcı bilginiz kaydedilmez.</strong> Ad, telefon ya da e-posta istenmez.
    </p>

    <h3>Personel hesapları</h3>
    <p>
        Personel girişi için ad, e-posta adresi ve şifre kullanılır. Şifre düz metin olarak değil, geri çevrilemeyen
        bir özet (bcrypt) olarak saklanır. Girişler ve kayıtlar üzerinde yapılan işlemler (ekleme, görüntüleme,
        yazdırma vb.) kimin yaptığıyla birlikte kaydedilir. Demoda personel hesapları yalnızca geliştiriciye aittir.
    </p>

    <h3>Güvenlik amacıyla geçici olarak</h3>
    <p>
        Kötüye kullanımı önlemek için (aşırı istek, deneme yanılma) istek sayacı IP adresini kullanır. Sayaçta IP'nin
        kendisi değil, uygulama anahtarıyla şifrelenmiş bir özeti tutulur ve bir dakika içinde sıfırlanır.
        IP adresi hiçbir kayıtta saklanmaz.
    </p>

    <h3>Çerezler</h3>
    <p>
        Site çerez kullanmaz. Personel giriş yaptığında oturum anahtarı tarayıcının yerel depolamasında tutulur,
        8 saat sonra geçersiz olur ve çıkış yapılınca silinir.
    </p>

    <h2>Neden işliyoruz ve hukuki sebebi</h2>
    <p>
        Sorgu ve erişim kayıtları, istek sınırı ve barkod kilidi hizmetin güvenliği ve kötüye kullanımın önlenmesi
        içindir: KVKK md. 5/2-f, temel hak ve özgürlüklerinize zarar vermemek kaydıyla meşru menfaat.
        Verileriniz pazarlama, reklam ya da profilleme için kullanılmaz ve satılmaz.
    </p>

    <h2>Nasıl topluyoruz?</h2>
    <p>Sorgu formu ve personel paneli üzerinden, elektronik ortamda.</p>

    <h2>Kimlere aktarılıyor?</h2>
    <p>Sitenin çalışması için aşağıdaki altyapı sağlayıcıları kullanılır. Bu sağlayıcıların sunucuları yurt dışındadır:</p>
    <ul>
        <li><strong>Vercel</strong>: uygulamanın barındırılması (Frankfurt bölgesi).</li>
        <li><strong>Neon</strong>: veritabanı (Frankfurt, Almanya).</li>
    </ul>
    <p>
        Sayfa yazı tipi ya da kütüphane için başka bir siteden dosya yüklemez; tüm dosyalar bu siteden gelir.
        Kanunen zorunlu haller dışında verileriniz başka hiç kimseyle paylaşılmaz.
    </p>

    <h2>Ne kadar süre saklıyoruz?</h2>
    <ul>
        <li>Sorgu ve erişim kayıtları 1 yıl sonra otomatik olarak silinir.</li>
        <li>Personel hesapları ve işlem kayıtları sistem çalıştığı sürece saklanır.</li>
    </ul>

    <h2>Haklarınız</h2>
    <p>KVKK 11. madde uyarınca şu haklara sahipsiniz:</p>
    <ul>
        <li>Kişisel verilerinizin işlenip işlenmediğini öğrenme, işlendiyse buna ilişkin bilgi isteme,</li>
        <li>İşlenme amacını ve amacına uygun kullanılıp kullanılmadığını öğrenme,</li>
        <li>Yurt içinde veya yurt dışında aktarıldığı üçüncü kişileri bilme,</li>
        <li>Eksik veya yanlış işlenmişse düzeltilmesini isteme,</li>
        <li>KVKK 7. maddedeki şartlar çerçevesinde silinmesini veya yok edilmesini isteme,</li>
        <li>Düzeltme ve silme işlemlerinin, verilerin aktarıldığı üçüncü kişilere bildirilmesini isteme,</li>
        <li>Münhasıran otomatik sistemlerle analiz edilmesi sonucu aleyhinize bir sonucun ortaya çıkmasına itiraz etme,</li>
        <li>Kanuna aykırı işleme nedeniyle zarara uğramanız halinde zararın giderilmesini talep etme.</li>
    </ul>

    <h2>Başvuru</h2>
    <p class="mb-0">
        Haklarınızla ilgili başvurularınızı yukarıdaki e-posta adresine iletebilirsiniz. Başvurular en geç
        30 gün içinde ücretsiz olarak sonuçlandırılır. Başvurunuzun reddedilmesi, cevabı yetersiz bulmanız ya da
        süresinde cevap verilmemesi halinde Kişisel Verileri Koruma Kurulu'na şikâyette bulunabilirsiniz.
    </p>
</main>

<footer class="container text-center small text-muted py-3 mb-2">
    <a href="/" class="link-secondary">Lab Portal</a> &middot; Ali Özel
</footer>

<script>
    // E-posta adresi yalnızca düğmeye basılınca oluşturulur ve gösterilir
    document.getElementById('revealEmail').addEventListener('click', function () {
        var address = this.getAttribute('data-r').split('').reverse().join('');
        var link = document.createElement('a');
        link.href = 'mai' + 'lto:' + address;
        link.textContent = address;
        this.replaceWith(link);
    });
</script>
</body>
</html>
