# Lab Portal

Laboratuvar tahlil sonuçlarının kaydedildiği ve hastaların kendi sonuçlarını
sorgulayabildiği tek sayfalık web uygulaması. Laravel 13 ve PostgreSQL ile
geliştirilmiştir.

Sağlık verisi KVKK kapsamında özel nitelikli kişisel veri olduğu için proje,
veri güvenliği öncelikli tasarlanmıştır. Ayrıntılar
[Güvenlik ve KVKK](#güvenlik-ve-kvkk) bölümündedir.

> **Not:** Proje bir süre `lab.aliozel.dev` adresinde canlı demo olarak
> yayında kaldı; artık yayında değildir. Uygulamanın görünümü
> [Ekran Görüntüleri](#ekran-görüntüleri) bölümündedir ve proje
> [Kurulum](#kurulum) adımlarıyla yerelde çalıştırılabilir.
> Demo verisindeki tüm hasta ve tahlil kayıtları kurgusaldır. Yerelde demo verisi
> yüklendikten sonra örnek sorgu: barkod `BARKOD-2026-001`, T.C. son 4 hane `8951`.

## Özellikler

- **Hasta sorgulama**: Hasta, barkod numarası ve T.C. Kimlik Numarasının son
  4 hanesiyle yalnızca kendi sonucuna ulaşır. Sonuçta ad maskeli gösterilir.
- **Laborant paneli**: Tahlil sonucu ekleme, düzenleme, arama ve sayfalama.
- **Maskeli ad gösterimi**: Listelerde hasta adları `A*** Y***` biçimindedir;
  tam ad yalnızca personel tarafından, tek tek ve loglanarak açılır.
- **Yönetici yetkileri**: Kayıt silme, çöp kutusu ve sistem işlem logları
  yalnızca `admin` rolündeki kullanıcılara açıktır.
- **Çöp kutusu**: Silinen kayıtlar kalıcı olarak kaybolmaz, geri yüklenebilir.
- **Resmî belge çıktısı**: Tahlil sonucu yazdırılabilir/PDF olarak kaydedilebilir.
- **İşlem logları**: Ekleme, güncelleme, silme, geri yükleme, ad görüntüleme
  ve yazdırma işlemleri kullanıcı bilgisiyle birlikte kaydedilir.
- **Salt okunur demo**: Herkese açık bir demoda kayıt eklemek, düzenlemek ve
  silmek sunucuda kapatılabilir; böylece kimse demoya gerçek veri yazamaz.

Sorgulama ekranı, personel girişi ve yönetim paneli tek bir sayfada
(`/`) toplanmıştır; bölümler arası geçişte sayfa yenilenmez.

## Ekran Görüntüleri

**Hasta sorgulama**: Barkod ve T.C. Kimlik Numarasının son 4 hanesiyle
sonuç sorgulanır. Hasta adı maskeli gösterilir (`A*** Y***`); başkasının
barkodunu tahmin eden biri tam ada ulaşamaz. Üstteki şerit, demo
sistemindeki verilerin kurgusal olduğunu belirtir.

![Hasta sorgulama ekranı](docs/screenshots/01-hasta-sorgulama.png)

**Yönetim paneli**: İstatistikler, arama, sayfalama ve kayıt işlemleri.
Hasta adları varsayılan olarak maskelidir; göz düğmesi tam adı yalnızca o
satırda açar ve her açılış loglanır. Tam ad sayfaya baştan gömülmez, yetki
kontrolü yapan bir uç noktadan tek tek istenir. Silme, çöp kutusu ve sistem
logları yalnızca yönetici rolüne açıktır.

![Yönetim paneli](docs/screenshots/02-yonetim-paneli.png)

<table>
  <tr>
    <td width="50%" valign="top">
      <b>Demo modunda T.C. doğrulaması</b><br>
      Gerçek bir kişiye ait olabilecek numara reddedilir; yalnızca son hanesi
      tek olan test numaraları kabul edilir.<br><br>
      <img src="docs/screenshots/03-tc-dogrulama.png" alt="Demo modunda T.C. Kimlik Numarası doğrulaması">
    </td>
    <td width="50%" valign="top">
      <b>Sistem işlem logları</b><br>
      Ekleme, güncelleme, silme, geri yükleme, ad görüntüleme ve yazdırma
      işlemleri, işlemi yapan kullanıcıyla birlikte kaydedilir. Loglarda
      hasta adı yalnızca maskeli yer alır.<br><br>
      <img src="docs/screenshots/04-sistem-loglari.png" alt="Sistem işlem logları">
    </td>
  </tr>
</table>

**Test belgesi**: Demo sisteminden alınan çıktılar başlıkta ve filigranla
"TEST BELGESİ" olarak işaretlenir, "elektronik imzalıdır" ibaresi kaldırılır.

<img src="docs/screenshots/05-test-belgesi.png" alt="TEST BELGESİ filigranlı yazdırma çıktısı" width="600">

## Güvenlik ve KVKK

### Demo modu: gerçek kişilere ait veri işlenmez

Herkese açık demo kurulumu `DEMO_MODE=true` ile çalışır. Bu modda:

- **Gerçek olabilecek T.C. Kimlik Numaraları sisteme girilemez.** Geçerli bir
  T.C. Kimlik Numarasının son hanesi, doğrulama algoritması gereği **her zaman
  çifttir**. Demo modunda yalnızca algoritmanın ilk 10 hane kurallarını
  sağlayan ama son hanesi doğru değerin bir fazlası (yani **tek**) olan test
  numaraları kabul edilir. Bu numaraların hiçbiri matematiksel olarak gerçek
  bir kişiye ait olamaz. Gerçek olabilecek bir numara girilirse kayıt
  reddedilir. Kural sunucuda ve tarayıcıda aynı şekilde uygulanır.
- **Tüm demo verileri kurgusaldır.** Hasta adları, barkodlar ve tahlil
  sonuçları uydurmadır; arayüzün üstünde bunu belirten kalıcı bir uyarı şeridi
  bulunur.
- **Yazdırılan belgeler "TEST BELGESİ" olarak işaretlenir.** Başlıkta ve her
  sayfada çapraz filigranla belirtilir, "elektronik imzalıdır" ibaresi
  kaldırılır; demo çıktısı resmî bir belge sanılamaz.

Gerçek bir kurumda kullanılacaksa `DEMO_MODE` kapatılır; doğrulama gerçek
T.C. Kimlik Numaralarını kabul eden standart kurala döner.

### Salt okunur demo

Herkese açık bir demo ayrıca **salt okunur** çalıştırılabilir
(`DEMO_READONLY=true`); canlı demo bu ayarla yayındaydı. Bu modda personel ya da
yönetici olarak giriş yapılsa bile kayıt eklenemez,
düzenlenemez, silinemez ve çöp kutusundan geri yüklenemez; böylece kimse
demoya gerçek bir hasta adı ya da tahlil sonucu yazamaz. Bu dört istek
sunucuda `BlockWritesInReadonlyDemo` ara katmanıyla, denetleyiciye hiç
ulaşmadan 403 ile reddedilir. Arayüzdeki ilgili düğmeler devre dışı görünür
ve uyarı şeridinde "Demo salt okunurdur." yazar; ama asıl koruma sunucudadır.

Hasta sorgulama, giriş/çıkış, listeleme, istatistikler, tam adı gösterme,
sistem ve erişim logları ile yazdırma çalışmaya devam eder. Uygulamanın kendi
kayıtları (giriş token'ı, işlem ve erişim logları) yazılmaya devam eder.

`DEMO_READONLY`, `DEMO_MODE`'dan bağımsızdır ve varsayılan olarak kapalıdır.
Yerelde denemek için `.env` dosyasında `DEMO_READONLY=true` yapılır ve
sunucu yeniden başlatılır; kapatmak için değer `false` yapılır.

> **Not:** Gerçek hasta verisiyle çalışacak bir kurulumda KVKK'nın özel
> nitelikli veri ve yurt dışına aktarım hükümleri ayrıca değerlendirilmelidir.
> Canlı demo, verinin yurt dışındaki bulut sağlayıcılarda (Vercel, Neon)
> tutulduğu bir mimariyle yayındaydı; bu yüzden yalnızca kurgusal veriyle çalıştı.

### Erişim kayıtları

Özel nitelikli verilere erişim kayıt altına alınır ve yalnızca yönetici
tarafından "Erişim Logları" ekranında görüntülenebilir:

| Olay | Kaydedilen |
|---|---|
| Hasta sorgusu | Sonuç (başarılı / başarısız / kilitli), sorgulanan barkod, zaman |
| Personel girişi | Sonuç, hesap (deneme gerçek bir hesaba yapıldıysa), zaman |
| Kayıt görüntüleme | Tam T.C. Kimlik Numarasını gören personel, kaydın barkodu, zaman |

KVKK'nın veri minimizasyonu ilkesi gereği **T.C. Kimlik Numarası ve son 4
hanesi hiçbir koşulda kaydedilmez.** Başarısız girişlerde yazılan e-posta
adresi de saklanmaz. Kayıtlar **1 yıl** sonra otomatik olarak silinir
(`php artisan model:prune` ile elle de temizlenebilir).

**IP adresi ve tarayıcı bilgisi hiçbir yerde saklanmaz.** Erişim
loglarında bu alanlar yoktur. Uygulama PHP oturumu da kullanmaz, bu yüzden
Laravel'in ziyaretçi başına IP yazan oturum tablosu boş kalır. İstek
sınırlama sayacı ziyaretçileri ayırt etmek için IP'yi kullanır, ama önbelleğe
yalnızca uygulama anahtarıyla HMAC'lenmiş hâli yazılır ve sayaç bir dakikada
sıfırlanır. (Barındırma sağlayıcılarının kendi altyapı logları uygulamanın
dışındadır.)
Sorgu ekranında ziyaretçi, hangi bilgilerinin ne süreyle tutulduğu konusunda
bilgilendirilir.

### Aydınlatma metni ve üçüncü taraflar

KVKK 10. madde uyarınca hazırlanan aydınlatma metni `/gizlilik` adresindedir
(sayfanın alt bilgisinden bağlantı verilir). Veri sorumlusunu, işlenen verileri,
hukuki sebebi, saklama sürelerini, yurt dışındaki altyapı sağlayıcılarını
(Vercel, Neon) ve KVKK 11. madde kapsamındaki hakları açıklar.

Ziyaretçinin IP adresini gören üçüncü tarafları azaltmak için arayüz
kütüphaneleri (Bootstrap 5.3.2, jQuery 3.7.1) CDN'den değil, uygulamanın kendi
sunucusundan (`public/assets/`) yüklenir. Dosyalar resmî bütünlük özetleriyle
(SRI) doğrulanmıştır ve sayfalarda `integrity` özniteliğiyle kontrol edilir;
sayfalar başka hiçbir siteden dosya yüklemez.

### Uygulama güvenliği


- **T.C. Kimlik Numarası doğrulaması**: Hem sunucuda
  (`app/Rules/TurkishIdentityNumber.php`) hem tarayıcıda aynı algoritma çalışır:
  11 hane, yalnızca rakam, ilk hane sıfır olamaz ve iki basamak doğrulama
  kuralı sağlanmalıdır. Bu kuralın doğal sonucu olarak geçerli bir numara
  daima çift rakamla biter.
- **Kimlik numarası sızdırılmaz**: `Patient` modelinde varsayılan olarak
  gizlidir; yalnızca yetkili belge uç noktasında görünür kılınır. Herkese açık
  sorgulama yanıtında hiçbir koşulda yer almaz.
- **İstek sınırlama**: Giriş ve hasta sorgulama uç noktalarında IP başına
  dakikalık istek limiti vardır. Vercel'de istekler bir aracı üzerinden
  geldiği için ziyaretçinin gerçek IP'si Vercel'in yazdığı `X-Forwarded-For`
  başlığından okunur; aksi halde tüm ziyaretçiler aynı sayacı paylaşırdı.
  Hasta sorgusu ve personel girişinin sayaçları ayrıdır; hatalı sorgular
  personelin girişini engellemez.
- **Barkod başına kilit**: Aynı barkoda 1 saat içinde 5 hatalı sorgudan sonra
  o barkod kilitlenir; çok sayıda IP kullanan bir saldırgan da durdurulur.
  Kilit var olmayan barkodlar için de aynı şekilde işler, böylece kilit mesajı
  bir barkodun var olup olmadığını ele vermez.
- **Tahmin edilemeyen barkodlar**: Yeni kayıtların barkodu kullanıcıdan
  alınmaz; kriptografik olarak güvenli rastgelelikle üretilir
  (`LP-` + 8 karakter, yaklaşık 10¹² ihtimal).
- **Token tabanlı kimlik doğrulama**: Laravel Sanctum. Token'lar 8 saat sonra
  geçersiz olur; çıkış yapıldığında sunucu tarafında da iptal edilir.
- **Varsayılan şifre yok**: Başlangıç kullanıcılarının şifreleri yalnızca
  ortam değişkenlerinden okunur. Değer eksik ya da 12 karakterden kısaysa
  kurulum hata verip durur.
- **XSS koruması**: Veritabanından gelen tüm metinler arayüze basılmadan önce
  kaçışlanır; hasta adı gibi alanlar ayrıca sunucuda biçim doğrulamasından geçer.

## Kurulum

Gereksinimler: PHP 8.2+, Composer, PostgreSQL, Node.js

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

`.env` dosyasındaki veritabanı bilgilerini ve `SEED_*` şifrelerini (en az 12
karakter) doldurun,
ardından:

```bash
php artisan migrate --seed
php artisan serve
```

Uygulama `http://localhost:8000` adresinde çalışır.

Demo modunda (`DEMO_MODE=true`) kurgusal hasta ve tahlil verilerini yüklemek
için:

```bash
php artisan db:seed --class=DemoDataSeeder
```

Eski sistem loglarında açık yazılmış hasta adlarını maskelemek için (önce
önizleme gösterir, `--uygula` olmadan veritabanına yazmaz):

```bash
php artisan loglar:ad-maskele
php artisan loglar:ad-maskele --uygula
```

## Testler

```bash
./vendor/bin/pest
```

Testler şunları kapsar: kimlik numarası doğrulama algoritması ve demo kuralı,
yetkilendirme (yönetici, laborant, yetkisiz kullanıcı), herkese açık
sorgulamanın veri sızdırmaması, maskeli ad gösterimi ve tam ad açmanın
loglanması, barkod kilidi ve istek sınırları, erişim loglarında IP ve kimlik
numarası tutulmaması, salt okunur demoda yazma isteklerinin reddedilmesi ve
iletişim adresinin sayfa kaynağında açık yazılmaması.

Depo herkese açık olduğu için testlerde gerçek kurala göre geçerli hiçbir
T.C. Kimlik Numarası sabit olarak yazılmaz. Gerçek kuralı ölçen testler
numarayı her çalıştırmada rastgele üretir (`tests/Pest.php`); diğer testler ve
demo verisi yalnızca gerçek bir kişiye ait olamayacak demo numaralarını kullanır.

## Dağıtım (Vercel)

Uygulama Vercel'in ücretsiz Hobby planında, topluluk PHP runtime'ı
(`vercel-php`) ile çalışacak şekilde hazırlanmıştır; canlı demo bu yöntemle yayındaydı.
Gerekli dosyalar depoda hazırdır: `vercel.json`, `api/index.php`, `.vercelignore`.

Vercel sunucusuz (serverless) çalıştığı için iki kısıt vardır:

1. **Dosya sistemi salt-okunurdur.** `api/index.php`, Laravel'in önbellek, log
   ve derlenmiş görünüm dizinlerini `/tmp` altına yönlendirir. `/tmp` kalıcı
   değildir, bu yüzden veritabanı mutlaka harici olmalıdır (SQLite kullanılamaz).
2. **Her istek ayrı bir örnekte çalışabilir.** Oturum ve önbellek `file`
   sürücüsüyle çalışmaz. Özellikle giriş denemesi sınırlaması önbelleğe
   dayandığı için `CACHE_STORE=database` olmalıdır; `array` seçilirse sınırlama
   her istekte sıfırlanır ve işlevsiz kalır.

### Adımlar

1. Ücretsiz bir PostgreSQL veritabanı oluşturun (ör. Neon). Bağlantı bilgilerini alın.
2. Depoyu GitHub'a gönderin ve Vercel'de "Import Project" ile bağlayın.
3. Vercel proje ayarlarında aşağıdaki ortam değişkenlerini tanımlayın.
4. Veritabanı tablolarını ve başlangıç hesaplarını yerelden oluşturun (Vercel
   build sırasında migration çalıştırılmaz, çünkü birden fazla örnek aynı anda
   başlayabilir). Bunun için git'e girmeyen geçici bir env dosyasına
   (ör. `.env.uzak`) veritabanı bilgilerini, `DEMO_MODE=true` ve `SEED_*`
   değerlerini yazın, komutları `APP_ENV=uzak` ile çalıştırın ve iş bitince
   dosyayı silin:

```bash
APP_ENV=uzak php artisan migrate --force
APP_ENV=uzak php artisan db:seed --class=DemoDataSeeder --force
```

   `DemoDataSeeder` önce yönetici ve laborant hesaplarını, sonra kurgusal
   verileri oluşturur. Demo verisi istenmiyorsa yalnızca
   `php artisan db:seed --force` çalıştırılır.

### Vercel ortam değişkenleri

| Değişken | Değer |
|---|---|
| `APP_KEY` | `php artisan key:generate --show` çıktısı |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | Vercel'in verdiği adres |
| `DB_CONNECTION` | `pgsql` |
| `DB_HOST` / `DB_PORT` / `DB_DATABASE` / `DB_USERNAME` / `DB_PASSWORD` | Veritabanı sağlayıcısından |
| `CACHE_STORE` | `database` |
| `SESSION_DRIVER` | `cookie` |
| `QUEUE_CONNECTION` | `sync` |
| `LOG_CHANNEL` | `stderr` |
| `DEMO_MODE` | `true` (herkese açık demo için) |
| `DEMO_READONLY` | `true` (herkese açık demoda kayıt eklemeyi, düzenlemeyi ve silmeyi kapatır) |

`SEED_*` değişkenleri Vercel'e **eklenmez**. Yalnızca hesapları oluşturan
seeder'ı okur ve seeder 4. adımdaki gibi yerelden çalıştırılır; hesap
şifrelerinin barındırma ortamında durmasına gerek yoktur.

`APP_DEBUG` değerinin `false` kaldığından emin olun; aksi halde hata sayfaları
veritabanı bilgilerini açığa çıkarır.

## Proje Yapısı

```
app/Console/Commands/       Tek seferlik bakım komutu (eski loglarda adları maskeleme)
app/Http/Controllers/Api/   API denetleyicileri (kimlik doğrulama, tahlil sonuçları)
app/Http/Middleware/        Yönetici ve personel yetki kontrolü, salt okunur demo
app/Models/                 Patient, TestResult, SystemLog, AccessLog, User
app/Rules/                  T.C. Kimlik Numarası doğrulama kuralı
database/seeders/           Başlangıç hesapları ve kurgusal demo verisi
resources/views/portal.blade.php   Tek sayfalık arayüz
resources/views/print.blade.php    Yazdırılabilir sonuç belgesi
resources/views/gizlilik.blade.php KVKK aydınlatma metni
public/assets/                Bootstrap ve jQuery (CDN yerine kendi sunucudan)
routes/api.php              API rotaları
routes/web.php              Sayfa rotaları
tests/                      Pest testleri
```

## İletişim

Sorular ve geri bildirim için GitHub üzerinden issue açılabilir.

Uygulamanın alt bilgisinde **İletişim** ve **Gizlilik** bağlantıları vardır;
veri sorumlusu bilgileri Gizlilik sayfasındadır. E-posta adresi, spam toplayan
botlara karşı sayfa kaynağında açık yazılmaz; bağlantıya tıklandığında
tarayıcıda oluşturulur.
