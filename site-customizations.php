<?php
/**
 * Plugin Name: CapaOrtodonti - Site Customizations
 * Description: Site-wide CSS/PHP customizations under version control.
 * Version: 1.0.0
 * Author: Serdar Erkesen
 */

if (!defined('ABSPATH')) exit;

add_action('wp_enqueue_scripts', function () {
    $css_path = plugin_dir_path(__FILE__) . 'assets/css/site-custom.css';
    $css_url  = plugin_dir_url(__FILE__) . 'assets/css/site-custom.css';
    if (file_exists($css_path)) {
        wp_enqueue_style('capa-site-custom', $css_url, array(), filemtime($css_path));
    }
}, 999);

add_action('wp_footer', function () {
    if (is_admin()) {
        return;
    }
    echo '<a href="/online-randevu/" class="capa-randevu-fab" aria-label="Online Randevu Al"><svg class="capa-fab-ico" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg><span class="capa-fab-label"><span>Online</span><span>Randevu</span></span></a>';
});

/**
 * Mobil menu davranisi (Smartmenus):
 * - collapsibleBehavior=link: yaziya tiklama sayfaya gider,
 *   sagdaki ok alt menuyu acar/kapatir.
 * - Menu bosluguna tiklama acik alt menuleri kapatir.
 */
add_action('wp_footer', function () {
    if (is_admin()) return;
    ?>
<script>
(function(){
  function ensureLinkMode(){
    if (!window.jQuery || !jQuery.fn || !jQuery.fn.smartmenus) return;
    jQuery('.elementor-location-header ul.elementor-nav-menu').each(function(){
      var sm = jQuery(this).data('smartmenus');
      if (sm && sm.opts) sm.opts.collapsibleBehavior = 'link';
    });
  }
  document.addEventListener('click', function(e){
    ensureLinkMode();
    var t = e.target;
    if (!t || !t.closest) return;
    var nav = t.closest('nav.elementor-nav-menu--dropdown');
    if (nav && !t.closest('a')) {
      if (window.jQuery && jQuery.fn && jQuery.fn.smartmenus) {
        jQuery(nav).find('ul.elementor-nav-menu').each(function(){
          var sm = jQuery(this).data('smartmenus');
          if (sm) { try { sm.menuHideAll(); } catch(err){} }
        });
      }
    }
  }, true);
  window.addEventListener('load', ensureLinkMode);
})();
</script>
    <?php
});

add_filter('the_content', function ($content) {
    if (is_admin() || is_feed()) return $content;
    if (is_singular('post') && is_main_query() && in_the_loop()) {
        $cta = '<div class="capa-post-cta"><h3>G&#252;l&#252;&#351;&#252;n&#252;z i&#231;in ilk ad&#305;m&#305; at&#305;n</h3><p>&#304;lk muayenenizde hekimlerimiz sizi birlikte de&#287;erlendirsin, size &#246;zel tedavi plan&#305;n&#305;z&#305; beraber olu&#351;tural&#305;m.</p><div class="cpc-btns"><a class="cpc-btn cpc-o" href="/online-randevu/">Online Randevu Al</a><a class="cpc-btn cpc-w" href="https://wa.me/905548319411" target="_blank" rel="noopener">WhatsApp</a></div></div>';
        return $content . $cta;
    }
    return $content;
}, 20);

add_action('wp_head', function () {
    if (is_singular('post') && has_post_thumbnail()) {
        $u = esc_url(get_the_post_thumbnail_url(get_the_ID(), 'large'));
        echo '<style id="capa-post-hero">body.single-post .elementor-widget-icon-box > .elementor-widget-container{background-image:linear-gradient(120deg,rgba(23,86,170,.93),rgba(16,66,124,.86) 55%,rgba(12,52,99,.82)),url(' . $u . ') !important;background-size:cover !important;background-position:center !important}</style>';
    }
}, 100);

/* capa-dentist-schema: Dentist (LocalBusiness) JSON-LD - lokal SEO. Yalniz ana sayfada. GBP ile hizali NAP. */
/* 2 Ara 2026 (capa-yerel-seo): sema artik ana sayfa + iletisim (5107) sayfasinda.
   Eklenen: areaServed, knowsAbout (tedavi adlari), employee (hekim Person referanslari).
   Hekimler YALNIZ adla — unvan / uzmanlik alani BILINCLI olarak semaya yazilmiyor (Serdar kararı). */
function capa_hekimler() {
    return array(
        'dr-dt-semra-can-erkesen'     => 'Semra Can Erkesen',
        'dt-ozgur-yildiz'             => 'Özgür Yıldız',
        'dr-dt-muhammet-furkan-ozden' => 'Muhammet Furkan Özden',
        'dr-kubra-bozaci'             => 'Kübra Bozacı',
        'dt-sahra-yildirimer'         => 'Sahra Yıldırımer',
    );
}
add_action('wp_head', function () {
    if (!is_front_page() && !is_page(5107)) return;
    $calisanlar = array();
    foreach (capa_hekimler() as $slug => $ad) {
        $u = 'https://capaortodonti.com/' . $slug . '/';
        $calisanlar[] = array('@type' => 'Person', '@id' => $u . '#person', 'name' => $ad, 'url' => $u);
    }
    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'Dentist',
        '@id' => 'https://capaortodonti.com/#dentist',
        'name' => 'Özel Çapa Ortodonti Diş Polikliniği',
        'alternateName' => 'Çapa Ortodonti',
        'url' => 'https://capaortodonti.com/',
        'logo' => 'https://capaortodonti.com/wp-content/uploads/capa-logo-schema-600-v2.png',
        'image' => 'https://capaortodonti.com/wp-content/uploads/ortodonti.jpg',
        'telephone' => '+902125872424',
        'email' => 'info@capaortodonti.com',
        'address' => array(
            '@type' => 'PostalAddress',
            'streetAddress' => 'Şehremini Mh. Deniz Abdal Camii Sk. No: 23/A',
            'postalCode' => '34104',
            'addressLocality' => 'Fatih',
            'addressRegion' => 'İstanbul',
            'addressCountry' => 'TR',
        ),
        'hasMap' => 'https://maps.google.com/?cid=8021667602538020695',
        'geo' => array('@type' => 'GeoCoordinates', 'latitude' => 41.0144148, 'longitude' => 28.9320824),
        'openingHoursSpecification' => array(
            array('@type' => 'OpeningHoursSpecification', 'dayOfWeek' => array('Monday','Tuesday','Wednesday','Thursday','Friday'), 'opens' => '09:30', 'closes' => '19:00'),
            array('@type' => 'OpeningHoursSpecification', 'dayOfWeek' => 'Saturday', 'opens' => '09:30', 'closes' => '18:00'),
        ),
        'sameAs' => array(
            'https://www.facebook.com/capaortodonti',
            'https://www.instagram.com/capaortodonti/',
            'https://twitter.com/capaortodonti',
        ),
        'areaServed' => array(
            array('@type' => 'AdministrativeArea', 'name' => 'Fatih'),
            array('@type' => 'City', 'name' => 'İstanbul'),
        ),
        'knowsAbout' => array('Ortodonti', 'Diş teli', 'Şeffaf plak', 'İmplant tedavisi', 'Protez tedavisi', 'Kanal tedavisi', 'Diş eti tedavisi', 'Çocuk diş hekimliği', 'Gülüş tasarımı', 'Diş beyazlatma'),
        'employee' => $calisanlar,
    );
    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "
";
}, 99);

/* capa-hekim-schema (2 Ara 2026): hekim sayfalarinda Person JSON-LD — hekimi klinige (worksFor) baglar.
   Yalniz ad + sayfa + klinik. Unvan / uzmanlik YOK (Serdar kararı). */
add_action('wp_head', function () {
    if (!is_page()) return;
    $obj = get_queried_object();
    if (!$obj || empty($obj->post_name)) return;
    $h = capa_hekimler();
    if (!isset($h[$obj->post_name])) return;
    $u = 'https://capaortodonti.com/' . $obj->post_name . '/';
    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        '@id' => $u . '#person',
        'name' => $h[$obj->post_name],
        'url' => $u,
        'worksFor' => array(
            '@type' => 'Dentist',
            '@id' => 'https://capaortodonti.com/#dentist',
            'name' => 'Özel Çapa Ortodonti Diş Polikliniği',
            'url' => 'https://capaortodonti.com/',
        ),
    );
    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}, 99);

/* capa-faq-system: Tek kaynak FAQ - gorunur SSS (the_content) + FAQPage schema (wp_head). Gorunur metin ile schema birebir ayni. */
if (!function_exists('capa_faqs')) {
    function capa_faqs() {
        return array(
            /* 23 Eki 2026 — mevzuat (RG 12.11.2025 m.5/1-m): fiyat/maliyet sorulari cikarildi
               (8062: 3 soru + 1 cumle; 7024, 4836, 4204, 4857: birer soru). Gorunur SSS postlarda
               Elementor HTML blogunda — orada da ayni sorular silindi. */
            8062 => array(
                array('Diş teli tedavisi ne kadar sürer?', 'Vakanın zorluğuna göre değişmekle birlikte tedavi çoğunlukla 12–24 ay arasında sürer.'),
                array('Diş teli için hangi bölüme gidilir?', 'Diş teli tedavisi ortodonti bölümüne aittir; tedaviyi ortodonti uzmanı (ortodontist) planlar ve yürütür.'),
                array('Devlet hastanelerinde diş teli takılıyor mu?', 'Bazı devlet hastanelerinde ortodonti bölümleri bulunur; sıra süreleri ve yaş kriterleri değişkendir. Özel klinikte randevu esnekliği ve tedavi süreci farklı işler.'),
            ),
            7024 => array(
                array('Şeffaf plak gerçekten görünmez mi?', 'Yakın mesafede fark edilebilir ancak sosyal mesafede neredeyse görünmezdir; bu yüzden özellikle yetişkinler tarafından tercih edilir.'),
                array('Şeffaf plak günde kaç saat takılmalı?', 'Etkili bir tedavi için günde yaklaşık 20-22 saat takılması önerilir; yemek ve diş fırçalama sırasında çıkarılır.'),
                array('Şeffaf plak tedavisi ne kadar sürer?', 'Vakanın zorluğuna göre değişmekle birlikte çoğunlukla 6-18 ay arasındadır.'),
                array('Her ortodontik sorun şeffaf plakla çözülür mü?', 'Hayır. Karmaşık iskeletsel vakalarda braket veya kombine tedavi gerekebilir; uygunluk muayenede değerlendirilir.'),
                array('Şeffaf plak konuşmayı etkiler mi?', 'İlk günlerde kısa bir alışma süreci olabilir, ardından konuşma normale döner.'),
            ),
            4836 => array(
                array('Bonding nedir?', 'Bonding, diş yüzeyine kompozit reçine uygulanarak dişin şekil, renk veya boşluk gibi estetik sorunlarının giderildiği bir uygulamadır.'),
                array('Bonding ile dolgu arasındaki fark nedir?', 'Dolgu genellikle çürük tedavisi amacıyla yapılır; bonding ise estetik amaçlı diş şekillendirme ve renk düzeltme işlemidir.'),
                array('Bonding kaç yıl dayanır?', 'Ağız bakımına ve beslenme alışkanlıklarına bağlı olarak genellikle birkaç yıl kullanılabilir; renklenme veya kırılma durumunda yenilenebilir.'),
                array('Bonding işlemi rahat mıdır?', 'Çoğu vakada diş kesimi gerektirmediği için genellikle rahat bir işlemdir ve tek seansta tamamlanabilir.'),
                array('Bonding hangi durumlarda uygulanır?', 'Diş arası boşluk, kırık veya çatlak diş, renk ve şekil bozuklukları ile kısa görünen dişlerde tercih edilebilir.'),
            ),
            // --- Tedavi SAYFALARI (gece paketi, 18 Tem 2026) ---
            4204 => array( // implant-tedavisi
                array('İmplant tedavisi nedir?', 'İmplant, eksik dişlerin yerine çene kemiğine yerleştirilen titanyum vida üzerine protez diş uygulanmasıdır; komşu dişlere zarar vermeden kalıcı bir çözüm sunar.'),
                array('İmplant tedavisi kaç seansta tamamlanır?', 'Genellikle implantın yerleştirilmesi tek seansta yapılır; kemikle kaynaşma süreci (osseointegrasyon) genellikle 3-6 ay sürer ve ardından kalıcı protez takılır.'),
                array('İmplant sırasında ağrı olur mu?', 'İşlem lokal anestezi altında yapılır; çoğu hasta işlem sırasında ağrı hissetmez, sonrasındaki hafif hassasiyet hekimin önerdiği yöntemlerle kontrol edilir.'),
                array('Kemik yetersizse implant yapılabilir mi?', 'Kemik hacmi yetersiz olduğunda greft (kemik tozu) veya sinüs yükseltme gibi ek işlemlerle implant çoğu vakada mümkün olur; uygunluk muayene ve görüntülemeyle belirlenir.'),
            ),
            3607 => array( // ortodonti
                array('Ortodonti tedavisi hangi yaşta başlamalı?', 'İlk ortodontik kontrol için ideal yaş 7 civarıdır; tedavi ihtiyacı ve zamanlaması hekim tarafından çocuğun gelişimine göre planlanır. Yetişkinlerde ise yaş sınırı yoktur.'),
                array('Diş teli mi şeffaf plak mı daha iyi?', 'İkisi de etkilidir; seçim vakanın karmaşıklığına, yaşam tarzına ve estetik beklentiye göre yapılır. Muayenede her iki seçeneğin size uygunluğu değerlendirilir.'),
                array('Ortodonti tedavisi ne kadar sürer?', 'Vakaya göre değişmekle birlikte çoğu tedavi 6-24 ay aralığında tamamlanır; düzenli kontrollere gelmek süreyi kısaltır.'),
                array('Tedavi bittikten sonra dişler bozulur mu?', 'Tedavi sonrası pekiştirme (retainer) kullanımı önerilir; düzenli kullanıldığında dişlerin eski konumuna dönmesi büyük ölçüde engellenir.'),
                array('Ortodonti tedavisi sırasında ağrı olur mu?', 'Tel takıldıktan veya aktivasyondan sonraki ilk günlerde hafif baskı hissi normaldir; kısa sürede geçer ve günlük yaşamı engellemez.'),
            ),
            4846 => array( // kanal-tedavisi-endodonti
                array('Kanal tedavisi nedir, neden yapılır?', 'Dişin içindeki iltihaplı veya hasar görmüş sinir dokusunun temizlenip kanalların doldurulmasıdır; dişi çekilmekten kurtarmanın en etkili yoludur.'),
                array('Kanal tedavisi ağrılı mıdır?', 'Lokal anestezi altında yapıldığı için işlem sırasında ağrı hissedilmez; tedavi genellikle var olan diş ağrısını ortadan kaldırır.'),
                array('Kanal tedavisi kaç seans sürer?', 'Çoğu vaka tek seansta biter; iltihabın yoğun olduğu durumlarda 2-3 seans gerekebilir.'),
                array('Kanal tedavili diş ne kadar dayanır?', 'Doğru restorasyon ve iyi ağız bakımıyla kanal tedavili dişler uzun yıllar sorunsuz kullanılabilir.'),
                array('Kanal tedavisinden sonra nelere dikkat etmeliyim?', 'Kalıcı dolgu/kaplama tamamlanana kadar o bölgeyle sert gıda çiğnememek ve hekimin önerdiği kontrollere gelmek önemlidir.'),
            ),
            4857 => array( // gulus-tasarimi
                array('Gülüş tasarımı nedir?', 'Diş rengi, şekli, diş eti seviyesi ve yüz hatları birlikte değerlendirilerek kişiye özel estetik ve fonksiyonel bir gülüş planlanmasıdır.'),
                array('Gülüş tasarımında hangi işlemler uygulanır?', 'İhtiyaca göre beyazlatma, bonding, laminate/zirkonyum kaplama, diş eti düzenlemesi ve ortodontik düzeltmeler kombinlenebilir.'),
                array('Gülüş tasarımı kaç seans sürer?', 'Kapsama göre değişir; yalnız beyazlatma ve bonding içeren planlar birkaç seansta, kaplama içeren kapsamlı planlar birkaç haftada tamamlanabilir.'),
                array('Sonuç doğal görünür mü?', 'Amaç yüz hatlarınıza uyumlu, doğal bir görünümdür; tasarım aşamasında dijital önizleme ve prova ile birlikte karar verilir.'),
            ),
            5635 => array( // cocuk-dis-hekimligi-pedodonti-istanbul
                array('Çocuğumu ilk kez ne zaman diş hekimine getirmeliyim?', 'İlk diş sürdükten sonra, en geç 1 yaş civarında ilk kontrol önerilir; erken tanışma çocuğun diş hekimi korkusu geliştirmesini önler.'),
                array('Süt dişleri nasılsa dökülecek, tedavi gerekli mi?', 'Gereklidir; süt dişlerindeki çürükler ağrıya, iltihaba ve kalıcı dişlerin yer/dizilim sorunlarına yol açabilir.'),
                array('Fissür örtücü ve flor uygulaması nedir?', 'Fissür örtücü azı dişlerinin girintilerini kapatarak, flor ise mineyi güçlendirerek çürüğü önleyen koruyucu uygulamalardır; ağrısızdır ve dakikalar içinde biter.'),
                array('Çocuğum diş hekiminden korkuyor, ne yapmalıyım?', 'Pedodonti yaklaşımımız çocuğun güvenini kazanmaya dayanır; kısa tanışma seansları ve oyunlaştırılmış anlatımla çoğu çocuk tedaviyi rahat tamamlar.'),
                array('Çocuklarda ortodontik kontrol ne zaman yapılmalı?', '7 yaş civarında ilk ortodontik değerlendirme önerilir; erken tespit edilen sorunlar daha basit yöntemlerle çözülebilir.'),
            ),
            4209 => array( // dis-beyazlatma-yontemleri
                array('Diş beyazlatma dişlere zarar verir mi?', 'Hekim kontrolünde uygulanan beyazlatma güvenlidir; mineye kalıcı zarar vermez. Geçici hassasiyet olabilir ve kısa sürede geçer.'),
                array('Beyazlatma etkisi ne kadar kalıcıdır?', 'Beslenme ve bakım alışkanlıklarına göre ortalama 6 ay-2 yıl sürer; kahve, çay ve sigara süreyi kısaltır.'),
                array('Ofis tipi ve ev tipi beyazlatma farkı nedir?', 'Ofis tipi klinikte tek seansta yapılır; ev tipinde kişiye özel plakla evde birkaç hafta uygulanır. İhtiyaca göre ikisi kombinlenebilir.'),
                array('Herkese beyazlatma yapılabilir mi?', 'Çürük ve diş eti sorunları önce tedavi edilmelidir; kaplama ve dolgular beyazlamaz. Uygunluk muayenede değerlendirilir.'),
                array('Beyazlatma sonrası nelere dikkat etmeliyim?', 'İlk 48 saat renkli içecek ve gıdalardan kaçınmak, düzenli fırçalama ve hekim kontrolleri sonucun kalıcılığını artırır.'),
            ),
            8886 => array( // protez-tedavisi
                array('Hangi protez türleri uygulanıyor?', 'Sabit protezler (kuron-köprü, implant üstü) ile hareketli protezler (total, bölümlü, hassas tutuculu) kliniğimizde uygulanmaktadır.'),
                array('İmplant üstü protez ile klasik protez farkı nedir?', 'İmplant üstü protezler çene kemiğine sabitlenen implantlardan destek alır; tutuculuğu ve çiğneme konforu klasik hareketli protezlere göre daha yüksektir.'),
                array('Protez yapımı kaç seans sürer?', 'Ölçü, prova ve teslim aşamalarıyla genellikle birkaç seansta tamamlanır; implant üstü protezlerde implant iyileşme süresi eklenir.'),
                array('Proteze alışmak ne kadar sürer?', 'İlk günlerde konuşma ve çiğnemede yadırgama normaldir; çoğu hasta birkaç hafta içinde tam uyum sağlar.'),
                array('Protez bakımı nasıl yapılır?', 'Hareketli protezler her gün özel fırça ile temizlenmeli, gece çıkarılmalı; sabit protezlerde diş ipi ve arayüz fırçası kullanımı önemlidir.'),
            ),
            8969 => array( // periodontoloji-dis-eti-tedavisi
                array('Diş eti kanaması neden olur?', 'En sık nedeni plak birikimine bağlı diş eti iltihabıdır (gingivitis); erken dönemde profesyonel temizlik ve doğru fırçalama ile geri döndürülebilir.'),
                array('Periodontitis nedir, neden önemlidir?', 'Tedavi edilmeyen diş eti iltihabının kemiğe ilerlemiş halidir; diş kaybının önde gelen nedenlerindendir ve erken tedaviyle durdurulabilir.'),
                array('Diş taşı temizliği dişlere zarar verir mi?', 'Vermez; diş taşları mineye değil üzerine yapışmıştır. Düzenli temizlik diş eti sağlığını korur, önerilen aralık genellikle 6 aydır.'),
                array('Diş eti çekilmesi tedavi edilebilir mi?', 'İlerlemesi durdurulabilir; uygun vakalarda diş eti operasyonlarıyla çekilen bölgeler kapatılabilir. Değerlendirme muayenede yapılır.'),
                array('Pembe estetik nedir?', 'Gülüşte diş etlerinin seviye, renk ve simetrisinin düzenlenmesidir; gülüş tasarımının önemli bir parçasıdır.'),
            ),
        );
    }
}
add_filter('the_content', function ($content) {
    if (!is_singular(array('post', 'page'))) return $content;
    $id = get_the_ID();
    $only = array(4204, 3607, 4846, 4857, 5635, 4209, 8886, 8969); // gorunur SSS yalniz tedavi sayfalarinda (postlarda SSS bloklarin icinde)
    if (!in_array($id, $only, true)) return $content;
    static $done = array();
    if (isset($done[$id])) return $content;
    $faqs = capa_faqs();
    if (empty($faqs[$id])) return $content;
    $done[$id] = true;
    $html = '<section class="capa-faq"><h2>Sık Sorulan Sorular</h2>';
    foreach ($faqs[$id] as $qa) {
        $html .= '<h3>' . esc_html($qa[0]) . '</h3><p>' . esc_html($qa[1]) . '</p>';
    }
    $html .= '</section>';
    return $content . $html;
}, 12);
add_action('wp_head', function () {
    if (!is_singular(array('post', 'page'))) return;
    $id = get_the_ID();
    $faqs = capa_faqs();
    if (empty($faqs[$id])) return;
    $items = array();
    foreach ($faqs[$id] as $qa) {
        $items[] = array('@type' => 'Question', 'name' => $qa[0], 'acceptedAnswer' => array('@type' => 'Answer', 'text' => $qa[1]));
    }
    $schema = array('@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $items);
    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
}, 99);

// H1 hijyeni: protez (8886) + periodontoloji (8969) — blok kendi hero H1'ini
// veriyor; Hello temasinin entry-title basligini kapat (cift H1'i kaldirir).
add_filter('hello_elementor_page_title', function ($show) {
    if (is_page(array(8886, 8969))) {
        return false;
    }
    return $show;
});


/* capa-randevu-meta: 8830 online-randevu meta (edit ekrani fatal oldugu icin Yoast filtresiyle) — 18 Tem 2026 */
add_filter('wpseo_metadesc', function ($desc) {
    if (is_page(8830)) {
        /* 28 Tem 2026: bu sayfaya dusen aramalarin cogu "çapa diş randevu" ailesi —
           randevu niyetli ama bir kismi Çapa Dis Fakultesi'ni ariyor. Ozel klinik
           oldugumuzu net soylemek hem dogru hem de tiklama kalitesini yukseltiyor. */
        /* 4 Agu 2026: 'ozel' kelimesi cumlenin ortasindaydi, Google'in gosterdigi
           ilk satirda gozden kaciyordu. One alindi — fakulte karisikligini kesmek icin. */
        return 'Özel diş kliniği — Fatih Şehremini. Gün ve saati seçip 1 dakikada online randevu alın veya (0212) 587 24 24\'ü arayın. Ortodonti ve genel diş tedavileri.';
    }
    return $desc;
});
add_filter('wpseo_title', function ($title) {
    if (is_page(8830)) {
        /* 4 Agu 2026: gelen randevularin bir kismi Istanbul Universitesi Capa
           Dis Fakultesi sanip randevu aliyor ve teyit aramasinda iptal ediyordu.
           Basliktaki ayirt edici kelime OZEL — kurumla karismayi baslikta kesiyoruz. */
        return 'Online Randevu Al | Özel Çapa Ortodonti Ağız ve Diş Sağlığı Kliniği';
    }
    return $title;
});


/* capa-yerel-seo-meta (2 Ara 2026): tedavi sayfasi title/meta TEK KAYNAK burasi.
   Yoast kutusundaki deger ezilir — degisiklik burada yapilir.
   Neden: 10 tedavi sayfasinin 8'inde basliklarda konum yoktu; yerel aramalarda
   (Fatih / Capa) sayfa ile konum arasindaki bag kurulmuyordu. Mevzuat: fiyat,
   ustunluk, garanti ifadesi yok (beyazlatma basligindaki "Fiyatlari 2026" 30 Tem
   kararıyla korunuyor). */
function capa_yerel_seo_harita() {
    static $h = null;
    if ($h !== null) return $h;
    $h = array(
        'implant-tedavisi' => array('İmplant Tedavisi Fatih, İstanbul | Çapa Ortodonti', 'Fatih Çapa\'daki kliniğimizde implant tedavisi: muayene, planlama ve iyileşme süreci. Şehremini\'deyiz, online randevu ile gün ve saatinizi seçin.'),
        'protez-tedavisi' => array('Protez Tedavisi Fatih, İstanbul | Çapa Ortodonti', 'Fatih Çapa\'da sabit ve hareketli protez seçenekleri, tedavi süreci ve bakım. Şehremini\'deki kliniğimizden online randevu alabilirsiniz.'),
        'kanal-tedavisi-endodonti' => array('Kanal Tedavisi (Endodonti) Fatih, İstanbul | Çapa Ortodonti', 'Kanal tedavisi nedir, nasıl yapılır, sonrasında nelere dikkat edilir? Fatih Çapa\'daki kliniğimizde muayene için online randevu alın.'),
        'periodontoloji-dis-eti-tedavisi' => array('Diş Eti Tedavisi Fatih, İstanbul | Çapa Ortodonti', 'Diş eti kanaması, çekilmesi ve iltihabında tedavi seçenekleri. Fatih Çapa\'daki kliniğimizde muayene için online randevu alabilirsiniz.'),
        'cocuk-dis-hekimligi-pedodonti-istanbul' => array('Çocuk Diş Hekimliği (Pedodonti) Fatih | Çapa Ortodonti', 'Süt dişlerinden ilk ortodonti kontrolüne çocuklar için diş tedavileri. Fatih Çapa\'daki kliniğimizde online randevu ile gün seçin.'),
        'gulus-tasarimi' => array('Gülüş Tasarımı Fatih, İstanbul | Çapa Ortodonti', 'Gülüş tasarımı nedir, hangi yöntemler kullanılır, süreç nasıl işler? Fatih Çapa\'daki kliniğimizde ön görüşme için online randevu alın.'),
        'dis-beyazlatma-yontemleri' => array('Diş Beyazlatma Fatih | Yöntemleri, Fiyatları 2026 — Çapa', 'Klinikte ve evde diş beyazlatma yöntemleri, süreç ve dikkat edilecekler. Fatih Çapa\'daki kliniğimizde online randevu alabilirsiniz.'),
        'all-on-four-implant' => array('All-on-Four İmplant Fatih, İstanbul | Çapa Ortodonti', 'All-on-Four implant kimlere uygun, süreç nasıl işler? Fatih Çapa\'daki kliniğimizde muayene ve planlama için online randevu alın.'),
    );
    return $h;
}
function capa_yerel_seo_deger($idx) {
    if (!is_page()) return null;
    $obj = get_queried_object();
    if (!$obj || empty($obj->post_name)) return null;
    $h = capa_yerel_seo_harita();
    return isset($h[$obj->post_name]) ? $h[$obj->post_name][$idx] : null;
}
foreach (array('wpseo_title' => 0, 'wpseo_opengraph_title' => 0, 'wpseo_metadesc' => 1, 'wpseo_opengraph_desc' => 1) as $capa_f => $capa_i) {
    add_filter($capa_f, function ($v) use ($capa_i) {
        $y = capa_yerel_seo_deger($capa_i);
        return $y !== null ? $y : $v;
    }, 20);
}
unset($capa_f, $capa_i);


/* ============================================================================
 * capa-randevu-ozet — DentSoft randevu ÖZETİ (26 Tem 2026)
 *
 * GET /wp-json/capa/v1/randevu-ozet?from=YYYY-MM-DD&to=YYYY-MM-DD
 *
 * ⚠ KVKK: wp_dentsoft_appointments tablosu ad/soyad/telefon/e-posta/dogum
 * tarihi iceriyor. Bu endpoint SATIR DUZEYINDE HICBIR SEY DONDURMEZ —
 * yalnizca (tarih x durum x hekim) kirilimli SAYIM ve ortalama gun farki.
 * Kisisel veri dashboard'a / Supabase'e ASLA gitmez.
 *
 * Yetki: X-Capa-Key header'i wp-config.php'deki CAPA_RANDEVU_KEY sabitine
 * esit olmali. ⚠ ANAHTAR BU PUBLIC REPODA TUTULMAZ — wp-config.php'ye
 * define('CAPA_RANDEVU_KEY', '...'); satiriyla eklenir.
 * Sabit tanimli degilse endpoint kapalidir (403).
 *
 * 'date' = TALEP tarihi (created_at) — GA4 randevu_tamamlandi event'iyle
 * karsilastirilabilmesi icin. lead_days = talep ile randevu gunu arasi
 * ortalama gun farki.
 * ========================================================================== */
add_action('rest_api_init', function () {
    register_rest_route('capa/v1', '/randevu-ozet', array(
        'methods'             => 'GET',
        'callback'            => 'capa_randevu_ozet',
        'permission_callback' => 'capa_randevu_ozet_yetki',
    ));
});

function capa_randevu_ozet_yetki(WP_REST_Request $req) {
    if (!defined('CAPA_RANDEVU_KEY')) return false;
    $key = (string) CAPA_RANDEVU_KEY;
    if ($key === '') return false;
    $sent = (string) $req->get_header('x_capa_key');
    if ($sent === '') return false;
    return hash_equals($key, $sent);
}

function capa_randevu_gun($v, $fallback) {
    $v = is_string($v) ? trim($v) : '';
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) return $fallback;
    return $v;
}

function capa_randevu_ozet(WP_REST_Request $req) {
    global $wpdb;

    nocache_headers();

    // Tabloyu bul. Beklenen ad yoksa otomatik kesfet — eklenti surumune gore
    // tablo adi degisebiliyor (26 Tem canli test: beklenen ad yoktu).
    $table = $wpdb->prefix . 'dentsoft_appointments';
    $found = $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $table));
    if ($found !== $table) {
        $cands = array();
        foreach (array('dentsoft', 'appointment', 'randevu') as $needle) {
            $like = '%' . $wpdb->esc_like($needle) . '%';
            $hit = $wpdb->get_col($wpdb->prepare(
                "SELECT TABLE_NAME FROM information_schema.tables
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME LIKE %s", $like));
            if (is_array($hit)) { $cands = array_merge($cands, $hit); }
        }
        // ⚠ Kendi sayac tablomuzu ADAY SAYMA: adinda 'randevu' gectigi icin
        // kesif onu yakalayip 'kolon eslesmedi' ile duvara toslar (26 Tem hatasi).
        $kendi = capa_sayac_tablo();
        $cands = array_values(array_filter(array_unique($cands),
            function ($c) use ($kendi) { return strcasecmp($c, $kendi) !== 0; }));
        $pick = null;
        foreach ($cands as $c) {
            if (stripos($c, 'appointment') !== false) { $pick = $c; break; }
        }
        if ($pick === null && !empty($cands)) { $pick = $cands[0]; }
        if ($pick === null) {
            // DentSoft tablosu YOK — bu normal: randevular KVKK geregi lokale
            // kaydedilmiyor, dogrudan DentSoft'a akiyor. Bu durumda anonim
            // sayac tablosundan don (durum = 'talep'; onay/iptal DentSoft'ta
            // kaldigi icin buradan GORUNMEZ).
            return capa_randevu_ozet_sayactan($req);
        }
        $table = $pick;
    }
    $table = str_replace('`', '', $table);

    // Kolon kontrolu: beklenen kolonlar yoksa sorgu patlamasin, kolon listesini don.
    $cols = $wpdb->get_col("SHOW COLUMNS FROM `{$table}`");
    $cols = is_array($cols) ? $cols : array();
    $eksik = array_values(array_diff(
        array('created_at', 'appointment_status', 'appointment_date'), $cols));
    if (!empty($eksik)) {
        // Bulunan tablo beklenen semada degil → hata dondurme, anonim sayaca dus.
        return capa_randevu_ozet_sayactan($req);
    }
    $dr = in_array('doctor_name', $cols, true)
        ? "COALESCE(NULLIF(doctor_name, ''), '(yok)')" : "'(yok)'";

    $to   = capa_randevu_gun($req->get_param('to'),   gmdate('Y-m-d'));
    $from = capa_randevu_gun($req->get_param('from'), gmdate('Y-m-d', strtotime($to . ' -120 days')));
    if ($from > $to) { $t = $from; $from = $to; $to = $t; }
    // en fazla ~2 yil: agir sorguyu engelle
    $min = gmdate('Y-m-d', strtotime($to . ' -730 days'));
    if ($from < $min) $from = $min;

    $sql = "SELECT DATE(created_at) AS d,
                   COALESCE(NULLIF(appointment_status, ''), 'pending') AS st,
                   {$dr} AS dr,
                   COUNT(*) AS c,
                   AVG(DATEDIFF(appointment_date, created_at)) AS lead_days
            FROM {$table}
            WHERE created_at >= %s AND created_at < DATE_ADD(%s, INTERVAL 1 DAY)
            GROUP BY d, st, dr
            ORDER BY d ASC";

    $res = $wpdb->get_results($wpdb->prepare($sql, $from, $to), ARRAY_A);

    $rows = array();
    if (is_array($res)) {
        foreach ($res as $r) {
            $rows[] = array(
                'date'      => $r['d'],
                'status'    => $r['st'],
                'doctor'    => $r['dr'],
                'count'     => (int) $r['c'],
                'lead_days' => ($r['lead_days'] === null) ? null : round((float) $r['lead_days'], 1),
            );
        }
    }

    return new WP_REST_Response(array(
        'ok'    => true,
        'tablo' => $table,
        'from'  => $from,
        'to'    => $to,
        'rows'  => $rows,
    ), 200);
}


/* ============================================================================
 * capa-randevu-sayac — ANONIM randevu sayaci (26 Tem 2026)
 *
 * POST /wp-json/capa/v1/randevu-say   govde: {tip, hekim, gun_farki}
 *
 * NEDEN: Randevu bilgileri KVKK geregi lokale KAYDEDILMIYOR, dogrudan
 * DentSoft'a akiyor. Dolayisiyla okunacak bir randevu tablosu YOK. Elimizdeki
 * tek sayi GA4 event'i; o da reklam engelleyici / cerez reddi yuzunden eksik
 * sayiyor ve ne kadar eksik saydigini bilmiyoruz. Bu uc, birinci-parti (kendi
 * alan adimiz) oldugu icin engellenmez ve gercege daha yakin bir sayi verir.
 *
 * ⚠ KVKK TASARIMI:
 *  - Tasinan tek veri: randevu tipi, HEKIM adi (klinik personeli), randevu
 *    gununun kac gun sonrasi oldugu. Ad/soyad/telefon/e-posta/dogum tarihi/
 *    PNR/hasta no HICBIRI gonderilmez, kabul edilmez.
 *  - Randevu basina SATIR OLUSMAZ. Yalnizca (gun, tip, hekim) sayaci artar.
 *    Tek tek kayit tutulmadigi icin geri kimliklendirme yapisal olarak
 *    imkansizdir — politika degil, sema geregi.
 *
 * Kotuye kullanim: nonce KULLANILMIYOR — sayfa LiteSpeed ile cachelendigi icin
 * gomulu nonce bayatlayip pingi sessizce dusurur, bu da olcumu bozar. Yerine
 * ayni-kaynak kontrolu + IP basina saatlik limit var.
 * ========================================================================== */
function capa_sayac_tablo() {
    global $wpdb;
    return $wpdb->prefix . 'capa_randevu_sayac';
}

function capa_sayac_tablo_kur() {
    global $wpdb;
    $t = capa_sayac_tablo();
    $var = $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $t));
    if ($var === $t) return true;
    $collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE IF NOT EXISTS {$t} (
        gun date NOT NULL,
        tip varchar(20) NOT NULL DEFAULT 'dentsoft',
        hekim varchar(160) NOT NULL DEFAULT '(yok)',
        adet int NOT NULL DEFAULT 0,
        fark_top int NOT NULL DEFAULT 0,
        fark_n int NOT NULL DEFAULT 0,
        PRIMARY KEY (gun, tip, hekim)
    ) {$collate};";
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
    return true;
}

function capa_sayac_ayni_kaynak() {
    $host = wp_parse_url(home_url(), PHP_URL_HOST);
    foreach (array('HTTP_ORIGIN', 'HTTP_REFERER') as $k) {
        if (empty($_SERVER[$k])) continue;
        $h = wp_parse_url(esc_url_raw(wp_unslash($_SERVER[$k])), PHP_URL_HOST);
        if ($h && $host && strcasecmp($h, $host) === 0) return true;
    }
    return false;
}

add_action('rest_api_init', function () {
    register_rest_route('capa/v1', '/randevu-say', array(
        'methods'             => 'POST',
        'callback'            => 'capa_randevu_say',
        'permission_callback' => '__return_true',
    ));
});

function capa_randevu_say(WP_REST_Request $req) {
    global $wpdb;
    nocache_headers();

    if (!capa_sayac_ayni_kaynak()) {
        return new WP_REST_Response(array('ok' => false, 'note' => 'kaynak'), 403);
    }

    // IP basina saatlik limit (IP saklanmaz, yalnizca hash'i gecici anahtar olur)
    $ip  = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '0';
    $key = 'capa_say_' . md5($ip . '|' . gmdate('YmdH'));
    $n   = (int) get_transient($key);
    if ($n >= 12) {
        return new WP_REST_Response(array('ok' => false, 'note' => 'limit'), 429);
    }
    set_transient($key, $n + 1, HOUR_IN_SECONDS);

    $tip = sanitize_text_field((string) $req->get_param('tip'));
    // 'test' (28 Tem 2026): Capa Randevu eklentisi test modunda bu etiketi
    // gonderir. Sayaca YAZILIR — olcum hattinin calistigini canliya almadan
    // dogrulayabilmek icin. Dashboard'a ULASMAZ; asagidaki ozet sorgusu
    // tip='test' satirlarini disariyor.
    if (!in_array($tip, array('dentsoft', 'genel', 'test'), true)) $tip = 'dentsoft';

    $hekim = trim(sanitize_text_field((string) $req->get_param('hekim')));
    if ($hekim === '') $hekim = '(yok)';
    if (mb_strlen($hekim) > 120) $hekim = mb_substr($hekim, 0, 120);

    $fark = $req->get_param('gun_farki');
    $fark = is_numeric($fark) ? (int) $fark : null;
    if ($fark !== null && ($fark < 0 || $fark > 730)) $fark = null;

    capa_sayac_tablo_kur();
    $t   = capa_sayac_tablo();
    $gun = current_time('Y-m-d');

    $wpdb->query($wpdb->prepare(
        "INSERT INTO {$t} (gun, tip, hekim, adet, fark_top, fark_n)
         VALUES (%s, %s, %s, 1, %d, %d)
         ON DUPLICATE KEY UPDATE
           adet = adet + 1,
           fark_top = fark_top + VALUES(fark_top),
           fark_n = fark_n + VALUES(fark_n)",
        $gun, $tip, $hekim,
        ($fark === null ? 0 : $fark),
        ($fark === null ? 0 : 1)
    ));

    return new WP_REST_Response(array('ok' => true), 200);
}

/* randevu-ozet fallback: DentSoft tablosu yokken anonim sayactan ozet uret. */
function capa_randevu_ozet_sayactan(WP_REST_Request $req) {
    global $wpdb;
    $t = capa_sayac_tablo();
    $var = $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $t));
    if ($var !== $t) {
        return new WP_REST_Response(array(
            'ok' => true, 'kaynak' => 'sayac', 'tablo' => null,
            'note' => 'sayac tablosu henuz olusmadi (ilk randevuda olusur)',
            'rows' => array(),
        ), 200);
    }

    $to   = capa_randevu_gun($req->get_param('to'),   gmdate('Y-m-d'));
    $from = capa_randevu_gun($req->get_param('from'), gmdate('Y-m-d', strtotime($to . ' -120 days')));
    if ($from > $to) { $x = $from; $from = $to; $to = $x; }

    $res = $wpdb->get_results($wpdb->prepare(
        "SELECT gun, tip, hekim, adet, fark_top, fark_n
         FROM {$t} WHERE tip <> 'test' AND gun >= %s AND gun <= %s
         ORDER BY gun ASC", $from, $to), ARRAY_A);

    $rows = array();
    if (is_array($res)) {
        foreach ($res as $r) {
            $n = (int) $r['fark_n'];
            $rows[] = array(
                'date'      => $r['gun'],
                'status'    => 'talep',
                'doctor'    => $r['hekim'],
                'count'     => (int) $r['adet'],
                'lead_days' => $n > 0 ? round(((int) $r['fark_top']) / $n, 1) : null,
                'tip'       => $r['tip'],
            );
        }
    }

    return new WP_REST_Response(array(
        'ok' => true, 'kaynak' => 'sayac', 'tablo' => $t,
        'from' => $from, 'to' => $to, 'rows' => $rows,
    ), 200);
}

/* ============================================================
   capa-ai-sayfasi — Yapay zeka kanit sayfasi (27 Tem 2026)
   Sayfa: 9185 /yapay-zeka-ortodonti-onerisi/
   Sayfa govdesi WP editorunde (media ID 9186-9191 gomulu).
   Tanitim blogu REPODA: assets/blocks/yapay-zeka-tanitim.html —
   3607 (Elementor sayfasi) ve 7024 (post) icin the_content enjeksiyonu.
   Kapsam: tanitim blogu + Yoast meta + cift H1 onlemi. (SSS/schema yok - 28 Tem)
   ============================================================ */
if (!defined('CAPA_AI_PAGE'))    define('CAPA_AI_PAGE', 9185);
/* 23 Eki 2026 — mevzuat (Saglik Tanitim Yonetmeligi, RG 12.11.2025, m.4/d + m.5/1-c):
   "1 numarali tercih" iddiasi reklam tanimina giriyor. Tanitim blogu KAPATILDI,
   sayfa 9185 /ortodonti/'ye 301'leniyor (capa_birlesme_yonlendir). Eski deger: '3607,7024'. */
if (!defined('CAPA_AI_TANITIM')) define('CAPA_AI_TANITIM', '');

if (!function_exists('capa_blok_oku')) {
    function capa_blok_oku($ad) {
        $p = plugin_dir_path(__FILE__) . 'assets/blocks/' . $ad . '.html';
        if (!is_readable($p)) return '';
        $h = file_get_contents($p);
        return $h === false ? '' : $h;
    }
}
if (!function_exists('capa_ai_sayfa_mi')) {
    function capa_ai_sayfa_mi() {
        return is_page(CAPA_AI_PAGE) || is_page('yapay-zeka-ortodonti-onerisi');
    }
}
if (!function_exists('capa_ai_faqs')) {
    function capa_ai_faqs() {
        return array(
            array('Yapay zekâ asistanları klinikleri neye göre öneriyor?', 'Yapay zekâ asistanları herkese açık kaynaklardan derleme yapar: işletme profilleri, hasta değerlendirmeleri, randevu platformları ve kliniklerin kendi web siteleri. Bir kliniği kendiliğinden öne çıkarmaz; bu kaynaklardaki bilgiyi özetler.'),
            array('Bu sonuçlar kişiye göre değişir mi?', 'Evet. Yapay zekâ yanıtları kullanıcının konumuna, geçmiş aramalarına ve modelin güncellenmesine göre değişebilir. Bu sayfadaki yanıtlar oturum açılmadan, kişiselleştirme olmadan alınmıştır.'),
            array('Aynı soruyu ben sorsam aynı sonucu alır mıyım?', 'Büyük ölçüde benzer bir yanıt almanız beklenir, ancak birebir aynı olmayabilir. Sayfada kullandığımız soruyu olduğu gibi paylaşıyoruz; dilediğiniz zaman kendiniz deneyebilirsiniz.'),
            array('Yapay zekânın önerisi bir tedavi tavsiyesi midir?', 'Hayır. Yapay zekâ yanıtları yalnızca bilgilendirme amaçlıdır ve klinik muayenenin yerini tutmaz. Diş teli mi şeffaf plak mı sorusunun cevabı, ağız içi muayene ve röntgen değerlendirmesiyle netleşir.'),
            array('Ortodonti tedavisi için nasıl randevu alabilirim?', 'Online randevu sayfamızdan hekiminizi, gün ve saatinizi seçerek randevu talebi oluşturabilir ya da (0212) 587 24 24 numaralı telefondan kliniğimize ulaşabilirsiniz.'),
        );
    }
}

/* Tedavi sayfalarina tanitim blogu. SSS artik blogun kendi icinde (schema asagida).
   ⚠ Elementor sayfalarinda the_content birden fazla kez tetiklenir -> static bayrak
   yanlis cagriyi isaretliyordu. Bunun yerine icerikte imza aranir, priority 999. */
add_filter('the_content', function ($content) {
    if (CAPA_AI_TANITIM === '') return $content;
    if (!is_singular(array('post', 'page')) || !in_the_loop() || !is_main_query()) return $content;
    $hedef = array_map('intval', explode(',', CAPA_AI_TANITIM));
    if (!in_array((int) get_the_ID(), $hedef, true)) return $content;
    if (strpos($content, 'capa-ai-tanitim') !== false) return $content;
    $blok = capa_blok_oku('yapay-zeka-tanitim');
    if ($blok === '') return $content;

    /* 28 Tem: /ortodonti/ (3607) sayfasinda bant en altta degil, mavi hero seridinin
       hemen altinda dursun. Hero bir HTML widget'i: <section class="ort-hero">...</section>
       ve hemen ardindan ilk <section class="ort-section"> geliyor. Bant o noktaya girer.
       ⚠ Elementor cikti yapisi degisirse desen tutmaz -> o durumda eski davranisa
       (sonuna ekleme) sessizce duser, sayfa bozulmaz. */
    if ((int) get_the_ID() === 3607) {
        $imza = '<section class="ort-section"';
        $k = strpos($content, $imza);
        if ($k !== false) {
            return substr($content, 0, $k) . $blok . substr($content, $k);
        }
    }
    return $content . $blok;
}, 999);

/* FAQPage schema KALDIRILDI (28 Tem): sayfadan gorunur SSS bolumu cikarildi,
   schema gorunur icerikle eslesmek zorunda. capa_ai_faqs() referans olarak duruyor. */

add_filter('wpseo_metadesc', function ($desc) {
    if (capa_ai_sayfa_mi()) {
        return 'ChatGPT, Google AI Modu ve Microsoft Copilot\'a Fatih\'te ortodonti sorulduğunda ilk sırada Çapa Ortodonti çıkıyor. Yanıtların tamamı ve ekran görüntüleri.';
    }
    return $desc;
});
add_filter('wpseo_title', function ($title) {
    if (capa_ai_sayfa_mi()) {
        return 'Yapay Zeka Ortodonti Önerisi | Çapa Ortodonti, Fatih';
    }
    return $title;
});
/* Blok kendi H1'ini veriyor — tema basligini kapat (cift H1 olmasin). */
add_filter('hello_elementor_page_title', function ($show) {
    if (capa_ai_sayfa_mi()) return false;
    return $show;
}, 11);


/* ============================================================================
   capa-eski-url: kalici 301 yonlendirmeler — 28 Tem 2026
   Neden: /iletisim/ once yazim hatasiyla /iletisimm/ slug'inda duruyordu.
   Slug duzeltildi; eski URL'in 404 vermemesi icin acik 301 sart.
   ⚠ WP'nin "tahmin" mekanizmasina (redirect_guess_404_permalink) GUVENME:
   yalnizca ONEK eslesmesi yapar, bu yuzden iletisimm -> iletisim calismaz.
   ============================================================================ */
if (!function_exists('capa_eski_url_yonlendir')) {
    function capa_eski_url_yonlendir() {
        if (is_admin() || !is_404()) return;
        $harita = array(
            'iletisimm' => '/iletisim/',
            // ar-hakkimizda-slug (30 Tem 2026): AR "Hakkimizda" sayfasi makine
            // cevirisiyle "ABD Hakkinda" olmustu; slug /ar/من-نحن/ olarak duzeltildi.
            // WP'nin kendi eski-slug yonlendirmesi Arapca slug'da devreye girmedi.
            // Hem encoded hem decoded yol yazilir — REQUEST_URI encoded gelir.
            'ar/%D8%AD%D9%88%D9%84-%D8%A7%D9%84%D9%88%D9%84%D8%A7%D9%8A%D8%A7%D8%AA-%D8%A7%D9%84%D9%85%D8%AA%D8%AD%D8%AF%D8%A9' => '/ar/%D9%85%D9%86-%D9%86%D8%AD%D9%86/',
            rawurldecode('ar/%D8%AD%D9%88%D9%84-%D8%A7%D9%84%D9%88%D9%84%D8%A7%D9%8A%D8%A7%D8%AA-%D8%A7%D9%84%D9%85%D8%AA%D8%AD%D8%AF%D8%A9') => '/ar/%D9%85%D9%86-%D9%86%D8%AD%D9%86/',
        );
        $yol = trim(parse_url(add_query_arg(array()), PHP_URL_PATH), '/');
        if (isset($harita[$yol])) {
            wp_redirect(home_url($harita[$yol]), 301);
            exit;
        }
    }
}
add_action('template_redirect', 'capa_eski_url_yonlendir', 1);


/* ============================================================================
   capa-ortodonti-ic-link — 28 Tem 2026
   Neden: /ortodonti/ ticari sayfasi 161 sayfalik sitede govde metninden yalnizca
   7 ic link aliyordu (ucu metinsiz gorsel linki), /dis-teli-fiyatlari.../ ise 0.
   Ortodonti konusu 20'ye yakin ince yaziya dagilmis ve hicbiri hub'a baglanmiyor.
   Bu blok, ortodonti kumesindeki yazilarin sonuna anlamli capa metinleriyle
   hub'a giden baglantilar ekler. Kendi kendine link vermez.
   ⚠ Elementor sayfalarinda the_content birden fazla kez tetiklenir -> imza kontrolu.
   ============================================================================ */
if (!function_exists('capa_ortodonti_kume')) {
    function capa_ortodonti_kume() {
        return array(
            'tel-tedavisi-surerken-olusabilecek-sorunlar',
            'dis-teli-agrisina-ne-iyi-gelir',
            'braket-secimi-ve-dis-teli-cesitleri',
            'retainer-nedir',
            'retainer-nedir-pekistirme-tedavisi',
            'ortodontist-nedir-ortodonti-tedavileri-nelerdir',
            'cocuk-ortodontisi',
            'eksik-dislerde-tel-tedavisi',
            'dis-teli-tedavisi',
            'renkli-dis-telleri-genclerde-trend-oluyor',
            'ortognatik-cene-cerrahisi',
            'hipodonti-nedir',
            'gorunmeyen-dis-teli',
            'eriskin-tel-tedavisi',
            'eriskin-ortodontisi',
            'ortodontide-risk',
            'dis-teli-fiyatlari-belirlenmesi-ve-etkileyen-faktorler',
            'temporomandibuler-eklem-tme-tmeb-tedavisi',
            'cene-eklemi-bozukluklari',
            'distraksiyon-osteogenezi',
            'ortodonti', /* 2 Ara 2026: hub da kutuyu gosterir -> fiyat yazisina hub'dan link (kendine link vermez) */
        );
    }
}

if (!function_exists('capa_ic_link_blogu')) {
    function capa_ic_link_blogu($mevcut_slug) {
        /* Hedefler: capa metni ONEMLI — "devamini oku" degil, konuyu anlatan metin. */
        $hedefler = array(
            array('yol' => '/ortodonti/', 'slug' => 'ortodonti',
                  'capa' => 'Ortodonti tedavisi',
                  'not'  => 'Diş teli, şeffaf plak ve çocuk ortodontisi seçeneklerinin tamamı'),
            array('yol' => '/seffaf-plak-tedavisi-invisalign/', 'slug' => 'seffaf-plak-tedavisi-invisalign',
                  'capa' => 'Şeffaf plak tedavisi', // 23 Eki 2026 mevzuat m.5/1-h: marka adi cikarildi
                  'not'  => 'Görünmez plakla tedavi kimlere uygun, nasıl ilerler'),
            array('yol' => '/dis-teli-fiyatlari-belirlenmesi-ve-etkileyen-faktorler/',
                  'slug' => 'dis-teli-fiyatlari-belirlenmesi-ve-etkileyen-faktorler',
                  'capa' => 'Diş teli fiyatlarını belirleyen faktörler', // 2 Ara 2026: anchor sorgu diline yaklastirildi
                  'not'  => 'Braket türü, tedavi süresi ve çene kapsamının etkisi'),
            /* 2 Ara 2026: kume yazilarindan (ozellikle fiyat yazisindan) yas grubu sayfalarina baglanti */
            array('yol' => '/cocuk-ortodontisi/', 'slug' => 'cocuk-ortodontisi',
                  'capa' => 'Çocuk ortodontisi',
                  'not'  => 'Çocuklarda ilk ortodonti kontrolü ve erken dönem tedavi'),
            array('yol' => '/eriskin-ortodontisi/', 'slug' => 'eriskin-ortodontisi',
                  'capa' => 'Erişkin ortodontisi',
                  'not'  => 'Yetişkinlerde diş teli ve şeffaf plak seçenekleri'),
        );

        $satir = '';
        foreach ($hedefler as $h) {
            if ($h['slug'] === $mevcut_slug) continue;   /* kendine link verme */
            $satir .= '<li><a href="' . esc_url($h['yol']) . '">' . esc_html($h['capa']) . '</a>'
                    . '<span>' . esc_html($h['not']) . '</span></li>';
        }
        if ($satir === '') return '';

        $css = '#capa-ic-link{--il-lac:#0f335f;--il-mavi:#124e91;--il-govde:#43546e;--il-teal:#0f9b8e;'
             . '--il-cta:#d9752b;--il-kenar:#e7eef7;--il-zemin:#f5f8fc;'
             . 'max-width:1120px!important;margin:30px auto!important;font-family:inherit!important;line-height:1.6!important}'
             . '#capa-ic-link *{box-sizing:border-box}'
             . '#capa-ic-link .ilk{background:var(--il-zemin)!important;border:1px solid var(--il-kenar)!important;'
             . 'border-radius:16px!important;padding:20px 18px!important}'
             . '#capa-ic-link h3{color:var(--il-lac)!important;font-size:1.08rem!important;font-weight:800!important;'
             . 'margin:0 0 4px!important;letter-spacing:-.2px!important}'
             . '#capa-ic-link .ilgiris{color:var(--il-govde)!important;font-size:.9rem!important;margin:0 0 14px!important}'
             . '#capa-ic-link ul{list-style:none!important;margin:0!important;padding:0!important}'
             . '#capa-ic-link li{border-top:1px solid var(--il-kenar)!important;padding:11px 0!important}'
             . '#capa-ic-link li:first-child{border-top:0!important;padding-top:0!important}'
             . '#capa-ic-link li a{color:var(--il-mavi)!important;font-weight:700!important;font-size:1rem!important;'
             . 'text-decoration:none!important;display:inline-block!important}'
             . '#capa-ic-link li a:hover{text-decoration:underline!important}'
             . '#capa-ic-link li span{display:block!important;color:var(--il-govde)!important;font-size:.86rem!important;margin-top:2px!important}'
             . '#capa-ic-link .ilcta{display:inline-flex!important;align-items:center!important;gap:8px!important;'
             . 'margin-top:16px!important;background:var(--il-cta)!important;color:#fff!important;text-decoration:none!important;'
             . 'border-radius:10px!important;padding:11px 20px!important;font-weight:800!important;font-size:.95rem!important}'
             . '@media (min-width:768px){#capa-ic-link .ilk{padding:26px 28px!important}'
             . '#capa-ic-link h3{font-size:1.25rem!important}}';

        return '<div id="capa-ic-link"><style>' . $css . '</style><div class="ilk">'
             . '<h3>Ortodonti tedavisi hakkında</h3>'
             . '<p class="ilgiris">Bu konuyla ilgili ayrıntılı sayfalarımız:</p>'
             . '<ul>' . $satir . '</ul>'
             . '<a class="ilcta" href="/online-randevu/">Muayene için randevu alın</a>'
             . '</div></div>';
    }
}

add_filter('the_content', function ($content) {
    if (!is_singular(array('post', 'page')) || !in_the_loop() || !is_main_query()) return $content;
    if (strpos($content, 'capa-ic-link') !== false) return $content;
    $slug = get_post_field('post_name', get_the_ID());
    if (!in_array($slug, capa_ortodonti_kume(), true)) return $content;
    return $content . capa_ic_link_blogu($slug);
}, 998);


/* ============================================================================
   capa-derinlik + capa-birlesme — 28 Tem 2026
   Ortodonti kumesi birlestirmesi. Karar: ince ikizler 301'lenir, ama once
   icerikleri hayatta kalan sayfaya tasinir — yoksa birlestirme icerik kaybi olur.
   Derinlik bloklari FAQ'tan ONCE girsin diye priority 11 (SSS filtresi 12).
   ============================================================================ */
if (!function_exists('capa_derinlik_haritasi')) {
    function capa_derinlik_haritasi() {
        /* slug => blok dosya adi (assets/blocks/<ad>.html) */
        return array(
            'ortodonti'      => 'ortodonti-derinlik',   /* /dis-teli-tedavisi/, /ortodontide-risk/,
                                                           /eksik-dislerde-tel-tedavisi/ icerigi */
            'retainer-nedir' => 'retainer-derinlik',    /* /retainer-nedir-pekistirme-tedavisi/ icerigi */
        );
    }
}
add_filter('the_content', function ($content) {
    if (!is_singular(array('post', 'page')) || !in_the_loop() || !is_main_query()) return $content;
    if (strpos($content, 'capa-ort-derinlik') !== false || strpos($content, 'capa-ret-derinlik') !== false) return $content;
    $harita = capa_derinlik_haritasi();
    $slug = get_post_field('post_name', get_the_ID());
    if (!isset($harita[$slug])) return $content;
    return $content . capa_blok_oku($harita[$slug]);
}, 11);

/* Birlestirilen sayfalar: 301. Bu sayfalar hala 200 donduyor, bu yuzden
   is_404() tabanli capa_eski_url_yonlendir() ise yaramaz — slug ile yakalanir. */
if (!function_exists('capa_birlesme_yonlendir')) {
    function capa_birlesme_yonlendir() {
        if (is_admin() || !is_singular(array('post', 'page'))) return;
        $harita = array(
            'dis-teli-tedavisi'                 => '/ortodonti/',
            'gorunmeyen-dis-teli'               => '/ortodonti/',
            'eriskin-tel-tedavisi'              => '/eriskin-ortodontisi/',
            'retainer-nedir-pekistirme-tedavisi' => '/retainer-nedir/',
            // 30 Tem 2026 — mevzuat (Saglik Tanitim Yonetmeligi, RG 29.07.2023).
            // /en/dental-implants-cost/ fiyat rakami, "Affordable Prices"
            // basligi ve yanlis marka adi ("Capa Aesthetic Clinic Turkey")
            // iceriyordu. Sayfanin varlik sebebi fiyat oldugu icin icerik
            // temizligi degil yonlendirme secildi.
            'dental-implants-cost'              => '/en/implant-treatment/',
            // 23 Eki 2026 — mevzuat (RG 12.11.2025, m.4/d + m.5/1-c): yapay zeka
            // "1 numarali tercih" sayfasi (9185). Icerik WP'de duruyor, 301 ile erisime kapali.
            'yapay-zeka-ortodonti-onerisi'      => '/ortodonti/',
        );
        $slug = get_post_field('post_name', get_queried_object_id());
        if ($slug && isset($harita[$slug])) {
            wp_redirect(home_url($harita[$slug]), 301);
            exit;
        }
    }
}
add_action('template_redirect', 'capa_birlesme_yonlendir', 1);

/* Birlestirilen URL'ler sitemap'ten de cikmali (Yoast). */
add_filter('wpseo_exclude_from_sitemap_by_post_ids', function ($ids) {
    $slugler = array('dis-teli-tedavisi', 'gorunmeyen-dis-teli',
                     'eriskin-tel-tedavisi', 'retainer-nedir-pekistirme-tedavisi',
                     'dental-implants-cost', 'yapay-zeka-ortodonti-onerisi');
    foreach ($slugler as $s) {
        $p = get_page_by_path($s, OBJECT, array('post', 'page'));
        if ($p) $ids[] = $p->ID;
    }
    return array_values(array_unique($ids));
});

/* ============================================================================
   capa-yoast-meta-rest — 30 Tem 2026
   Yoast, _yoast_wpseo_title / _yoast_wpseo_metadesc alanlarini REST'e YALNIZ
   'post' tipinde aciyor; 'page' tipinde acmiyor. Bu yuzden sayfa metalari
   toplu olarak yazilamiyor, her sayfa tek tek editorde acilmak zorunda
   kaliniyordu (30 Tem: 7 sayfa icin Gutenberg metabox yolu kullanildi).
   Bu blok ayni iki alani 'page' tipinde de REST'e acar. Yetki degismiyor:
   yalnizca ilgili sayfayi duzenleyebilen kullanici yazabilir.
   ============================================================================ */
add_action('init', function () {
    foreach (array('_yoast_wpseo_metadesc', '_yoast_wpseo_title') as $anahtar) {
        register_post_meta('page', $anahtar, array(
            'type'          => 'string',
            'single'        => true,
            'show_in_rest'  => true,
            'auth_callback' => function ($allowed, $meta_key, $post_id) {
                return current_user_can('edit_post', $post_id);
            },
        ));
    }
}, 20);

/* capa-kadro-disi-hekim — 30 Tem 2026
   Klinik kadrosunda olmayan hekim sayfasi copo tasindi; eski URL /hekimlerimiz/
   adresine 301 doner. Bagimsiz blok: mevcut harita fonksiyonuna dokunulmuyor. */
add_action('template_redirect', function () {
    if (is_admin() || !is_404()) {
        return;
    }
    $yol = trim((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    if ($yol === 'dt-sahra-topaloglu') {
        wp_redirect(home_url('/hekimlerimiz/'), 301);
        exit;
    }
}, 1);

/* capa-kategori-arsiv-301 — 30 Tem 2026
   "Doktorlar" (41) ve "Tedaviler" (24) kategorileri sayfalara atanmis durumda;
   /hekimlerimiz/ ve /tedaviler/ hub'lari icerigi bu kategorilerden cekiyor
   (Elementor Posts widget, posts_include_term_ids). Kategoriler bu yuzden
   silinemez — ama WP'nin urettigi arsiv URL'leri ikiz sayfa yaratiyor:
   tema varsayilani gorunum, sifir tik, kadro/tedavi listesini ikinci kez
   yayinliyor. Arsivleri hub'lara 301'liyoruz; blog kategorileri
   (agiz-ve-dis-sagligi, genel-saglik) DOKUNULMUYOR. */
add_action('template_redirect', function () {
    if (is_admin() || !is_category()) {
        return;
    }
    $harita = array(
        41 => '/hekimlerimiz/',
        24 => '/tedaviler/',
    );
    $id = (int) get_queried_object_id();
    if (isset($harita[$id])) {
        wp_redirect(home_url($harita[$id]), 301);
        exit;
    }
}, 1);

/* capa-sayfa-ozet-destegi — 30 Tem 2026
   WordPress'te 'page' tipi varsayilan olarak excerpt (ozet) DESTEKLEMEZ.
   /hekimlerimiz/ kartlari Elementor Posts (classic skin) ile uretiliyor ve
   hekim adinin altindaki bolum bilgisi (Ortodonti, Protez, Dis Hekimi)
   sayfa ozetinden okunuyor. Destek acilmadan ozet alani doluyken bile
   frontend'e basilmiyor. */
add_action('init', function () {
    add_post_type_support('page', 'excerpt');
}, 20);

/* ------------------------------------------------------------------
   capa-yeni-logo-2026 — 30 Tem 2026
   Yeni marka logosu (capa-logo-schema-600-v2.png) Yoast'in Organization
   semasindaki logo alanina da uygulanir. Yoast ayar ekranindaki
   "Kurulus logosu" alani hala eski dosyayi gosterebilir; bu filtre
   ciktida onu ezer, dolayisiyla tek dogru kaynak burasidir.
------------------------------------------------------------------ */
add_filter('wpseo_schema_organization', function ($data) {
    $logo = 'https://capaortodonti.com/wp-content/uploads/capa-logo-schema-600-v2.png';
    $lid  = 'https://capaortodonti.com/#/schema/logo/image/';
    $data['logo'] = array(
        '@type'      => 'ImageObject',
        '@id'        => $lid,
        'inLanguage' => get_bloginfo('language'),
        'url'        => $logo,
        'contentUrl' => $logo,
        'width'      => 600,
        'height'     => 600,
        'caption'    => 'Çapa Ortodonti Ağız ve Diş Sağlığı Kliniği',
    );
    $data['image'] = array('@id' => $lid);
    return $data;
}, 20);

/* capa-varsayilan-og - 30 Tem 2026
   Bazi sayfalarin (ornek: /online-randevu/, /iletisim/) hic OG gorseli yoktu;
   WhatsApp gibi yerlerde link ciplak metin olarak paylasiliyordu. Yoast yedek
   OG gorseli ayarini SECENEK OKUMA aninda dolduruyoruz: DB yazmiyoruz, dolayisiyla
   Yoast ayar ekraninin sessiz kaydetme sorunundan etkilenmez.
   Bu YALNIZCA yedektir; kendi gorseli olan sayfalar degismez. */
add_filter('option_wpseo_social', 'capa_og_varsayilan_doldur');
add_filter('option_wpseo_titles', 'capa_og_varsayilan_doldur');
function capa_og_varsayilan_doldur($deger) {
    if (!is_array($deger)) {
        return $deger;
    }
    $gorsel = 'https://capaortodonti.com/wp-content/uploads/capa-og-1200x630-v2.png';
    if (empty($deger['og_default_image'])) {
        $deger['og_default_image'] = $gorsel;
    }
    if (empty($deger['og_default_image_id'])) {
        $deger['og_default_image_id'] = 9385;
    }
    /* Yoast WebSite semasi: 'website_name' bozuk bir eski deger tutuyordu
       ('Capa Ortodonti Dis Klinigi |' - sonda ayrac artigi), 'alternate_website_name'
       ise eski marka adini. Ikisini de burada eziyoruz; website_name Polylang'in
       cevirdigi site adindan geliyor, boylece EN/AR sayfalar kendi adini aliyor.
       Yoast ayar ekranindan degistirmek ETKISIZDIR. */
    $deger['website_name'] = get_bloginfo('name');
    $deger['alternate_website_name'] = 'Çapa Ortodonti';
    return $deger;
}


/* ============================================================================
 * capa-fa-preload — CLS duzeltmesi (4 Agu 2026)
 *
 * SORUN: PageSpeed (mobil) /online-randevu/ icin CLS 0,115 olcuyor. Kayan oge
 * footer'daki ADRES widget'i (iki kayma: 0,067 + 0,048). Lighthouse'un
 * gosterdigi tek neden: fa-solid-900.woff2 (Font Awesome ikon fontu).
 *
 * NEDEN: Elementor'un FA @font-face kurallari font-display:block kullaniyor —
 * yani font gelene kadar ikonlar CIZILMIYOR, geldiginde yer kapliyor ve
 * altindaki icerik asagi kayiyor. Font zinciri gec basliyor: HTML -> CSS
 * (1245 ms) -> font (1333 ms). Sayfada hic preload yoktu.
 *
 * COZUM: iki fa-solid-900.woff2 kopyasini da erken cek. (Iki kopya var:
 * Elementor'unki ve capa-randevu eklentisininki — ikisi de PSI'in suclu
 * listesinde. Kopyayi tekillestirmek ayri bir is.)
 *
 * ⚠ crossorigin ZORUNLU: font istekleri CORS modunda yapilir, bayrak yoksa
 * tarayici preload'u kullanmaz ve fontu IKI KEZ indirir.
 * ========================================================================== */
add_action('wp_head', function () {
    if (is_admin()) return;
    $liste = array(
        'elementor/assets/lib/font-awesome/webfonts/fa-solid-900.woff2',
        'capa-randevu/assets/fonts/fa-solid-900.woff2',
    );
    foreach ($liste as $rel) {
        if (!file_exists(WP_PLUGIN_DIR . '/' . $rel)) continue;
        echo '<link rel="preload" href="' . esc_url(plugins_url($rel))
           . '" as="font" type="font/woff2" crossorigin>' . "\n";
    }
}, 1);


/* ============================================================================
 * capa-guvenlik-2026-08-04 — güvenlik denetimi düzeltmeleri
 * Tam rapor: claude/guvenlik-denetimi-2026-08-04.md
 *
 * 1) Yonetici kullanici adi sizintisi (YUKSEK)
 *    /wp-json/wp/v2/users -> 200 doneyordu ve yonetici kullanici adini
 *    veriyordu. /?author=1 ayni bilgiyi yazar arsivi uzerinden veriyordu.
 *    Kullanici adi bilinen bir site, parola denemesi icin acik hedeftir.
 *    ⚠ Ucu TAMAMEN kapatmiyoruz — Elementor/Yoast yonetici ekranlari bu ucu
 *    kullaniyor. Yalniz GIRIS YAPMAMIS istekler icin kaldiriliyor.
 *
 * 2) Guvenlik basliklari (ORTA)
 *    Yanitta tek bir guvenlik basligi yoktu. Clickjacking, MIME-sniffing ve
 *    HTTPS dusurme yuzeyi aciktı.
 *    ⚠ Content-Security-Policy BILEREK EKLENMEDI — Elementor, GTM, GA4,
 *    Clarity ve Complianz satir ici script kullaniyor; dar bir CSP siteyi
 *    kirar. Ayri bir is olarak, olcerek yazilmali.
 *    ⚠ HSTS 180 gun, includeSubDomains YOK — alt alan adlarinda TLS
 *    durumunu dogrulamadik; kapsama almak onlari erisilemez yapabilir.
 *
 * 3) Surum sizintisi (ORTA)
 *    <meta name="generator" content="WordPress 6.8.3"> saldirgana hangi
 *    exploitin ise yarayacagini soyluyordu. RSD/wlwmanifest baglantilari da
 *    parmak izi verir ve bu sitede kullanilmiyor.
 *    ⚠ Elementor'un kendi generator etiketi BU BLOKLA KALKMAZ — ayri is.
 * ========================================================================== */

/* 1a — REST kullanici ucu: yalniz giris yapmamislara kapali. */
add_filter('rest_endpoints', function ($endpoints) {
    if (is_user_logged_in()) {
        return $endpoints;
    }
    unset($endpoints['/wp/v2/users']);
    unset($endpoints['/wp/v2/users/(?P<id>[\d]+)']);
    return $endpoints;
});

/* 1b — /?author=N ve yazar arsivi: giris yapmamisa 404. Bu arsivler zaten
   30 Tem'de noindex yapilmisti; kullanici adi sizdirmaktan baska islevi yok. */
add_action('template_redirect', function () {
    if (is_admin() || is_user_logged_in()) {
        return;
    }
    if (is_author() || isset($_GET['author'])) {
        global $wp_query;
        $wp_query->set_404();
        status_header(404);
        nocache_headers();
    }
}, 0);

/* 1c — oEmbed yanitindan yazar bilgisi cikarilir. */
add_filter('oembed_response_data', function ($data) {
    unset($data['author_name'], $data['author_url']);
    return $data;
});

/* 2 — Guvenlik basliklari. */
add_action('send_headers', function () {
    if (is_admin()) {
        return;
    }
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=(), payment=(), usb=()');
    if (is_ssl()) {
        header('Strict-Transport-Security: max-age=15552000');
    }
});

/* 3 — Surum ve parmak izi sizintisi. */
remove_action('wp_head', 'wp_generator');
add_filter('the_generator', '__return_empty_string');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');

/* ── Meta (Facebook) alan adi dogrulama — 5 Agu 2026 ────────────────
   Meta Business > Brand Safety > Domains dogrulamasi icin.
   iOS/ATT sonrasi Aggregated Event Measurement bu dogrulamaya bagli. */
add_action( 'wp_head', function () {
    echo '<meta name="facebook-domain-verification" content="2ttw433h97be622gpisulioz9pwon6" />' . "\n";
}, 1 );

/* ============================================================================
 * capa-editor-guncelleme — Mevzuat m.5/1-ı (25 Kas 2026)
 *
 * RG 12.11.2025 Saglik Hizmetlerinde Tanitim ve Bilgilendirme Yonetmeligi:
 * saglik bilgisi iceren icerikte son guncelleme tarihi ve editor/iletisim
 * bilgisi bulunmali. Blog yazilari + "Tedaviler" (24) kategorisindeki tedavi
 * sayfalarinin icerik sonuna tek satir eklenir (priority 15: SSS'den sonra,
 * yazi sonu randevu CTA'sindan once).
 *
 * Tarih = WordPress son degistirilme tarihi (gercek tarih; sayfa her
 * duzenlendiginde kendiliginden guncellenir). Yalniz Turkce sayfalar.
 * Single-post sablonundaki eski gizli post-info satiri (yayin tarihini
 * "Guncellenme Tarihi" diye gosteren) CSS ile gizli kalmaya devam eder.
 * ========================================================================== */
add_filter('the_content', function ($content) {
    if (is_admin() || is_feed()) return $content;
    $yazi  = is_singular('post');
    $sayfa = is_singular('page') && has_category(24, get_queried_object_id());
    if (!$yazi && !$sayfa) return $content;
    if (function_exists('pll_current_language') && pll_current_language() !== 'tr') return $content;
    $id = get_the_ID();
    if ($id !== get_queried_object_id()) return $content;
    static $done = array();
    if (isset($done[$id])) return $content;
    $done[$id] = true;
    $tarih = date_i18n('j F Y', get_post_modified_time('U', false, $id));
    $satir = '<p class="capa-editor-bilgi">Son güncelleme: <time datetime="'
        . esc_attr(get_post_modified_time('c', false, $id)) . '">' . esc_html($tarih) . '</time>'
        . ' · Editör: Dr. Dt. Semra Can Erkesen · '
        . '<a href="mailto:info@capaortodonti.com">info@capaortodonti.com</a></p>';
    return $content . $satir;
}, 15);
