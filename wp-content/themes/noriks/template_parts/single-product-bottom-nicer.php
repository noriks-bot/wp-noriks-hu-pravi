<?php
/* Bütyökkorrigáló (bunion) és ortopédiai hátöv (ortopas): saját why-szekciók.
   NINCS return — utána a közös értékelés-rendszer + GYIK fut le (a többi
   why-szekció típusonként van kapuzva, így ezekre a termékekre nem jelenik meg). */
if ( function_exists( 'noriks_is_type' ) ) {
    if ( noriks_is_type( 'bunion' ) ) {
        get_template_part( 'template_parts/product-bottom/why-bunion' );
    } elseif ( noriks_is_type( 'ortopas' ) ) {
        get_template_part( 'template_parts/product-bottom/why-ortopas' );
    } elseif ( noriks_is_type( 'fisiorest' ) ) {
        get_template_part( 'template_parts/product-bottom/why-fisiorest' );
    } elseif ( noriks_is_type( 'norikshers' ) ) {
        get_template_part( 'template_parts/product-bottom/why-norikshers' );
    } elseif ( noriks_is_type( 'leakboxers' ) ) {
        get_template_part( 'template_parts/product-bottom/why-leakboxers' );
    } elseif ( noriks_is_type( 'kompresijske-majice' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kompresijske-majice' );
    } elseif ( noriks_is_type( 'kneefix' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kneefix' );
    } elseif ( noriks_is_type( 'controlpro' ) ) {
        get_template_part( 'template_parts/product-bottom/why-controlpro' );
    } elseif ( noriks_is_type( 'kidsnest' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kidsnest' );
    } elseif ( noriks_is_type( 'ortopedski-jastuk' ) ) {
        get_template_part( 'template_parts/product-bottom/why-ortopedski-jastuk' );
    } elseif ( noriks_is_type( 'cloath' ) ) {
        get_template_part( 'template_parts/product-bottom/why-cloath' );
    } elseif ( noriks_is_type( 'cloud' ) ) {
        get_template_part( 'template_parts/product-bottom/why-cloud' );
    } elseif ( noriks_is_type( 'hyd' ) ) {
        get_template_part( 'template_parts/product-bottom/why-hyd' );
    } elseif ( noriks_is_type( 'snug' ) ) {
        get_template_part( 'template_parts/product-bottom/why-snug' );
    } elseif ( noriks_is_type( 'kompwom' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kompwom' );
    } elseif ( noriks_is_type( 'bowl' ) ) {
        get_template_part( 'template_parts/product-bottom/why-bowl' );
    } elseif ( noriks_is_type( 'mamabelt' ) ) {
        get_template_part( 'template_parts/product-bottom/why-mamabelt' );
    } elseif ( noriks_is_type( 'winecooler' ) ) {
        get_template_part( 'template_parts/product-bottom/why-winecooler' );
    } elseif ( noriks_is_type( 'pal' ) ) {
        get_template_part( 'template_parts/product-bottom/why-pal' );
    } elseif ( noriks_is_type( 'red' ) ) {
        get_template_part( 'template_parts/product-bottom/why-red' );
    } elseif ( noriks_is_type( 'kneeheat' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kneeheat' );
    } elseif ( noriks_is_type( 'slabproof' ) ) {
        get_template_part( 'template_parts/product-bottom/why-slabproof' );
    } elseif ( noriks_is_type( 'tradesman' ) ) {
        get_template_part( 'template_parts/product-bottom/why-tradesman' );
    } elseif ( noriks_is_type( 'shiftclog' ) ) {
        get_template_part( 'template_parts/product-bottom/why-shiftclog' );
    } elseif ( noriks_is_type( 'shapeshorts' ) ) {
        get_template_part( 'template_parts/product-bottom/why-shapeshorts' );
    } elseif ( noriks_is_type( 'tank' ) ) {
        get_template_part( 'template_parts/product-bottom/why-tank' );
    } elseif ( noriks_is_type( 'utilitypants' ) ) {
        get_template_part( 'template_parts/product-bottom/why-utilitypants' );
    } elseif ( noriks_is_type( 'puretitan' ) ) {
        get_template_part( 'template_parts/product-bottom/why-puretitan' );
    } elseif ( noriks_is_type( 'gordura' ) ) {
        get_template_part( 'template_parts/product-bottom/why-gordura' );
    } elseif ( noriks_is_type( 'leash' ) ) {
        get_template_part( 'template_parts/product-bottom/why-leash' );
    } elseif ( noriks_is_type( 'kneesleeve' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kneesleeve' );
    } elseif ( noriks_is_type( 'grandpa' ) ) {
        get_template_part( 'template_parts/product-bottom/why-grandpa' );
    } elseif ( noriks_is_type( 'straw' ) ) {
        get_template_part( 'template_parts/product-bottom/why-straw' );
    } elseif ( noriks_is_type( 'slim' ) ) {
        get_template_part( 'template_parts/product-bottom/why-slim' );
    }
}
?>
<?php if ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice') ): ?>
<?php
// Compression socks: demo + comparison + benefits + UGC (assets in img/ and img/kompresijske-videos/).
$kn_dir_path = get_template_directory() . '/img/';
$kn_dir_uri  = get_template_directory_uri() . '/img/';
$kn_matches  = glob( $kn_dir_path . 'kompresijske*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE );
$kn_matches  = is_array( $kn_matches ) ? $kn_matches : array();
sort( $kn_matches );
$kn_img_1       = isset( $kn_matches[0] ) ? ( $kn_dir_uri . rawurlencode( basename( $kn_matches[0] ) ) ) : '';
$kn_placeholder = '<div style="width:100%;aspect-ratio:1/1;background:#f1f1f1;"></div>';
$knv = get_template_directory_uri() . '/img/kompresijske-videos/';
?>
<!-- Így működik a gyakorlatban (product demo videos, autoplay on view) — FIRST -->
<section class="why-section knc-demo">
  <div class="knc-demo-wrap">
    <h2 class="knc-demo-title">Így működik a gyakorlatban</h2>
    <div class="knc-demo-grid">
      <video class="knc-lazyvid" data-src="<?php echo esc_url( $knv ); ?>demo-1.mp4" poster="<?php echo esc_url( $knv ); ?>demo-1-poster.jpg" muted loop playsinline preload="none"></video>
      <video class="knc-lazyvid" data-src="<?php echo esc_url( $knv ); ?>demo-2.mp4" poster="<?php echo esc_url( $knv ); ?>demo-2-poster.jpg" muted loop playsinline preload="none"></video>
      <video class="knc-lazyvid" data-src="<?php echo esc_url( $knv ); ?>demo-3.mp4" poster="<?php echo esc_url( $knv ); ?>demo-3-poster.jpg" muted loop playsinline preload="none"></video>
      <video class="knc-lazyvid" data-src="<?php echo esc_url( $knv ); ?>demo-4.mp4" poster="<?php echo esc_url( $knv ); ?>demo-4-poster.jpg" muted loop playsinline preload="none"></video>
    </div>
  </div>
</section>
<!-- Compression socks: NORIKS vs. others comparison -->
<section class="why-section knc-compare-section">
  <div class="knc-compare-wrap">
    <h2 class="knc-compare-title">NORIKS vs. a többiek</h2>
    <div class="knc-table-scroll">
      <table class="knc-table">
        <thead>
          <tr>
            <th class="knc-feat"></th>
            <th class="knc-comp">Klasszikus zoknik<span>(Bauerfeind, medi…)</span></th>
            <th class="knc-comp">TV-zoknik<span>(Zip Sox &amp; Co.)</span></th>
            <th class="knc-us">NORIKS<em class="knc-badge">1. sz.</em></th>
          </tr>
        </thead>
        <tbody>
          <tr><td>Orvosi kompresszió</td><td class="ok">✓</td><td class="no">✕</td><td class="us ok">✓</td></tr>
          <tr><td>Cipzár a könnyű felvételhez</td><td class="no">✕</td><td class="ok">✓</td><td class="us ok">✓</td></tr>
          <tr><td>Önálló felvétel segítség nélkül</td><td class="no">✕</td><td class="mid">~</td><td class="us ok">✓</td></tr>
          <tr><td>Megerősített cipzár, sosem akad be</td><td class="mid">—</td><td class="no">✕</td><td class="us ok">✓</td></tr>
          <tr><td>Lélegző anyag</td><td class="mid">~</td><td class="no">✕</td><td class="us ok">✓</td></tr>
          <tr><td>Egész napos kényelem (+12 óra)</td><td class="mid">~</td><td class="no">✕</td><td class="us ok">✓</td></tr>
          <tr><td>30 napos pénzvisszafizetési garancia</td><td class="no">✕</td><td class="no">✕</td><td class="us ok">✓</td></tr>
          <tr class="knc-price"><td>Ár páronként</td><td>34.000 Ft-tól</td><td>~6.000 Ft</td><td class="us">9.330 Ft-tól</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>
<style>
  .knc-compare-section { background:#fff; padding:30px 0 40px; }
  .knc-compare-wrap { max-width:940px; margin:0 auto; padding:0 16px; }
  .knc-compare-title { text-align:center; font-size:clamp(24px,3vw,34px); font-weight:700; color:#111; margin:0 0 24px; }
  .knc-table-scroll { border-radius:16px; overflow:hidden; box-shadow:0 12px 34px rgba(18,48,90,.12); border:1px solid #edf0f4; }
  .knc-table { width:100%; border-collapse:collapse; table-layout:fixed; margin:0 !important; }
  .knc-table th, .knc-table td { padding:15px 12px; text-align:center; font-size:15px; }
  .knc-table thead th { color:#fff; font-weight:700; vertical-align:middle; font-size:14px; }
  .knc-table thead th:first-child { width:34%; background:#fff; }
  .knc-table .knc-comp { background:#767676; }
  .knc-table .knc-comp span { display:block; font-weight:400; font-size:11.5px; opacity:.8; margin-top:3px; }
  .knc-table .knc-us { background:#111; }
  .knc-badge { display:inline-block; margin-left:6px; background:#fff; color:#111; font-style:normal; font-weight:700; font-size:10.5px; padding:2px 8px; border-radius:999px; vertical-align:middle; }
  .knc-table tbody td:first-child { text-align:left; font-weight:600; color:#111; font-size:14px; line-height:1.3; padding-left:18px; }
  .knc-table tbody tr { border-bottom:1px solid #eef0f4; }
  .knc-table tbody tr:nth-child(even) { background:#fafbfc; }
  .knc-table td.ok { color:#1a9e5f; font-size:19px; font-weight:700; }
  .knc-table td.no { color:#cdd2da; font-size:18px; }
  .knc-table td.mid { color:#e0a52e; font-size:18px; font-weight:700; }
  .knc-table td.us { background:#f3f3f3 !important; }
  .knc-table td.us.ok { color:#1a9e5f; }
  .knc-table .knc-price td { font-weight:700; color:#4a5568; }
  .knc-table .knc-price td:first-child { color:#1e2a3a; }
  .knc-table .knc-price td.us { color:#111; font-size:16px; }
  @media (max-width:640px){
    .knc-table th, .knc-table td { padding:12px 6px; font-size:13px; }
    .knc-table thead th { font-size:12px; }
    .knc-table thead th:first-child { width:40%; }
    .knc-table tbody td:first-child { font-size:12px; padding-left:10px; }
    .knc-badge { display:block; margin:4px auto 0; width:-moz-max-content; width:max-content; }
  }
</style>

<!-- Miért kompressziós zokni? (előnyök) -->
<section class="why-section">
  <div style="max-width: 1440px;" class="container why-container">
    <div class="why-col">
      <div class="video-wrapper">
        <?php if ( $kn_img_1 ) : ?>
          <img loading="lazy" decoding="async" style="width:100%; aspect-ratio:1/1; object-fit:cover;" src="<?php echo esc_url( $kn_img_1 ); ?>" alt="Kompressziós zokni">
        <?php else : echo $kn_placeholder; endif; ?>
      </div>
    </div>
    <div class="why-col why-content">
      <h2 style="color: #222; text-align:left; margin-left: 20px; font-family: 'Barlow', sans-serif; color:#222223;">
        MIÉRT KOMPRESSZIÓS ZOKNI?
      </h2>
      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Jobb vérkeringés, kevesebb fáradtság</strong></p>
        <p class="description">A fokozatos kompresszió gyengéden serkenti a szív felé irányuló véráramlást, csökkenti a lábak nehézség- és fáradtságérzetét, és segít, hogy a lábak a leghosszabb napon is könnyűek maradjanak.</p>
      </div>
      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Kevesebb duzzanat</strong></p>
        <p class="description">Ideális hosszú utazásokhoz, hosszan tartó álláshoz vagy üléshez. Az egyenletes nyomás csökkenti a folyadék-visszatartást, valamint a boka és a vádli duzzanatát.</p>
      </div>
      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Érezhető támogatás</strong></p>
        <p class="description">Az anatómiai szabás a helyén tartja a zoknit, felül nem szorít. Feszes, mégis kényelmes támogatás érzése egész nap.</p>
      </div>
    </div>
  </div>
</section>

<!-- Mit mondanak vásárlóink (UGC testimonial videos, load on click) -->
<section class="why-section knc-ugc">
  <div class="knc-ugc-wrap">
    <h2 class="knc-ugc-title">Mit mondanak vásárlóink</h2>
    <div class="knc-ugc-grid">
      <div class="knc-ugc-item" data-src="<?php echo esc_url( $knv ); ?>review-1-hu.mp4"><video class="knc-ugc-video" poster="<?php echo esc_url( $knv ); ?>review-1-hu-poster.jpg" preload="none" playsinline></video><span class="knc-ugc-play" aria-label="Play"></span></div>
      <div class="knc-ugc-item" data-src="<?php echo esc_url( $knv ); ?>review-2-hu.mp4"><video class="knc-ugc-video" poster="<?php echo esc_url( $knv ); ?>review-2-hu-poster.jpg" preload="none" playsinline></video><span class="knc-ugc-play" aria-label="Play"></span></div>
      <div class="knc-ugc-item" data-src="<?php echo esc_url( $knv ); ?>review-3-hu.mp4"><video class="knc-ugc-video" poster="<?php echo esc_url( $knv ); ?>review-3-hu-poster.jpg" preload="none" playsinline></video><span class="knc-ugc-play" aria-label="Play"></span></div>
    </div>
  </div>
</section>

<style>
  .knc-demo { background:#f4f4f4; padding:30px 0 22px; }
  .knc-demo-wrap, .knc-ugc-wrap { max-width:1100px; margin:0 auto; padding:0 16px; }
  .knc-demo-title { text-align:center; font-size:clamp(22px,3vw,30px); font-weight:700; color:#222; margin:0 0 22px; }
  .knc-demo-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; }
  .knc-lazyvid { width:100%; aspect-ratio:9/16; object-fit:cover; border-radius:8px; background:#eceae4; display:block; }
  .knc-ugc { background:#fff; padding:34px 0 42px; }
  .knc-ugc-title { text-align:center; font-size:clamp(22px,3vw,30px); font-weight:700; color:#222; margin:0 0 24px; }
  .knc-ugc-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:18px; max-width:820px; margin:0 auto; }
  .knc-ugc-item { position:relative; aspect-ratio:9/16; border-radius:8px; overflow:hidden; background:#0d2444; cursor:pointer; }
  .knc-ugc-item video { width:100%; height:100%; object-fit:cover; display:block; }
  .knc-ugc-play { position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); width:56px; height:56px; border-radius:50%; background:rgba(255,255,255,.92); }
  .knc-ugc-play::after { content:""; position:absolute; top:50%; left:54%; transform:translate(-50%,-50%); border-style:solid; border-width:11px 0 11px 18px; border-color:transparent transparent transparent #111; }
  @media (max-width:768px){
    .knc-demo-grid { grid-template-columns:repeat(2,1fr); gap:10px; }
  }
  @media (max-width:560px){
    .knc-ugc-grid { grid-template-columns:1fr; max-width:320px; }
  }
</style>

<script>
(function(){
  var lazy = document.querySelectorAll('.knc-lazyvid');
  if ('IntersectionObserver' in window && lazy.length){
    var io = new IntersectionObserver(function(entries){
      entries.forEach(function(en){
        var v = en.target;
        if (en.isIntersecting){
          if (!v.src){ v.src = v.dataset.src; }
          var p = v.play(); if (p && p.catch) p.catch(function(){});
        } else { v.pause(); }
      });
    }, { threshold:0.25 });
    lazy.forEach(function(v){ io.observe(v); });
  } else {
    lazy.forEach(function(v){ if(!v.src){ v.src = v.dataset.src; v.play&&v.play(); } });
  }
  document.querySelectorAll('.knc-ugc-item').forEach(function(item){
    item.addEventListener('click', function(){
      if (item.dataset.loaded) return;
      item.dataset.loaded = '1';
      var play = item.querySelector('.knc-ugc-play'); if (play) play.remove();
      var v = item.querySelector('.knc-ugc-video');
      if (!v){ v = document.createElement('video'); v.className = 'knc-ugc-video'; item.appendChild(v); }
      v.src = item.dataset.src; v.controls = true; v.autoplay = true; v.playsInline = true; v.preload = 'auto';
      var p = v.play(); if (p && p.catch) p.catch(function(){});
    });
  });
})();
</script>
<?php endif; ?>

<?php if ( has_term( array( 'kezdocsomag','orto-kezdocsomag', 'paketo-ekkinisis', 'starter-pack' ), 'product_cat', get_the_id() ) ) : ?>
<section class="why-section">
    <div style="max-width: 1440px;" class="container why-container">
        <!-- Left Video -->
        <div class="why-col">
            <div class="video-wrapper">
                <img style="" src="https://noriks.com/hu/wp-content/uploads/2026/02/starter-1_hu.png">
            </div>
        </div>
        <!-- Right Content -->
        <div class="why-col why-content">
            <h2 style="color: #222; text-align:left; margin-left: 20px; font-family: 'Barlow', sans-serif; color:#222223;">
                MIÉRT VÁLASZTJÁK AZ EMBEREK A KEZDŐCSOMAGOT?
            </h2>
            <div style="margin-left: 20px;" class="why-point">
                <p style=" font-style: italic; line-height: 1.2;" ><strong>"Azért vettem meg, mert nem voltam biztos benne, hogy jól fog állni."</strong><span style="font-weight:normal;"> Márk - Budapest</span></p>
                <p class="description">Sok vásárló a kezdőcsomaggal kezdi, mert először ki akarják próbálni, hogyan áll a NORIKS és hogyan viselkedik hordás közben. Egy póló és egy boxeralsó elég a döntéshez, nagy befektetés nélkül.</p>
            </div>
            <div style="margin-left: 20px;" class="why-point">
                <p style=" font-style: italic; line-height: 1.2;" ><strong>"Az első viselés után rögtön rendeltem még."</strong><span style="font-weight:normal;"> Péter - Debrecen</span></p>
                <p class="description">A vásárlók több mint 95%-a újra rendel a kezdőcsomag után. Nem azért, mert ezt tervezték, hanem mert már az első nap érzik a különbséget a szabásban, a kényelemben és a minőségben.</p>
            </div>
            <div style="margin-left: 20px;" class="why-point">
                <p style=" font-style: italic; line-height: 1.2;" ><strong>"Az anyag és a fazon meggyőzött."</strong><span style="font-weight:normal;"> Gábor - Szeged</span></p>
                <p class="description">A póló és a boxeralsó puha, könnyű és kellemes a bőrön. A kezdőcsomag a leggyakoribb ok, amiért a NORIKS gyorsan a mindennapi ruhatár részévé válik.</p>
            </div>
        </div>
    </div>
</section>

<section style="background: white;" class="why-section">
    <div style="max-width: 1440px;" class="container why-container">
        <!-- Left Video -->
        <div class="why-col">
            <div class="video-wrapper">
                <img style="" src="https://noriks.com/hu/wp-content/uploads/2026/02/starter-2_hu.png">
            </div>
        </div>
        <!-- Right Content -->
        <div class="why-col why-content">
            <h2 style="color: #222; text-align:left; margin-left: 20px; font-family: 'Barlow', sans-serif; color:#222223;">
                KOMBINÁCIÓ, AMIT MINDEN NAP VISELSZ
            </h2>
            <div style="margin-left: 20px;" class="why-point">
                <p><strong>Egész napos kényelemre tervezve</strong></p>
                <p class="description">A póló és a boxeralsó reggeltől estig való viselésre készült, beállítások és kellemetlenségek nélkül. Minden a helyén marad, nem szorít, és egész nap szabad mozgást tesz lehetővé.</p>
            </div>
            <div style="margin-left: 20px;" class="why-point">
                <p><strong>Fazon, amely együttműködik a testtel</strong></p>
                <p class="description">A póló szabása kiemeli a felsőtestet, míg a boxeralsó elegendő helyet és stabilitást biztosít anélkül, hogy felcsúszna. Az eredmény egy magabiztos, laza érzés és ápolt megjelenés minden helyzetben.</p>
            </div>
            <div style="margin-left: 20px;" class="why-point">
                <p><strong>Minőség, amit rögtön érzel</strong></p>
                <p class="description">Az anyagok puhák, légáteresztőek és kellemesek a bőrön, anélkül hogy mosás után elveszítenék formájukat. Már az első viseléskor világos, miért válik ez a kombináció gyorsan a mindennapi ruhatár részévé.</p>
            </div>
        </div>
    </div>
</section>

<section class="why-section">
    <div style="max-width: 1440px;" class="container why-container">
        <!-- Left Video -->
        <div class="why-col">
            <div class="video-wrapper">
                <img style="" src="https://noriks.com/hu/wp-content/uploads/2026/02/starter-3_hu.png">
            </div>
        </div>
        <!-- Right Content -->
        <div class="why-col why-content">
            <h2 style="color: #222; text-align:left; margin-left: 20px; font-family: 'Barlow', sans-serif; color:#222223;">
                A LEGKÖNNYEBB ÉS LEGBIZTONSÁGOSABB KEZDÉS
            </h2>
            <div style="margin-left: 20px;" class="why-point">
                <p><strong>Minimális kockázat</strong></p>
                <p class="description">Mert lehetővé teszi, hogy megismerd a minőséget nagy befektetés nélkül. Ahelyett, hogy előre sok darabot vennél, kapsz egy pólót és egy boxeralsót - pont eleget ahhoz, hogy lásd, hogyan áll, hogyan viselkedik és milyen az anyag.</p>
            </div>
            <div style="margin-left: 20px;" class="why-point">
                <p><strong>A tökéletes módja a kezdésnek</strong></p>
                <p class="description">A kezdőcsomag első élményként jött létre, nem készletként. Vásárlónként csak egyszer érhető el speciális áron, így a döntés egyszerű és gondolkodás nélküli.</p>
            </div>
            <div style="margin-left: 20px;" class="why-point">
                <p><strong>Élmény, amihez visszatérsz</strong></p>
                <p class="description">A legtöbb férfi a NORIKS-nál marad, mert felismeri a különbséget a szabásban, a kényelemben és a minőségben. De az első lépés pontosan ez - minimális kockázat, tiszta benyomás.</p>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ( has_term( array( 'polok', 'orto-polok', 'szettek', 't-shirts', 'blouzakia', 'orto-majica-darila' ), 'product_cat', get_the_id() ) || has_term( array('sady', 'set', 'seta', 'bundles'), 'product_cat', get_the_id() )) : ?>
    <?php // Nove sekcije (2026-10-28). Prejsnje why bloke in primerjalno tabelo
    //     zamenja why-majice.php; pogoj ostaja nespremenjen.
    include get_template_directory() . '/template_parts/product-bottom/why-majice.php'; ?>
<?php endif; ?>

<!-- here we include new file BOXERIRICE-->
<?php if ( has_term( array( 'boxerek', 'orto-boxeralsok', 'mpoxerakia', 'boxers', 'boxerakia' ), 'product_cat', get_the_ID() ) && !has_term( 'black-friday', 'product_cat', get_the_ID() ) ): ?>
    <?php // Nove sekcije (2026-10-28). Prejsnje why bloke in primerjalno tabelo
    //     zamenja why-bokserice.php; pogoj ostaja nespremenjen.
    include get_template_directory() . '/template_parts/product-bottom/why-bokserice.php'; ?>
<?php endif; ?>
<!-- end BOXERICE -->

<style>
.most-popular {
    padding-top: 20px;
}
</style>







<style>
.comparison-section-gray {
    border-radius: 5px;
}

.comparison-intro-gray {
    margin-bottom: 0;
}
</style>

<div style="background: #f9f9f9; padding-top: 30px;" >
    <section style="background: #f9f9f9; max-width: 1440px;" class="comparison-section comparison-section-gray">
        <div style="background: #f9f9f9;padding: 0;padding-left: 10px; padding-right: 10px;" class="comparison-intro comparison-intro-gray ">
            <!--<h4 style="" class="highlight"><?php echo get_field("singlepp_content_standard_reviews_t1","options"); ?></h4>-->
            <h1 style="color:black; margin-bottom: 4px;">
            <?php if ( function_exists('noriks_is_type') && noriks_is_type('tank') ): ?>Nem csak Önnek van elege a vállba vágó pántokból.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') ): ?>Nem csak Önnek van szüksége olyan munkanadrágra, amely egész nap bírja.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('puretitan') ): ?>Nem csak Ön unja, hogy odaégett ételt súroljon, és kétévente új serpenyőt vegyen.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('gordura') ): ?>Nem csak Ön keres olyan bodyt, amely nem látszik a ruha alatt.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('grandpa') ): ?>Nem Ön az egyetlen, aki fázik a pályán – és aki szereti a jó poént.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('straw') ): ?>Nem Ön az egyetlen, aki nem tudja, mit inna, ha a csapból egyszer csak nem folyna tiszta víz.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('leash') ): ?>Nem csak Önnek esett már le, maradt az asztalon vagy tűnt el a tömegben a telefonja.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') ): ?>Nem csak Ön szeretne stabilabb térdet edzés közben.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') ): ?>Nem csak Önnek áll rosszul az ing és a póló a has miatt.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') ): ?>Nem Ön az egyetlen, akinek egy hosszú műszak után ég a lába.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('slim') ): ?>Nem csak Ön keres sima vonalat a ruha alatt.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('tradesman') ): ?>Nem csak Ön várja, hogy egy egész műszak után végre kivehesse a lábát a munkabakancsból.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('slabproof') ): ?>Nem csak Önnek ég a lába egy talpon töltött műszak után.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('norikshers') ): ?>
            
            Nem csak te keresed a ráncmentes, sima bőrt.
            <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('bokserice') ): ?>
            
            Nem csak te keresed a tökéletes boxert.
            <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('fisiorest') ): ?>
                Nem vagy egyedül a nyakfeszültség elleni küzdelemben.
            <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('bunion') ): ?>
                Nem vagy egyedül a bütyökfájdalom elleni küzdelemben.
            <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('ortopas') ): ?>
                Nem vagy egyedül a hátfájás elleni küzdelemben.
            <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice') ): ?>
                Nem vagy egyedül a tökéletes kompressziós zokni keresésében.
            <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('leakboxers') ): ?>
                Nem Ön az egyetlen, aki megbízható védelmet keres a vizeletszivárgás ellen.
            <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice') ): ?>
                Nem Ön az egyetlen, aki élesebb sziluettet és jobb testtartást keres.
            <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk') ): ?>
                Nem Ön az egyetlen, aki fájdalommentes ülésre vágyik.
            <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('controlpro') ): ?>Nem ön az egyetlen, akinek a Kegel-gyakorlatok nem hoztak eredményt.
          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kneefix') ): ?>

             Nem Ön az egyetlen, aki stabilabb térdet keres.

            <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('controlpro') ): ?>Férfiak ezrei használják már a NORIKS ControlProt — valódi ellenállás az üresbe szorítás helyett.
          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kneefix') ): ?>Több ezer vásárló hordja már a NORIKS KneeFix rögzítőt a stabilabb térdért – lépcsőn, sétán és hosszú állás közben.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kidsnest') ): ?>
                Nem Ön az egyetlen, aki nyugodt gyermekálmot keres.
            <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('winecooler') ): ?>

            Nem csak Önnek melegszik fel túl gyorsan a bor a pohárban.

            <?php elseif ( !has_term( array( 'bokserice', 'bokserice-sastavi-paket', 'boxerky', 'mpoxerakia', 'boxers', 'boxerakia' ), 'product_cat', get_the_ID() ) ): ?>
                <?php echo get_field("singlepp_content_standard_reviews_t2","options"); ?>
            <?php else: ?>
                Nem vagy egyedül a tökéletes boxeralsó keresésében.
            <?php endif; ?>
            </h1>
            <p class="note" style="color: black; margin-top: 0px; margin-bottom: 5px;"><?php if ( function_exists('noriks_is_type') && noriks_is_type('tank') ): ?>Nők ezrei viselik már a NORIKS Comfort trikót – beépített melltartó merevítő nélkül, széles, puha vállpántok, és nem látszik a melltartó vonala.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') ): ?>Szakemberek ezrei viselik már a NORIKS UtilityPants nadrágot – 4 irányban rugalmas, vízálló, és 10 zsebbel készült az egész munkanapra.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('puretitan') ): ?>Vásárlók ezrei főznek már NORIKS PureTitan serpenyőben – 100% tiszta titán bevonat nélkül, kovácsolt felület, amelyre nem ragad rá az étel.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('gordura') ): ?>Vásárlók ezrei viselik már a NORIKS ShapeBodyt a mindennapi ruháik alatt.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('grandpa') ): ?>Már több ezer síelő hordja a NORIKS Grandpa maszkot – belül polár, nem párásodik tőle a síszemüveg, az arcot pedig mindenki kétszer is megnézi.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('straw') ): ?>Már több ezer család tart NORIKS vízszűrő szívószálat a fiókban, az autóban és a hátizsákban – 0,01 mikronig szűr, áram és lejárati idő nélkül.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('leash') ): ?>Vásárlók ezrei viselik már a NORIKS Leash pántot – a telefon Önhöz rögzítve marad a városban, koncerten és a vízen.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') ): ?>Sportolók ezrei edzenek már NORIKS KneeSleeve térdszorítóban – célzott kompresszió, csúszásgátló szilikon és légáteresztő kötött anyag.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') ): ?>Férfiak ezrei hordják már a NORIKS ShapeShortsot – magas derekú kompressziós rövidnadrágot a laposabb hasért a ruha alatt.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') ): ?>Már vásárlók ezrei hordják a NORIKS ShiftClog klumpát – könnyű, puha talpú és elöl széles.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('slim') ): ?>Nők ezrei hordják már a NORIKS Slimet – alakformáló fehérneműt, amely lesimítja a vonalat, és a helyén marad.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('tradesman') ): ?>Szakik ezrei dolgoznak már NORIKS Tradesman zokniban – puha párnázás, megerősített sarok és boltozatpánt.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('slabproof') ): ?>Szakik ezrei dolgoznak már NORIKS SlabProof zokniban – zónás párnázás ott, ahol a lépés a legerősebben üt, megerősített sarok és orr, és száraz láb az egész műszak alatt.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('norikshers') ): ?>Több ezer nő használja már a NORIKS HERS szilikonos kollagén tapaszokat a simább, feszesebb bőrért.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('bokserice') ): ?>Több ezer férfi hordja már a NORIKS boxert – kényelem, ami egész nap kitart.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('fisiorest') ): ?>Emberek ezrei használják már a NORIKS NeckRelaxet a kisebb nyakfájdalomért és feszültségért – trakció, rezgés és meleg egy eszközben.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('bunion') ): ?>Emberek ezrei használják már a NORIKS bütyökkorrigálót a kisebb fájdalomért és a nagylábujj helyesebb tartásáért – otthon, tévénézés vagy alvás közben.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('ortopas') ): ?>Emberek ezrei viselik már a NORIKS ortopédiai hátövet a kisebb fájdalomért és stabilabb hátért – munka közben, teheremelésnél és hosszú ülés során.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice') ): ?>Több ezer férfi hordja már a NORIKS kompressziós zoknit a könnyebb, pihentebb lábakért – munkában, utazás közben és edzésen.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('leakboxers') ): ?>Több ezer férfi hordja már a NORIKS nedvszívó boxeralsót a szárazságért és az önbizalomért – betétek és pelenkák nélkül.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice') ): ?>Több ezer férfi hordja már a NORIKS kompressziós pólót a kisimított hasért, a jobb testtartásért és a több önbizalomért.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk') ): ?>Vásárlók ezrei használják már a NORIKS ErgoSit ortopéd ülőpárnát a farokcsont-, hát- és csípőfájdalom nélküli ülésért – az autóban, az irodában és otthon.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kidsnest') ): ?>Több ezer szülő cserélte már le a hagyományos párnát a NORIKS KidsNestre – csendesebb éjszakák, orron át légzés és valóban pihentető alvás.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('winecooler') ): ?>Emberek ezrei hűtik már a borukat a NORIKS WineCoolerrel – rozsdamentes acél hűtőrúd kiöntővel, jeges vödör és felvizezett bor nélkül.<?php else: ?><?php echo get_field("singlepp_content_standard_reviews_t3","options"); ?><?php endif; ?></p>
        </div>
    </section>
</div>

<style>
@media (max-width: 768px) {
    .basic-reviews-section {
        padding-left: 0px;
        padding-right: 0px;
    }
    .review .content {
        font-size: 13px;
    }
    .review .info {
        font-size: 13px;
        line-height: 1.3;
    }
    .review {
        padding-bottom: 15px;
        margin-bottom: 16px;
    }
}
</style>

<style>
.loader {
    border: 4px solid #f3f3f3;
    border-top: 4px solid #f5a623;
    border-radius: 50%;
    width: 30px;
    height: 30px;
    animation: spin 0.8s linear infinite;
    margin: 0 auto;
}
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
.extra-review-group {
    opacity: 0;
    transition: opacity 0.5s ease;
}
.extra-review-group.show {
    opacity: 1;
}
</style>

<?php
// ===== CONFIG: LANGUAGE & DATA =====
$reviews_language = get_field("webshop_language", "options");
if (!$reviews_language) {
    $reviews_language = "EN";
}

// Detect if current product belongs to bokserice group
$current_product_id = (function_exists('is_product') && is_product()) ? get_queried_object_id() : get_the_id();
$is_bokserice_page = has_term(
    array( 'boxerky','orto-bokserice', 'bokserice-sastavi-paket', 'bokserice', 'mpoxerakia', 'boxers', 'boxerakia' ),
    'product_cat',
    $current_product_id
);
$is_nogavice_page = ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice', $current_product_id) );
$is_ortopas_page  = ( function_exists('noriks_is_type') && noriks_is_type('ortopas', $current_product_id) );
$is_bunion_page   = ( function_exists('noriks_is_type') && noriks_is_type('bunion', $current_product_id) );
$is_fisiorest_page = ( function_exists('noriks_is_type') && noriks_is_type('fisiorest', $current_product_id) );
$is_norikshers_review_page = ( function_exists('noriks_is_type') && noriks_is_type('norikshers', $current_product_id) );
$is_leakboxers_page = ( function_exists('noriks_is_type') && noriks_is_type('leakboxers', $current_product_id) );
$is_kompmajice_page = ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice', $current_product_id) );
$is_kidsnest_page   = ( function_exists('noriks_is_type') && noriks_is_type('kidsnest', $current_product_id) );
$is_kneefix_page    = ( function_exists('noriks_is_type') && noriks_is_type('kneefix', $current_product_id) );
$is_jastuk_page     = ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk', $current_product_id) );
// Leak boxers / kompresijske majice / kidsnest / ortopedski jastuk take precedence even if they still carry the socks category.
if ( $is_leakboxers_page || $is_kompmajice_page || $is_kidsnest_page || $is_jastuk_page ) { $is_nogavice_page = false; }

// Fallback product name shown in review cards.
$rv_fallback_title = $is_kneefix_page ? 'NORIKS KneeFix térdrögzítő'
                     : ( $is_jastuk_page ? 'NORIKS ErgoSit ortopéd ülőpárna'
                   : ( $is_kidsnest_page ? 'NORIKS KidsNest párna'
                   : ( $is_leakboxers_page ? 'NORIKS nedvszívó boxeralsó'
                   : ( $is_kompmajice_page ? 'NORIKS FIT kompressziós póló'
                   : ( $is_norikshers_review_page ? 'NORIKS HERS'
                   : ( $is_fisiorest_page ? 'NORIKS | NeckRelax'
                   : ( $is_bunion_page ? 'NORIKS | Bütyökkorrigáló'
                   : ( $is_ortopas_page ? 'NORIKS | Ortopédiai hátöv'
                   : ( $is_nogavice_page ? 'Kompressziós zokni cipzárral' : 'Egy Szürke Póló' ) ) ) ) ) ) ) ) );
  if ( function_exists('noriks_is_type') && noriks_is_type('controlpro') ) { $rv_fallback_title = 'NORIKS ControlPro medencefenék tréner'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('hyd') ) { $rv_fallback_title = 'NORIKS HYD'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('cloud') ) { $rv_fallback_title = 'NORIKS Cloud'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('cloath') ) { $rv_fallback_title = 'NORIKS DuoDry'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('snug') ) { $rv_fallback_title = 'NORIKS Snug egésztest párna'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('kompwom') ) { $rv_fallback_title = 'NORIKS FIT Woman formázó póló'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('pal') ) { $rv_fallback_title = 'NORIKS Pal sétabot'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('bowl') ) { $rv_fallback_title = 'NORIKS Bowl ortopéd kutyatál'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('mamabelt') ) { $rv_fallback_title = 'NORIKS MamaBelt | Biztonsági öv kismamáknak az autóban'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('winecooler') ) { $rv_fallback_title = 'NORIKS WineCooler borhűtő rúd'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('red') ) { $rv_fallback_title = 'NORIKS RedRelief vörösfény-terápia'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('kneeheat') ) { $rv_fallback_title = 'NORIKS KneeHeat térdmelegítő és masszírozó'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('slabproof') ) { $rv_fallback_title = 'NORIKS SlabProof™ munkazokni'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('tradesman') ) { $rv_fallback_title = 'NORIKS Tradesman munkazokni'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') ) { $rv_fallback_title = 'NORIKS ShiftClog | Munkaklumpa puha talppal'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') ) { $rv_fallback_title = 'NORIKS ShapeShorts | Magas derekú férfi kompressziós rövidnadrág'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('tank') ) { $rv_fallback_title = 'NORIKS Comfort | Trikó beépített melltartóval'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') ) { $rv_fallback_title = 'NORIKS UtilityPants | Rugalmas, vízálló munkanadrág 10 zsebbel'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('puretitan') ) { $rv_fallback_title = 'NORIKS PureTitan | Serpenyő 100% tiszta titánból'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('gordura') ) { $rv_fallback_title = 'NORIKS ShapeBody | Alakformáló body'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('leash') ) { $rv_fallback_title = 'NORIKS Leash | Visszahúzódó biztonsági telefonpánt acélkábellel'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') ) { $rv_fallback_title = 'NORIKS KneeSleeve | Kompressziós térd- és lábszorító (pár)'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('grandpa') ) { $rv_fallback_title = 'NORIKS Grandpa | símaszk élethű arccal'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('straw') ) { $rv_fallback_title = 'NORIKS AquaStraw | Vészhelyzeti vízszűrő szívószál szűrőkészlettel'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('slim') ) { $rv_fallback_title = 'NORIKS Slim alakformáló bugyi'; }

// Include review pools (own pool per product group)
if ( function_exists('noriks_is_type') && noriks_is_type('snug') ) {
  include get_stylesheet_directory() . '/auto_reviews/HU_snug.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('kompwom') ) {
  include get_stylesheet_directory() . '/auto_reviews/HU_kompwom.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('bowl') ) {
  include get_stylesheet_directory() . '/auto_reviews/HU_bowl.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('mamabelt') ) {
  include get_stylesheet_directory() . '/auto_reviews/HU_mamabelt.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('winecooler') ) {
  include get_stylesheet_directory() . '/auto_reviews/HU_winecooler.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('pal') ) {
  include get_stylesheet_directory() . '/auto_reviews/HU_pal.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('red') ) {
  include get_stylesheet_directory() . '/auto_reviews/HU_red.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('kneeheat') ) {
  include get_stylesheet_directory() . '/auto_reviews/HU_kneeheat.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('slabproof') ) {
  include get_stylesheet_directory() . '/auto_reviews/HU_slabproof.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('tradesman') ) {
  include get_stylesheet_directory() . '/auto_reviews/HU_tradesman.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') ) {
  include get_stylesheet_directory() . '/auto_reviews/HU_shiftclog.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') ) {
  include get_stylesheet_directory() . '/auto_reviews/HU_shapeshorts.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('tank') ) {
    include get_stylesheet_directory() . '/auto_reviews/HU_tank.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') ) {
    include get_stylesheet_directory() . '/auto_reviews/HU_utilitypants.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('puretitan') ) {
    include get_stylesheet_directory() . '/auto_reviews/HU_puretitan.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('gordura') ) {
    include get_stylesheet_directory() . '/auto_reviews/HU_gordura.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('leash') ) {
    include get_stylesheet_directory() . '/auto_reviews/HU_leash.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') ) {
    include get_stylesheet_directory() . '/auto_reviews/HU_kneesleeve.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('grandpa') ) {
    include get_stylesheet_directory() . '/auto_reviews/HU_grandpa.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('straw') ) {
    include get_stylesheet_directory() . '/auto_reviews/HU_straw.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('slim') ) {
  include get_stylesheet_directory() . '/auto_reviews/HU_slim.php';
} else
if ( function_exists('noriks_is_type') && noriks_is_type('hyd') ) {
    include get_stylesheet_directory() . '/auto_reviews/HU_hyd.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('cloud') ) {
    include get_stylesheet_directory() . '/auto_reviews/HU_cloud.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('cloath') ) {
    include get_stylesheet_directory() . '/auto_reviews/HU_cloath.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('controlpro') ) {
    include get_stylesheet_directory() . '/auto_reviews/HU_controlpro.php';
} elseif ( $is_jastuk_page ) {
    include get_stylesheet_directory() . '/auto_reviews/HU_ortopedski_jastuk.php';
} elseif ( $is_kneefix_page ) {
  include get_stylesheet_directory() . '/auto_reviews/HU_kneefix.php';
} elseif ( $is_kidsnest_page ) {
    include get_stylesheet_directory() . '/auto_reviews/HU_kidsnest.php';
} elseif ( $is_leakboxers_page ) {
    include get_stylesheet_directory() . '/auto_reviews/HU_leakboxers.php';
} elseif ( $is_kompmajice_page ) {
    include get_stylesheet_directory() . '/auto_reviews/HU_kompresijske-majice.php';
} elseif ( $is_norikshers_review_page ) {
    include get_stylesheet_directory() . '/auto_reviews/HU_norikshers.php';
} elseif ( $is_fisiorest_page ) {
    include get_stylesheet_directory() . '/auto_reviews/HU_fisiorest.php';
} elseif ( $is_bunion_page ) {
    include get_stylesheet_directory() . '/auto_reviews/HU_bunion.php';
} elseif ( $is_ortopas_page ) {
    include get_stylesheet_directory() . '/auto_reviews/HU_ortopas.php';
} elseif ( $is_nogavice_page ) {
    include get_stylesheet_directory() . '/auto_reviews/HU_nogavice.php';
} elseif ( ! $is_bokserice_page ) {
    include get_stylesheet_directory() . '/auto_reviews/'.$reviews_language.'.php';
} else {
    include get_stylesheet_directory() . '/auto_reviews/'.$reviews_language.'_bokserice.php';
}
include get_stylesheet_directory() . '/auto_reviews/'.$reviews_language.'-2.php';

// Ensure arrays exist
$auto_reviews_en   = is_array($auto_reviews_en) ? $auto_reviews_en : [];
$auto_reviews_ship = isset($auto_reviews_ship) && is_array($auto_reviews_ship) ? $auto_reviews_ship : [];

// ===== HELPERS: STABLE DAILY RANDOMIZATION =====

/**
 * Get WP/Woo timezone (fallback Europe/Ljubljana).
 */
function reviews_wp_tz(): DateTimeZone {
    $tz_string = function_exists('wp_timezone_string')
        ? wp_timezone_string()
        : (get_option('timezone_string') ?: 'Europe/Ljubljana');
    return new DateTimeZone($tz_string ?: 'Europe/Ljubljana');
}

/**
 * Deterministic "random" integer in [0, $mod-1] from a seed string.
 */
function stable_mod_index(string $seed, int $mod): int {
    if ($mod <= 0) return 0;
    $h = substr(sha1($seed), 0, 8); // 32-bit slice
    $n = hexdec($h);
    return (int) ($n % $mod);
}

/**
 * Deterministic shuffle based on a seed string. (Stable for a given seed.)
 */
function shuffle_with_seed(array $arr, string $seed): array {
    if (empty($arr)) return $arr;
    $keys = array_keys($arr);
    usort($keys, function($a, $b) use ($seed) {
        $ha = sha1($seed . ':' . $a);
        $hb = sha1($seed . ':' . $b);
        return strcmp($ha, $hb);
    });
    $out = [];
    foreach ($keys as $k) {
        $out[] = $arr[$k];
    }
    return $out;
}

/**
 * Build/caches a pool of products: [['title'=>..., 'url'=>...], ...]
 */
function get_wc_product_pool(
    $transient_key = 'reviews_product_pool_cache_v4',
    $ttl = 12 * HOUR_IN_SECONDS
) {
    if ( ! function_exists( 'wc_get_products' ) ) {
        return [];
    }

    $product_id = 0;
    if ( function_exists( 'is_product' ) && is_product() ) {
        $product_id = get_queried_object_id();
    }

    $is_bokserice = false;
    $is_nogavice  = false;
    $is_ortopas   = false;
    $is_bunion    = false;
    $is_fisiorest = false;
    $is_norikshers = false;
    $is_kidsnest  = false;
    $is_jastuk    = false;
    if ( $product_id ) {
        $is_bokserice = has_term(
            array( 'bokserice','orto-bokserice', 'bokserice-sastavi-paket', 'boxerky', 'mpoxerakia', 'boxers', 'boxerakia' ),
            'product_cat',
            $product_id
        );
        $is_nogavice = ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice', $product_id) );
        $is_ortopas  = ( function_exists('noriks_is_type') && noriks_is_type('ortopas', $product_id) );
        $is_bunion   = ( function_exists('noriks_is_type') && noriks_is_type('bunion', $product_id) );
        $is_fisiorest = ( function_exists('noriks_is_type') && noriks_is_type('fisiorest', $product_id) );
        $is_norikshers = ( function_exists('noriks_is_type') && noriks_is_type('norikshers', $product_id) );
        $is_kidsnest  = ( function_exists('noriks_is_type') && noriks_is_type('kidsnest', $product_id) );
        $is_jastuk    = ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk', $product_id) );
        if ( $is_kidsnest || $is_jastuk ) { $is_nogavice = false; }
    }

      /* Kljuc se izpelje iz tipa izdelka — rocni seznam zastavic je zaostajal
         za vejami in je npr. KneeFixu stregel predpomnjeni bazen majic. */
      $noriks_key_type = 'all';
      if ( function_exists( 'noriks_is_type' ) ) {
          foreach ( array( 'kneefix', 'kidsnest', 'ortopedski-jastuk', 'leakboxers', 'kompresijske-majice', 'norikshers', 'fisiorest', 'bunion', 'ortopas', 'kompresijske-nogavice', 'nosilka', 'controlpro', 'dental', 'hairmagic', 'norikshersbrush', 'noriks-cards', 'cloath', 'bra', 'hyd', 'snore', 'cloud', 'bokserice' ) as $t ) {
              if ( noriks_is_type( $t, $product_id ) ) { $noriks_key_type = $t; break; }
          }
      }
      $cache_key = $transient_key . '_' . $noriks_key_type;

    if ( function_exists( 'get_transient' ) ) {
        $cached = get_transient( $cache_key );
        if ( ! empty( $cached ) && is_array( $cached ) ) {
            return $cached;
        }
    }

    $args = [
        'status'  => 'publish',
        'limit'   => -1,
        'return'  => 'ids',
        'orderby' => 'date',
        'order'   => 'DESC',
    ];
    if ( $is_jastuk ) {
        $args['category'] = [ 'orto-ortopedski-jastuk' ];
    } elseif ( $is_kidsnest ) {
        $args['category'] = [ 'orto-kidsnest' ];
    } elseif ( $is_norikshers ) {
        $args['category'] = [ 'orto-norikshers', 'orto-noriks-hers' ];
    } elseif ( $is_fisiorest ) {
        $args['category'] = [ 'orto-fisiorest' ];
    } elseif ( $is_bunion ) {
        $args['category'] = [ 'orto-bunion' ];
    } elseif ( $is_ortopas ) {
        $args['category'] = [ 'orto-ortopas' ];
    } elseif ( $is_nogavice ) {
        $args['category'] = [ 'kompreszios-zokni', 'kompresziós-zokni', 'orto-kompresziós-zokni', 'orto-kompreszios-zokni' ];
    } elseif ( $is_bokserice ) {
        $args['category'] = [ 'bokserice' ];
    } elseif ( function_exists('noriks_is_type') && noriks_is_type('kneefix', $product_id) ) {
        $args['category'] = [ 'orto-kneefix' ];
      } elseif ( function_exists('noriks_is_type') && noriks_is_type('controlpro', $product_id) ) {
        $args['category'] = [ 'orto-controlpro' ];
    } elseif ( function_exists('noriks_is_type') && noriks_is_type('leakboxers', $product_id) ) {
        $args['category'] = [ 'orto-leak-boxers', 'leak-boxers' ];
    } elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice', $product_id) ) {
        $args['category'] = [ 'orto-kompresijske-majice', 'kompresijske-majice' ];
    } else {
          // Stranice majica: bazen SAMO iz kategorije majica (s podkategorijama).
          // Prije je uzimao sve osim bokserica, pa su recenzije o majicama
          // zavrsavale pod orto proizvodima (Cloth XXL, Cool Curl…).
          $args['category'] = [ 'polok' ];
      }

    $ids  = wc_get_products( $args );
    $pool = [];
    if ( ! empty( $ids ) ) {
        foreach ( $ids as $pid ) {
            $title = get_the_title( $pid );
            $url   = get_permalink( $pid );
            if ( $title && $url ) {
                $pool[] = [
                    'title' => $title,
                    'url'   => $url,
                ];
            }
        }
    }

    if ( function_exists( 'set_transient' ) ) {
        set_transient( $cache_key, $pool, $ttl );
    }

    return $pool;
}

/**
 * Load avatar images from theme folder and return URLs.
 * Expected folders:
 *   - /auto_reviews/bokserice-slike/
 *   - /auto_reviews/majice-slike/
 */
function get_review_avatar_pool(string $type = 'majice'): array {
    $type     = ($type === 'bokserice') ? 'bokserice' : 'majice';
    $dir_path = trailingslashit(get_stylesheet_directory()) . 'auto_reviews/' . $type . '-slike/';
    $dir_url  = trailingslashit(get_stylesheet_directory_uri()) . 'auto_reviews/' . $type . '-slike/';

    if ( ! is_dir($dir_path) ) return [];

    $files = glob($dir_path . '*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE);
    if (empty($files)) return [];

    $urls = [];
    foreach ($files as $f) {
        $base = basename($f);
        if ($base && $base[0] !== '.') {
            $urls[] = $dir_url . rawurlencode($base);
        }
    }
    return $urls;
}

/**
 * Assign avatars (some real, some placeholder) deterministically per day + review index.
 * If real image is chosen, sets $r['avatar_url'].
 */
function assign_avatars_stable(array $reviews, array $avatar_pool, string $daily_seed, string $context_seed = 'product', int $real_probability_percent = 60): array {
    $count = count($avatar_pool);
    foreach ($reviews as $i => &$r) {
        $r['avatar_url'] = '';
        if ($count <= 0) continue;
        $roll = stable_mod_index($daily_seed . ':avatar-roll:' . $context_seed . ':' . $i, 100);
        if ($roll < max(0, min(100, $real_probability_percent))) {
            $pick_i = stable_mod_index($daily_seed . ':avatar-pick:' . $context_seed . ':' . $i, $count);
            $r['avatar_url'] = $avatar_pool[$pick_i] ?? '';
        }
    }
    return $reviews;
}

/**
 * Avatar images rules:
 * - First $first_n reviews ALWAYS get an image (if available)
 * - Remaining images (unique) are placed randomly within reviews [$range_start .. $range_end]
 * - Each image can appear ONLY once
 * - Deterministic per day (stable daily seed)
 */
function assign_unique_avatars_first3_then_random_until30(
    array $reviews,
    array $avatar_pool,
    string $daily_seed,
    string $context_seed = 'product',
    int $first_n = 3,
    int $range_start = 3, // 0-based index: review #4
    int $range_end = 30   // 1-based count: up to review #30 -> last index 29
): array {
    $total = count($reviews);
    if ($total <= 0) return $reviews;

    // Ensure key exists and default is placeholder
    foreach ($reviews as &$r) {
        $r['avatar_url'] = '';
    }
    unset($r);

    if (empty($avatar_pool)) return $reviews;

    // Deterministic shuffle of images (stable per day)
    $pool = shuffle_with_seed($avatar_pool, 'avatar-pool:' . $daily_seed . ':' . $context_seed);
    $pool_count = count($pool);

    // 1) First N reviews always get images (as many as available)
    $first_n = max(0, min($first_n, $total, $pool_count));
    for ($i = 0; $i < $first_n; $i++) {
        $reviews[$i]['avatar_url'] = $pool[$i] ?? '';
    }

    // If no more images left, finish
    if ($pool_count <= $first_n) return $reviews;

    // 2) Randomly place remaining images from review #4 to #30 (indexes 3..29)
    $last_index = min($total - 1, $range_end - 1);
    if ($last_index < $range_start) return $reviews;

    $eligible = range($range_start, $last_index);

    // Deterministic shuffle of eligible positions (stable per day)
    $eligible = shuffle_with_seed($eligible, 'avatar-positions:' . $daily_seed . ':' . $context_seed);

    $remaining_images = array_slice($pool, $first_n);
    $take = min(count($remaining_images), count($eligible));
    for ($j = 0; $j < $take; $j++) {
        $pos = $eligible[$j];
        $reviews[$pos]['avatar_url'] = $remaining_images[$j] ?? '';
    }

    return $reviews;
}

/**
 * Assign avatars for first N reviews:
 * - Use each real image at most once (no repeats).
 * - Only apply to first $use_first_n reviews.
 * - After that (or if pool runs out), use placeholder (avatar_url = '').
 * Deterministic per day.
 */
function assign_unique_avatars_first_n(array $reviews, array $avatar_pool, string $daily_seed, string $context_seed = 'product', int $use_first_n = 10): array {
    $total = count($reviews);
    if ($total <= 0) return $reviews;

    // Ensure every review has the key
    foreach ($reviews as &$r) {
        $r['avatar_url'] = '';
    }
    unset($r);

    if (empty($avatar_pool)) return $reviews;

    // Deterministic shuffled image order for the day + context
    $shuffled_pool = shuffle_with_seed($avatar_pool, 'avatar-pool:' . $daily_seed . ':' . $context_seed);

    // We can only place as many images as we have, and only in first N reviews
    $limit = min($use_first_n, $total, count($shuffled_pool));
    for ($i = 0; $i < $limit; $i++) {
        $reviews[$i]['avatar_url'] = $shuffled_pool[$i] ?? '';
    }

    return $reviews;
}

/**
 * Assign a deterministic product (title+url) to each review for the day.
 * Stable per day AND per review index.
 */
function assign_products_stable(array $reviews, array $product_pool, string $daily_seed): array {
    $count = count($product_pool);
    foreach ($reviews as $i => &$r) {
        if ($count > 0) {
            $pick = $product_pool[ stable_mod_index($daily_seed . ':prod:' . $i, $count) ];
            $r['product_title'] = $pick['title'];
            $r['product_url']   = $pick['url'];
        } else {
            $r['product_title'] = $r['product_title'] ?? '';
            $r['product_url']   = $r['product_url'] ?? '';
        }
    }
    return $reviews;
}

/**
 * Distribute review dates backward from today to a cutoff date (inclusive),
 * with a deterministic per-day count using the daily seed.
 */
function assign_dates_stable(array $reviews, string $cutoff_date_string = '20.6.2025', int $min_per_day = 2, int $max_per_day = 9, string $display_format = 'j.n.Y'): array {
    if (empty($reviews)) return $reviews;

    $tz     = reviews_wp_tz();
    $today  = new DateTime('today', $tz);
    $today->modify('-7 days'); // newest review date = today - 7 days
    
    $cutoff = DateTime::createFromFormat('j.n.Y', $cutoff_date_string, $tz) ?: new DateTime('20.6.2025', $tz);
    if ($cutoff > $today) $cutoff = clone $today;

    $daily_seed = $today->format('Y-m-d');
    $reviews = shuffle_with_seed($reviews, 'reviews-order:' . $daily_seed);

    $total    = count($reviews);
    $assigned = 0;
    $day_off  = 0;

    while ($assigned < $total) {
        $date = (clone $today)->modify("-{$day_off} days");
        if ($date < $cutoff) $date = clone $cutoff;

        $span   = max(0, $max_per_day - $min_per_day);
        $add    = ($span > 0) ? (stable_mod_index('perday:'.$daily_seed.':'.$day_off, $span + 1)) : 0;
        $perday = $min_per_day + $add;
        $take   = min($perday, $total - $assigned);

        for ($i = 0; $i < $take; $i++) {
            $reviews[$assigned]['assigned_date'] = $date->format($display_format);
            $assigned++;
        }
        $day_off++;
        if ($date == $cutoff && $assigned >= $total) break;
    }

    foreach ($reviews as &$r) {
        if (empty($r['assigned_date'])) $r['assigned_date'] = $cutoff->format($display_format);
    }
    return $reviews;
}

// ===== BUILD FOR TODAY =====
$tz          = reviews_wp_tz();
$today_obj   = new DateTime('today', $tz);
$daily_seed  = $today_obj->format('Y-m-d');

// Avatar pools based on page category
$avatar_type = $is_bokserice_page ? 'bokserice' : 'majice';
// Compression socks + leak boxers + kompresijske majice + kidsnest + ortopedski jastuk: text-only reviews (no avatar images).
$noriks_no_photos = function_exists('noriks_is_type') && (
        noriks_is_type('kompresijske-nogavice') ||
        noriks_is_type('ortopas') ||
        noriks_is_type('bunion') ||
        noriks_is_type('fisiorest') ||
        noriks_is_type('kneefix') ||
        noriks_is_type('kidsnest') ||
        noriks_is_type('ortopedski-jastuk') ||
        noriks_is_type('leakboxers') ||
        noriks_is_type('kompresijske-majice') ||
        noriks_is_type('norikshers') ||
        noriks_is_type('nosilka') ||
        noriks_is_type('controlpro') ||
        noriks_is_type('dental') ||
        noriks_is_type('hairmagic') ||
        noriks_is_type('norikshersbrush') ||
        noriks_is_type('noriks-cards') ||
        noriks_is_type('cloath') ||
        noriks_is_type('bra') ||
        noriks_is_type('hyd') ||
        noriks_is_type('snore') ||
        noriks_is_type('cloud') ||
        noriks_is_type('snug') ||
        noriks_is_type('kompwom') ||
        ( noriks_is_type('bowl') || noriks_is_type('winecooler') || noriks_is_type('mamabelt') ) ||
        noriks_is_type('pal') ||
        noriks_is_type('red') ||
        noriks_is_type('kneeheat') ||
        noriks_is_type('slabproof') ||
        noriks_is_type('tradesman') ||
        noriks_is_type('shiftclog') ||
        noriks_is_type('shapeshorts') ||
        noriks_is_type('tank') ||
        noriks_is_type('utilitypants') ||
        noriks_is_type('puretitan') ||
        noriks_is_type('gordura') ||
        noriks_is_type('leash') ||
        noriks_is_type('grandpa') ||
        noriks_is_type('straw') ||
        noriks_is_type('kneesleeve') ||
        noriks_is_type('slim')
  );
  // MAJICE i BOKSERICE: recenzije BEZ fotografija - isti uvjet kao nove why sekcije.
  $noriks_no_photos = $noriks_no_photos
    || has_term( array( 'polok', 'orto-polok', 'szettek', 't-shirts', 'blouzakia', 'orto-majica-darila' ), 'product_cat', get_the_ID() )
    || has_term( array( 'sady', 'set', 'seta', 'bundles' ), 'product_cat', get_the_ID() )
    || has_term( array( 'boxerek', 'orto-boxeralsok', 'mpoxerakia', 'boxers', 'boxerakia' ), 'product_cat', get_the_ID() );
  // fotografije osoba: samo na odjeci (majice, bokserice, kompleti), ne na ortopedskim pomagalima
  $avatar_pool = $noriks_no_photos ? array() : get_review_avatar_pool($avatar_type);

// On single-product landing pages (leak boxers / kompresijske majice) the cards should
// reference THIS product (via $rv_fallback_title), not random pool products.
  // Izdelki z lastnim imenom v karticah mnenj ne smejo dobiti nakljucnega izdelka iz kataloga.
  $rv_own_name = ( function_exists('noriks_is_type') && (
      noriks_is_type('cloud') || noriks_is_type('cloath') || noriks_is_type('hyd') || noriks_is_type('snug')
   || noriks_is_type('kompwom') || ( noriks_is_type('bowl') || noriks_is_type('winecooler') || noriks_is_type('mamabelt') ) || noriks_is_type('pal') || noriks_is_type('red') || noriks_is_type('kneeheat') || noriks_is_type('slabproof') || noriks_is_type('tradesman') || noriks_is_type('shiftclog') || noriks_is_type('shapeshorts') || noriks_is_type('tank') || noriks_is_type('utilitypants') || noriks_is_type('puretitan') || noriks_is_type('gordura') || noriks_is_type('leash') || noriks_is_type('kneesleeve') || noriks_is_type('grandpa') || noriks_is_type('straw') || noriks_is_type('slim')
   || noriks_is_type('controlpro') || noriks_is_type('kidsnest') || noriks_is_type('ortopedski-jastuk')
   || noriks_is_type('bunion') || noriks_is_type('fisiorest') || noriks_is_type('ortopas')
   || noriks_is_type('norikshers') || noriks_is_type('kompresijske-nogavice') ) );
  $product_pool = ( $is_leakboxers_page || $is_kompmajice_page || $is_kneefix_page || $rv_own_name ) ? array() : get_wc_product_pool();

// 1) Stable daily shuffle of review pools
$auto_reviews_en   = shuffle_with_seed($auto_reviews_en,   'pool-en:'   . $daily_seed);
$auto_reviews_ship = shuffle_with_seed($auto_reviews_ship, 'pool-ship:' . $daily_seed);

// 2) Stable product assignment for the day
$auto_reviews_en   = assign_products_stable($auto_reviews_en,   $product_pool, $daily_seed);
$auto_reviews_ship = assign_products_stable($auto_reviews_ship, $product_pool, $daily_seed);

// 3) Deterministic date distribution back to cutoff 20.06.2025
$auto_reviews_en   = assign_dates_stable($auto_reviews_en,   '20.6.2025', 2, 9, 'j.n.Y');
$auto_reviews_ship = assign_dates_stable($auto_reviews_ship, '20.6.2025', 2, 9, 'j.n.Y');

// 4) Deterministic avatars (some real, some placeholder)
$auto_reviews_en   = assign_unique_avatars_first3_then_random_until30($auto_reviews_en, $avatar_pool, $daily_seed, 'product', 3, 3, 30);
$auto_reviews_ship = assign_unique_avatars_first_n($auto_reviews_ship, $avatar_pool, $daily_seed, 'shipping', 0);

// ===== PAGINATION CHUNKS =====
$initial_count = 18; // show on load
$load_count    = 9;  // per "load more"

$initial_product   = array_slice($auto_reviews_en, 0, $initial_count);
$remaining_product = array_slice($auto_reviews_en, $initial_count);
$chunks_product    = array_chunk($remaining_product, $load_count);

$initial_ship   = array_slice($auto_reviews_ship, 0, $initial_count);
$remaining_ship = array_slice($auto_reviews_ship, $initial_count);
$chunks_ship    = array_chunk($remaining_ship, $load_count);

// Dynamic counts
$prod_count = count($auto_reviews_en);
$ship_count = count($auto_reviews_ship);
?>

<?php if ( $is_nogavice_page || $is_ortopas_page || $is_bunion_page || $is_fisiorest_page || $is_norikshers_review_page || $is_leakboxers_page || $is_kompmajice_page || $is_kidsnest_page || $is_jastuk_page || $is_kneefix_page ) : ?>
<style>/* socks + belt + bunion + fisiorest + norikshers + leakboxers + kompsfit + kidsnest + jastuk: text-only reviews, no avatar */ #reviews-section .avatar { display: none !important; }</style>
<?php endif; ?>

<section id="reviews-section" class="basic-reviews-section" style="margin-bottom:40px!important;padding-bottom:40px!important;">
    <div class="container basic-reviews-section-container" style="width:100%;max-width:1440px;padding-top:20px!important;margin:0 auto;padding-left: 10px; padding-right: 10px;">
        <!-- Tabs -->
        <div class="reviews-tabs" style="display:flex;gap:18px;border-bottom:1px solid #cbc8c8;margin-bottom:18px;">
            <button type="button" class="reviews-tab is-active" data-tab="product" style="appearance:none;background:#00000008;border:1px solid #cbc8c8;border-bottom:0;padding:8px 14px;border-radius:0;font-weight:700;">
                <?php echo esc_html__('Termékértékelések', 'your-textdomain'); ?> (692)
            </button>
            <button type="button" class="reviews-tab" data-tab="shipping" style="appearance:none;background:transparent;border:1px solid transparent;border-bottom:0;padding:8px 14px;border-radius:0;font-weight:700;">
                <?php echo esc_html__('Szállítási értékelések', 'your-textdomain'); ?> (389)
            </button>
        </div>

        <!-- PRODUCT GRID (default visible) -->
        <div class="reviews-grid" id="reviews-grid-product">
            <?php if (!empty($initial_product)) : foreach ($initial_product as $review) :
                $name   = $review['name'] ?? 'Névtelen';
                $text   = $review['text'] ?? '';
                $title  = !empty($review['product_title']) ? $review['product_title'] : $rv_fallback_title;
                $url    = !empty($review['product_url'])   ? $review['product_url']   : '#';
                $stars  = '★★★★★';
                $date_display = $review['assigned_date'] ?? '';
                $avatar_url   = !empty($review['avatar_url']) ? $review['avatar_url'] : '';
            ?>
            <article class="review-card">
                <div class="card-top">
                    <h3 class="product-title"><a href="<?php echo esc_url($url); ?>">
                        <?php echo esc_html($title); ?>
                    </a></h3>
                    <div class="date">
                        <?php echo esc_html($date_display); ?>
                    </div>
                </div>
                <div class="stars"><?php echo $stars; ?></div>
                <div class="identity">
                    <?php if ($avatar_url) : ?>
                        <div class="avatar"><img src="<?php echo esc_url($avatar_url); ?>" alt="" loading="lazy" /></div>
                    <?php else : ?>
                        <div class="avatar">👤</div>
                    <?php endif; ?>
                    <div class="name"><?php echo esc_html($name); ?></div>
                    <span class="verified"><?php _e('Megerősített','your-textdomain'); ?></span>
                </div>
                <div class="content"><?php echo esc_html($text); ?></div>
            </article>
            <?php endforeach; endif; ?>
        </div>

        <!-- SHIPPING GRID (hidden initially) -->
        <div class="reviews-grid" id="reviews-grid-shipping" style="display:none;">
            <?php if (!empty($initial_ship)) : foreach ($initial_ship as $review) :
                $name   = $review['name'] ?? 'Névtelen';
                $text   = $review['text'] ?? '';
                $title  = !empty($review['product_title']) ? $review['product_title'] : $rv_fallback_title;
                $url    = !empty($review['product_url'])   ? $review['product_url']   : '#';
                $stars  = '★★★★★';
                $date_display = $review['assigned_date'] ?? '';
                $avatar_url   = !empty($review['avatar_url']) ? $review['avatar_url'] : '';
            ?>
            <article class="review-card">
                <div class="card-top">
                    <h3 class="product-title">
                        <a href="<?php echo esc_url($url); ?>">
                            <?php echo esc_html($title); ?>
                        </a>
                    </h3>
                    <div class="date">
                        <?php echo esc_html($date_display); ?>
                    </div>
                </div>
                <div class="stars"><?php echo $stars; ?></div>
                <div class="identity">
                    <?php if ($avatar_url) : ?>
                        <div class="avatar"><img src="<?php echo esc_url($avatar_url); ?>" alt="" loading="lazy" /></div>
                    <?php else : ?>
                        <div class="avatar">👤</div>
                    <?php endif; ?>
                    <div class="name"><?php echo esc_html($name); ?></div>
                    <span class="verified"><?php _e('Megerősített','your-textdomain'); ?></span>
                </div>
                <?php if (!empty($review['headline'])) : ?>
                    <div class="headline"><?php echo esc_html($review['headline']); ?></div>
                <?php endif; ?>
                <div class="content"><?php echo esc_html($text); ?></div>
            </article>
            <?php endforeach; endif; ?>
        </div>
    </div>

    <!-- Controls: one CTA row, reused per tab -->
    <div class="container basic-reviews-section-container" style="width:100%;max-width:1100px;margin-top:30px!important;margin:0 auto;">
        <div class="cta-button" style="background:transparent;padding:0;justify-content:left;">
            <a class="cta-button2 button button--xl" style="margin:0 auto;text-align:left;background:black;font-family:'Roboto',sans-serif;color:#fff;text-transform:none;font-size:15px;padding:10px 25px;" href="#">További információ</a>
        </div>
        <div id="reviews-loading" style="display:none;text-align:center;padding:15px;">
            <div class="loader"></div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function(){
    // Data from PHP (already include product_title/product_url/assigned_date/avatar_url)
    const chunksProduct = <?php echo json_encode($chunks_product); ?>;
    const chunksShip    = <?php echo json_encode($chunks_ship); ?>;

    let nextProduct = 0;
    let nextShip    = 0;

    const tabs    = document.querySelectorAll('.reviews-tab');
    const gridP   = document.getElementById('reviews-grid-product');
    const gridS   = document.getElementById('reviews-grid-shipping');
    const seeMore = document.querySelector('.cta-button2');
    const loader  = document.getElementById('reviews-loading');

    let activeTab = 'product';

    function setTab(tab){
        activeTab = tab;
        tabs.forEach(t=>{
            if(t.dataset.tab === tab){
                t.classList.add('is-active');
                t.style.background='#00000008';
                t.style.borderColor='#e6e6e6';
            } else{
                t.classList.remove('is-active');
                t.style.background='transparent';
                t.style.borderColor='transparent';
            }
        });
        if(tab === 'product'){
            gridP.style.display='grid';
            gridS.style.display='none';
        } else{
            gridP.style.display='none';
            gridS.style.display='grid';
        }
        const moreAvail = tab === 'product'
            ? (nextProduct < (chunksProduct?.length || 0))
            : (nextShip    < (chunksShip?.length    || 0));
        if (seeMore) seeMore.style.display = moreAvail ? 'inline-block' : 'none';
    }
    setTab('product');

    tabs.forEach(btn => btn.addEventListener('click', ()=> setTab(btn.dataset.tab)));

    // Escape helper
    const esc = (str) => String(str ?? '').replace(/[&<>"']/g, s => ({
        '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
    }[s]));

    function avatarHtml(avatarUrl){
        if(avatarUrl){
            return `<div class="avatar"><img src="${esc(avatarUrl)}" alt="" loading="lazy" /></div>`;
        }
        return `<div class="avatar">👤</div>`;
    }

    // Append a chunk of cards into a grid
    function appendChunk(grid, chunk){
        chunk.forEach(function(review){
            const article = document.createElement('article');
            article.className = 'review-card is-new';

            const url       = review.product_url   || '#';
            const title     = review.product_title || '<?php echo esc_js($rv_fallback_title); ?>';
            const name      = review.name          || 'Névtelen';
            const text      = review.text          || '';
            const headline  = review.headline      || '';
            const date      = review.assigned_date || '';
            const avatarUrl = review.avatar_url    || '';

            article.innerHTML = `
                <div class="card-top">
                    <h3 class="product-title"><a href="${esc(url)}">${esc(title)}</a></h3>
                    <div class="date">${esc(date)}</div>
                </div>
                <div class="stars">★★★★★</div>
                <div class="identity">
                    ${avatarHtml(avatarUrl)}
                    <div class="name">${esc(name)}</div>
                    <span class="verified"><?php _e('Megerősített','your-textdomain'); ?></span>
                </div>
                ${headline ? `<div class="headline">${esc(headline)}</div>` : ''}
                <div class="content">${esc(text)}</div>
            `;
            grid.appendChild(article);
        });
    }

    seeMore && seeMore.addEventListener('click', function(e){
        e.preventDefault();
        seeMore.style.display='none';
        loader.style.display='block';

        setTimeout(function(){
            if(activeTab === 'product' && nextProduct < (chunksProduct?.length || 0)){
                appendChunk(gridP, chunksProduct[nextProduct]);
                nextProduct++;
            }else if(activeTab === 'shipping' && nextShip < (chunksShip?.length || 0)){
                appendChunk(gridS, chunksShip[nextShip]);
                nextShip++;
            }
            loader.style.display='none';
            const moreAvail = activeTab === 'product'
                ? (nextProduct < (chunksProduct?.length || 0))
                : (nextShip    < (chunksShip?.length    || 0));
            if(moreAvail) seeMore.style.display='inline-block';
        }, 400);
    });
});
</script>

<!-- new review styling -->
<style>
/* ===== Reviews: Full corrected CSS ===== */

/* Section + container */
#reviews-section{
    font-family: "Roboto", system-ui, -apple-system, Segoe UI, Arial, sans-serif;
    background:#f9f9f9;
}
.basic-reviews-section-container{
    max-width:1440px;
    margin:0 auto;
    padding:0 0px;
}

/* Tabs */
.reviews-tabs{
    display:flex;
    gap:18px;
    border-bottom:1px solid #eee;
    margin-bottom:18px;
}
.reviews-tab{
    appearance:none;
    background:transparent;
    border:1px solid transparent;
    border-bottom:0;
    padding:8px 14px;
    font-weight:700;
    cursor:pointer;
}
.reviews-tab.is-active{
    background:#00000008;
    border-color:#e6e6e6;
}

/* Grid */
.reviews-grid{
    display:grid;
    grid-template-columns:repeat(3, 1fr);
    gap:10px;
    width:100%;
}
@media (max-width:1100px){
    .reviews-grid{ grid-template-columns:repeat(2, 1fr); }
}
@media (max-width:640px){
    .reviews-grid{ grid-template-columns:1fr; }
}

/* Card */
.review-card{
    width:100%;
    height:100%;
    background:#fff;
    border:1px solid #efefef;
    border-radius:4px;
    box-shadow: 0px 4px 16px rgba(0, 0, 0, 0.1);
    padding:18px 20px;
    display:flex;
    flex-direction:column;
}

/* Card top */
.review-card .card-top{
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:12px;
    margin:-2px 0 6px;
}
.review-card .product-title{
    margin:0;
    font-weight:800;
    font-size:16px;
    line-height:1.25;
}
.review-card .product-title a{
    color:#0e0e0e;
    text-decoration:underline;
    text-underline-offset:2px;
}
.review-card .date{
    color:#8c8c8c;
    font-size:13px;
    white-space:nowrap;
    margin-top:2px;
}

/* Stars */
.review-card .stars{
    letter-spacing:3px;
    font-size:18px;
    color:#0f0f0f;
    margin:2px 0 10px;
}

/* Identity */
.review-card .identity{
    display:flex;
    align-items:flex-start; /* ⬅️ top-align items */
    gap:12px;
    margin:2px 0 12px;
}
.review-card .avatar{
    width:32px;
    height:32px;
    border:1px solid #dfdfdf;
    border-radius:0px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:18px;
    color:#000;
    background:#fff;
    overflow:hidden;
}
.review-card .avatar img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
}
.review-card .name{
    font-weight:700;
    color:#111;
    font-size:15px;
}
.review-card .verified{
    display:inline-block;
    background:#0f0f0f;
    color:#fff;
    font-size:12px;
    font-weight:700;
    line-height:1;
    padding:5px 8px 4px;
    border-radius:3px;
    margin-left:6px;
}

/* Headline + body */
.review-card .headline{
    font-weight:800;
    font-size:16px;
    color:#111;
    margin:6px 0 6px;
}
.review-card .content{
    color:#2b2b2b;
    font-size:15px;
    line-height:1.7;
}

/* Reveal for appended cards */
.review-card.is-new{
    animation:rv-fade .28s ease-out both;
}
@keyframes rv-fade{
    from{opacity:0; transform:translateY(6px);}
    to{opacity:1; transform:none;}
}

/* Loader */
#reviews-loading .loader{
    width:28px;
    height:28px;
    border:3px solid #e6e6e6;
    border-top-color:#111;
    border-radius:50%;
    margin:0 auto;
    animation:rv-spin .75s linear infinite;
}
@keyframes rv-spin{ to{ transform:rotate(360deg);} }

/* Default avatar (placeholder) stays 32x32 */
.review-card .avatar{
    width:32px;
    height:32px;
    border:1px solid #dfdfdf;
    border-radius:0px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:18px;
    color:#000;
    background:#fff;
    overflow:hidden;
}

/* If avatar contains a real image -> make it 80x80 */
.review-card .avatar:has(img){
    width:250px;
    height:250px;
    font-size:0; /* hide any accidental text spacing */
    align-items:stretch;
    justify-content:stretch;
}
.review-card .avatar img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
}

/* ONLY reviews with real image */
.review-card .identity:has(.avatar img){
    display:block; /* ⬅️ image gets own row */
}

/* Real image wrapper */
.review-card .avatar:has(img){
    width:100%;
    height:auto;
    border:none;
    margin-bottom:10px;
}

/* Real image itself */
.review-card .avatar img{
    width:100%;
    max-width:320px;
    height:auto;
    display:block;
    object-fit:cover;
    border:1px solid #dfdfdf;
    border-radius:4px;
}

/* Name + verified BELOW image */
.review-card .identity:has(.avatar img) .name,
.review-card .identity:has(.avatar img) .verified{
    display:inline-block;
    vertical-align:middle;
}

@media (max-width: 991px){
    /* ONLY reviews with real image */
    .review-card .avatar:has(img){
        max-width:100%;
    }
    .review-card .avatar img{
        width:100%; /* ✅ full width on mobile */
        max-width:100%;
        height:auto;
    }
}
</style>

<?php
$faq_list = get_field('faq_list', 'option');
$faq_list2 = get_field('faq_list_2', 'option');
$faq_list3 = get_field('faq_list_3', 'option');

$is_knc = ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice') );
$is_controlpro_faq = ( function_exists('noriks_is_type') && noriks_is_type('controlpro') );
$is_leakboxers = ( function_exists('noriks_is_type') && noriks_is_type('leakboxers') );
$is_kompmajice = ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice') );
$is_kidsnest  = ( function_exists('noriks_is_type') && noriks_is_type('kidsnest') );
$is_jastuk    = ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk') );
if ( $is_leakboxers || $is_kompmajice || $is_kidsnest || $is_jastuk ) { $is_knc = false; } // carry sock cat but are NOT socks

// Compression-sock benefit content — replaces ONLY the product-info
// container on sock products. Delivery/returns stay as they are.
$knc_faq = array(
  array(
    'questioon' => 'Nehéz és fáradt lábak',
    'answer'    => 'A NORIKS kompressziós zoknik 15–20 Hgmm fokozatos kompressziót alkalmaznak, hogy a bokától felfelé serkentsék a vérkeringést. Ahelyett, hogy a vér a lábakban pangana, a fokozatos nyomás támogatja a természetes visszaáramlást. A lábad már néhány óra után könnyebbnek érzi magát.'
  ),
  array(
    'questioon' => 'Visszerek és vénás problémák',
    'answer'    => 'Amikor a vérkeringés gyengül, a vénák kitágulnak, láthatóvá és fájdalmassá válnak. A NORIKS zoknik enyhe, de állandó nyomást fejtenek ki, amely támogatja a vénafalakat és megkönnyíti a véráramlást. Ideális kiegészítője az orvosi kezelésnek, vagy megelőzésként a veszélyeztetett személyeknek.'
  ),
  array(
    'questioon' => 'Duzzanat és vízvisszatartás',
    'answer'    => 'A hosszan tartó ülés vagy állás folyadékfelhalmozódást okoz a bokában és a vádliban. A NORIKS zoknik a bokánál fejtik ki a legerősebb nyomást, amely felfelé fokozatosan csökken — ez a fokozatos kompresszió segít csökkenteni a duzzanatot és megakadályozza, hogy a vízvisszatartás a nap folyamán megtelepedjen.'
  ),
  array(
    'questioon' => 'Zsibbadás és bizsergés',
    'answer'    => 'A túl szűk vagy rosszul illeszkedő zoknik nyomják az ereket, és ezt a kellemetlen bizsergő érzést okozzák. A NORIKS zoknik lélegző anyagból és kiegyensúlyozott kompresszióval készülnek, amely serkenti a vérkeringést anélkül, hogy elzárná a véráramlást. A lábad vitális és érzékeny marad, zsibbadás és bizsergés nélkül.'
  ),
  array(
    'questioon' => 'Kényelem érzékeny bőrre',
    'answer'    => 'Még az enyhe nyomás is kellemetlenné válhat érzékeny vagy irritált bőrön. A NORIKS zoknik puha, lélegző anyagot, a cipzárnál védő belső bélést és mérsékelt kompressziót egyesítenek a hatékony támogatásért dörzsölés vagy irritáció nélkül. Viseld egész nap aggodalom nélkül.'
  ),
);

// On sock products, swap the list only for the product-info container
// (titled "Termék Információk").
// Bunion corrector product FAQ (Hungarian, NORIKS).
$bunion_faq = array(
  array( 'questioon' => 'Milyen gyorsan érzem magam jobban?', 'answer' => 'Körülbelül 30 perc alatt — ennyi idő kell a kellemetlenség enyhítéséhez. Két héten át tartó rendszeres használat mellett jelentős enyhülést tapasztal a mindennapi tevékenységek – járás, állás vagy alvás – során.' ),
  array( 'questioon' => 'Milyen gyorsan veszem észre a változást a bütyökön?', 'answer' => 'A bütyök súlyosságától függően a legtöbb vásárló 4–8 hét után lát látható javulást. Kezdődő bütyök: 4 hét. Enyhe bütyök: 4 hét. Súlyos bütyök: 8 hét.' ),
  array( 'questioon' => 'Viselhető cipőben? Tudok járni benne?', 'answer' => 'Nem, nem fér bele a cipőbe. Igen, tud járni benne. Ugyanakkor nyugalmi használatra tervezték – a kanapén pihenve, tévénézés, olvasás vagy alvás közben.' ),
  array( 'questioon' => 'Mi van, ha kényelmetlennek találom?', 'answer' => 'Ez teljesen normális! A NORIKS korrektort elég erősre terveztük ahhoz, hogy helyreállítsa a nagylábujj ízületét, megállítsa a gyulladást és csökkentse a kellemetlenséget. Lehet, hogy 1–2 alkalom kell a megszokáshoz, de utána sokkal jobban fogja érezni magát!' ),
  array( 'questioon' => 'Meddig használjam?', 'answer' => 'Javasoljuk, hogy napi 30 perccel kezdje, és fokozatosan növelje 1–3 órás alkalomig. Amikor már kényelmes, alvás közben is viselheti. Viselje pihenés közben – a kanapén, tévénézés, olvasás vagy alvás közben.' ),
  array( 'questioon' => 'Segít az én konkrét állapotomon?', 'answer' => 'A NORIKS korrektor ideális a következőkhöz: a járást vagy állást érintő kellemetlenség enyhítése; a bütyök okozta kellemetlenség enyhítése pihenés vagy alvás közben; a korai stádiumú, esetleg súlyosbodó bütykök kezelése; műtét után visszatérő bütykök; súlyos, műtétre érett bütykök segítése; valamint hatékony, nem sebészeti megoldásként.' ),
  array( 'questioon' => 'Passzol a lábamra? Van jobb és bal oldal?', 'answer' => 'A lábmérettől függetlenül – a legkisebb gyerekmérettől a nagy felnőtt lábméretig – a NORIKS korrektor kényelmesen illeszkedik. Nincsenek oldalak! Cserélhető kialakításának köszönhetően könnyedén alkalmazkodik a bal vagy jobb lábhoz.' ),
);

// Back belt product FAQ (Hungarian, NORIKS).
$ortopas_faq = array(
  array( 'questioon' => 'Milyen gyorsan érzek fájdalomcsillapodást?', 'answer' => 'Sok felhasználó már közvetlenül a NORIKS öv felhelyezése után érezhető enyhülést tapasztal az isiász és a derékfájás terén. A célzott kompresszió azonnali támogatást nyújt, stabilizálja a gerincet és csökkenti az idegekre nehezedő nyomást. A tartós hatás érdekében javasoljuk, hogy az övet az utasításoknak megfelelően legalább két héten át következetesen viselje.' ),
  array( 'questioon' => 'Hogyan helyezzem fel helyesen az övet?', 'answer' => 'A NORIKS övet a csípő köré, közvetlenül az övvonal alá kell viselni. A keresztcsonti terület fölött (a hát alsó része, közvetlenül a fenék fölött) és a csípőtaraj alatt helyezkedjen el. További információért tekintse meg a használati útmutatót.' ),
  array( 'questioon' => 'Gyengíti az öv az izmaimat?', 'answer' => 'Nem, a NORIKS öv nem gyengíti az izmokat úgy, mint egy deréktámasz fűző. Csupán segít összetartani az SI-ízületeket és visszaállítja a szalagok normál feszességét. Hetekig vagy hónapokig viselheti izomsorvadástól való félelem nélkül.' ),
  array( 'questioon' => 'Viselhetem az övet alvás közben is?', 'answer' => 'Igen, az övet éjszaka is viselheti. A viselés időtartama nincs korlátozva, és a hosszabb viselésnek nincs negatív hatása.' ),
  array( 'questioon' => 'Mennyire szorosan kell felhelyezni?', 'answer' => 'Az övnek szorosan kell illeszkednie, de nem túl feszesen, hogy elkerülje a kellemetlenséget. Gond nélkül tudnia kell mozogni anélkül, hogy az öv bevágna vagy elcsúszna. A feszesség a rugalmas pántokkal könnyen állítható.' ),
  array( 'questioon' => 'Kinek ajánljuk?', 'answer' => 'Mindenkinek, aki derékfájással, isiásszal, izomfeszüléssel, porckorongsérvvel, csípő- vagy medencefájdalommal, illetve SI-ízületi problémákkal küzd. Kortól, nemtől, magasságtól és testsúlytól függetlenül.' ),
  array( 'questioon' => 'Van pénzvisszafizetési garancia?', 'answer' => 'Elégedettségi garanciát kínálunk! Ha nem elégedett a NORIKS övvel, vegye fel velünk a kapcsolatot az info@noriks.com címen a visszaküldés és visszatérítés érdekében 30 napon belül. A határidő az öv kézhezvételétől számít.' ),
);

// NeckRelax product FAQ (Hungarian, NORIKS).
$fisiorest_faq = array(
  array( 'questioon' => 'Hogyan működik a NORIKS NeckRelax?', 'answer' => 'A NeckRelax a trakciót, a hőt és a vibrációs masszázst ötvözi ergonomikus, memóriahabos kialakítással. Ez a technológia pontosan a megfelelő szögben nyújtja meg a nyakat, és tehermentesíti a nyaki gerincet. Ezután nyugtató meleg masszázzsal fokozza a tápanyagban és oxigénben gazdag vérellátást az izmokban, ezzel segítve a szövetek regenerálódását.' ),
  array( 'questioon' => 'Mitől jobb a NeckRelax a többi eszköznél?', 'answer' => 'A NORIKS NeckRelax attól különleges, hogy <strong>három terápiát egyesít egyben</strong> — hő, masszázs és gyengéd trakció —, amelyek ellazítják az izmokat és újraigazítják a nyakat a tartós enyhülésért. Ráadásul <strong>vezeték nélküli, biztonságosan el lehet rajta aludni, és hűsítő selyembe van burkolva</strong>, olyan kényelmet nyújtva, amilyet máshol nem talál.' ),
  array( 'questioon' => 'Hogyan használjam a NeckRelaxet?', 'answer' => '1. Töltse fel a mellékelt USB-C kábellel és töltőadapterrel körülbelül 4–6 órán át. 2. Tartsa nyomva a masszázs vagy a hő gombot 5 másodpercig, amíg a jelzőfény kigyullad. 3. A gombok újbóli megnyomásával válthat a különböző masszázssebességek és hőfokozatok között. 4. Élvezze a pihentető masszázst!' ),
  array( 'questioon' => 'Meddig használjam a NeckRelaxet?', 'answer' => 'Javasoljuk, hogy 15 perccel kezdje, hogy a nyaka hozzászokjon. Idővel felépítheti a teljes munkamenetig. Tájékoztatásul: a gyengéd hő + masszázs + trakció ciklus 30 percig tart, ami általában tökéletes idő a nyak ellazítására és természetes ívének helyreállítására.' ),
  array( 'questioon' => 'Vezeték nélküli a NeckRelax?', 'answer' => 'Igen! A NORIKS NeckRelax teljesen vezeték nélküli és újratölthető a mindennapi használathoz.' ),
  array( 'questioon' => 'Hogyan tisztítsam a NeckRelaxet?', 'answer' => 'Az anyaga olaj- és porálló, de javasoljuk, hogy használat után törölje át a NeckRelaxet fertőtlenítő kendővel, mivel a párna huzata nem mosható.' ),
  array( 'questioon' => 'Mindenki számára biztonságos a használata?', 'answer' => 'A NORIKS NeckRelaxet úgy terveztük, hogy kortól és nemtől függetlenül mindenki igényeihez alkalmazkodjon. Minden helyzet más azonban. Az Ön igényeire szabott részletes útmutatásért javasoljuk, hogy konzultáljon orvosával.' ),
  array( 'questioon' => 'Visszaküldhetem, ha nem látok eredményt?', 'answer' => 'Természetesen! Teljes pénzvisszafizetési garanciát nyújtunk a kézhezvételtől számított 30 napon belül, ha nem elégedett a termékkel. Írjon nekünk az info@noriks.com címre, és az üzenet kézhezvételétől számított 12 órán belül válaszolunk!' ),
);

// NORIKS HERS (szilikon kollagén csíkok ráncokra) — termék GYIK (magyar, NORIKS HERS).
$is_norikshers_page = ( function_exists('noriks_is_type') && noriks_is_type('norikshers') );
$norikshers_faq = array(
  array( 'questioon' => 'Miben különbözik a hagyományos ránctapaszoktól vagy hegkrémektől?', 'answer' => 'A legtöbb ránctapasz papírból vagy hidrokolloidból készül, a hegkrémek pedig gyakran csak a bőr felszínén maradnak. A NORIKS HERS klinikai minőségű szilikont használ, amelyben a bőrgyógyászok évek óta megbíznak a hegek textúrájának és a bőr rugalmasságának látható javítására — most pedig a ráncok csökkentésére is alkalmazzák.' ),
  array( 'questioon' => 'Egyetlen tapasz tényleg hathat a ráncokra és a hegekre is?', 'answer' => 'Igen, mert a ráncok és a hegek egyaránt a kollagén lebomlásának vagy a bőr gyenge regenerációjának jelei. A szilikon támogatja a nedvesség megtartását, a kollagén újraépülését és a bőr textúrájának simítását, ami mindkettőnek jót tesz.' ),
  array( 'questioon' => 'Mennyi idő alatt látok eredményt?', 'answer' => 'A legtöbb felhasználó már 1–3 használat után látható simulást tapasztal a finom vonalaknál, a hegek megjelenése pedig 2–3 hét rendszeres használat alatt javul. A mélyebb hegek és ráncok tovább tarthatnak, de az eredmények idővel épülnek.' ),
  array( 'questioon' => 'Biztonságos érzékeny vagy pattanásra hajlamos bőrre?', 'answer' => 'Feltétlenül. A NORIKS HERS hipoallergén, latexmentes és elég gyengéd az érzékeny területekhez, mint a szem vagy a száj környéke, sőt a gyógyuló pattanásnyomokhoz is. Ha nagyon reaktív a bőre, mindig teszteljen először egy kis felületen.' ),
  array( 'questioon' => 'Meddig viselhetem?', 'answer' => 'A legjobb eredményért 6–8 órán át, éjszaka javasoljuk a NORIKS HERS viselését. Nappal is használhatja — csak ügyeljen arra, hogy a bőr tiszta és olaj- vagy szérummentes legyen alatta.' ),
  array( 'questioon' => 'Meddig tart egy tekercs?', 'answer' => 'Attól függően, milyen gyakran és hol használja, egy tekercs 3–6 hétig is kitart. Mivel újrahasználható, sokkal költséghatékonyabb, mint az egyszer használatos tapaszok vagy krémek.' ),
  array( 'questioon' => 'A helyén marad, amíg alszom?', 'answer' => 'Igen! A NORIKS HERS bőrbarát, tartós ragasztóval készült, amely követi a mozdulatait. Lélegző, és a helyén marad, még oldalt alvóknál is.' ),
  array( 'questioon' => 'Milyen területeken használhatom?', 'answer' => 'Bárhol! A legtöbb vásárló a NORIKS HERS-t a következőkön használja: homlokráncok, szemöldökközti ráncok, mosolyráncok, nyakráncok, pattanás utáni nyomok, császármetszés hegei, striák, sebészeti vagy sérülési hegek.' ),
  array( 'questioon' => 'Miben jobb a NORIKS HERS az olcsó online tapaszoknál?', 'answer' => 'Sok online árult tapasz gyenge minőségű, vékony vagy rossz ragasztót használ. A NORIKS HERS prémium szilikont használ, laboratóriumban tesztelt a biztonságra és tartósságra, és egész éjjel a helyén marad. Emellett dedikált ügyfélszolgálatot és gyorsabb cserét kínálunk, ha segítségre van szüksége.' ),
  array( 'questioon' => 'Van pénzvisszafizetési garancia?', 'answer' => 'Igen, 30 napos kockázatmentes garanciát kínálunk. Ha nem elégedett, csak vegye fel velünk a kapcsolatot, és rendezzük.' ),
);

// NORIKS FIT (kompressziós/alakformáló póló) — termék GYIK, csak a
// termékinformációs konténert cseréli le. (Fordítás a referenciáról, NORIKS FIT.)
$kompmajice_faq = array(
  array(
    'questioon' => 'Kinek készült a NORIKS FIT?',
    'answer'    => 'A NORIKS FIT azoknak a férfiaknak készült, akik karcsúbb megjelenést szeretnének, vissza akarják nyerni az önbizalmukat a saját testükben, javítani szeretnék a testtartásukat, energikusabbnak akarják érezni magukat napközben, és karcsúbbnak akarnak látszani bármilyen ruha alatt.'
  ),
  array(
    'questioon' => 'Hogyan működik valójában a NORIKS FIT póló?',
    'answer'    => 'A NORIKS FIT fejlett ionos kompressziós anyagot használ, amely aktiválja a test természetes válaszreakcióját. A mikroszövésű szálak serkentik az egészséges vérkeringést, és segítenek reggeltől estig megtartani az egyenes testtartást. Rendszeres viseléssel láthatóan formásabb törzset, jobb gerincvonalat és több önbizalmat ad.'
  ),
  array(
    'questioon' => 'Milyen gyorsan veszem észre az eredményeket?',
    'answer'    => 'Minden test más, de a legtöbb vásárló az első 30 napon belül látható változásról számol be. A legjobb hatás érdekében hordja a NORIKS FIT-et minden nap, és kombinálja kiegyensúlyozott étrenddel és rendszeres mozgással.'
  ),
  array(
    'questioon' => 'Látszik az ing alatt?',
    'answer'    => 'Nem. A NORIKS FIT vékony, diszkrét és láthatatlan bármilyen ing alatt, miközben formálja a hasat és a mellkast, valamint támogatja a testtartást.'
  ),
  array(
    'questioon' => 'Hogyan kell mosni, és miből készült?',
    'answer'    => '80% nejlonból és 20% elasztánból készült. Mossa hideg, kímélő programon, hogy megőrizze a kompressziót és meghosszabbítsa az anyag élettartamát.'
  ),
);

// NORIKS LEAK BOXERS (inkontinencia-boxeralsó) — termék GYIK, csak a
// termékinformációs konténert cseréli le. (Fordítás a referenciáról, NORIKS.)
$leakboxers_faq = array(
  array(
    'questioon' => 'Miért választotta több mint 123.000 férfi a NORIKS-ot?',
    'answer'    => 'A NORIKS a legjobban szívó, mosható boxeralsó a férfi vizeletszivárgásra: akár 300 ml-t megtart, káros anyagoktól mentes, mosható és újrahasználható (környezetbarát alternatíva az eldobható betétekkel szemben), egész napos kényelemre és önbizalomra tervezve. A vásárlók 87%-a újra rendel az első vásárlás után.'
  ),
  array(
    'questioon' => 'Mennyit szívnak fel?',
    'answer'    => 'Akár 300 ml-t — csaknem 3-szor többet, mint a piacon lévő legtöbb termék. A 7 rétegű PureDry™ magnak köszönhetően a folyadék azonnal felszívódik és mélyen bezáródik, így a bőr száraz marad, a külső réteg pedig víztaszító.'
  ),
  array(
    'questioon' => 'Látszik a ruha alatt?',
    'answer'    => 'Nem. A NORIKS boxeralsó vékony, diszkrét és rugalmas — úgy néz ki és olyan érzés, mint a normál fehérnemű, terjedelem és „pelenkaérzés” nélkül.'
  ),
  array(
    'questioon' => 'Hogyan kell mosni?',
    'answer'    => 'Mossa 30–40 °C-on, öblítő és fehérítő nélkül, levegőn szárítsa. Több száz mosáson keresztül megőrzik nedvszívó képességüket.'
  ),
  array(
    'questioon' => 'Diszkrét a kiszállítás?',
    'answer'    => 'Igen. Minden rendelést semleges, diszkrét csomagolásban küldünk, a tartalomra utaló látható jelölések nélkül, hogy megvédjük az Ön magánéletét.'
  ),
  array(
    'questioon' => 'Miből készültek?',
    'answer'    => 'Külső réteg bambuszrostból elasztánnal, 7 rétegű nedvszívó mag technikai mikroszálakból, valamint víztaszító, lélegző membrán.'
  ),
);

// KidsNest gyerekpárna — termék GYIK (NORIKS, tompított állítások).
$is_kneefix_faq = ( function_exists('noriks_is_type') && noriks_is_type('kneefix') );
$kneefix_faq = array(
  array(
    'questioon' => 'Alkalmas a KneeFix mindennapi viselésre?',
    'answer'    => 'Igen. A NORIKS KneeFix kifejezetten a hétköznapi mozdulatokhoz készült — járáshoz, munkához, lépcsőzéshez vagy hosszabb álláshoz.',
  ),
  array(
    'questioon' => 'Beállíthatom magam a kompressziót?',
    'answer'    => 'Igen. A beépített precíz állítókerékkel Ön állítja be a kompressziót — annyi támaszt, amennyi kellemes.',
  ),
  array(
    'questioon' => 'Lecsúszik a rögzítő járás közben?',
    'answer'    => 'A KneeFix csúszásmentes szilikonszegéllyel készült, amely segít csökkenteni a lecsúszást és a felgyűrődést viselés közben.',
  ),
  array(
    'questioon' => 'Hordhatom a rögzítőt ruha alatt?',
    'answer'    => 'Igen. A rugalmas, vékony szabás kényelmes viseletet tesz lehetővé a legtöbb hétköznapi ruha alatt.',
  ),
  array(
    'questioon' => 'Mindkét térdre jó a rögzítő?',
    'answer'    => 'Rendeléskor kiválasztja az oldalt (bal vagy jobb), így a rögzítő pontosan arra a térdre illeszkedik, amelyiket támogatni szeretné.',
  ),
  array(
    'questioon' => 'Hordhatom hosszabb ideig a rögzítőt?',
    'answer'    => 'A rögzítő mindennapi viselésre készült. Sok vásárló hordja munkában, sétán és a napi teendők közben.',
  ),
  array(
    'questioon' => 'Hogyan válasszak méretet?',
    'answer'    => 'A méretek testsúly szerint vannak meghatározva: M (50–75 kg), L (76–90 kg), XL (91–110 kg) és 2XL (110 kg+).',
  ),
);

$kidsnest_faq = array(
  array( 'questioon' => 'Milyen gyorsan látom, hogy a szájon át légzés megszűnik?', 'answer' => 'A legtöbb szülő az első 5–7 éjszakán belül csendesebb légzést és kevesebb nyitott szájjal történő ébredést tapasztal. A 14. éjszakára a legtöbb gyermeknél a horkolás elcsendesedik, és az ajkak csukva maradnak. A teljes különbséget — láthatóan jobb testhelyzet és nyugodtabb alvás — a szülők leggyakrabban a 21–30. nap környékén írják le. Használja minden éjjel.' ),
  array( 'questioon' => 'Milyen korosztálynak készült a KidsNest?', 'answer' => 'A KidsNest három méretben kapható: 1–3, 3–9 és 9–14 éves korig. A legfontosabb időablak a 3. és 9. életév közé esik, amikor a szájpadlás és az állkapocs a legintenzívebben fejlődik — de minden életkornak megvan a maga mérete és a maga haszna.' ),
  array( 'questioon' => 'Biztonságos? Mi van benne?', 'answer' => 'A KidsNest hipoallergén memóriahabból készült — formaldehid, nehézfémek és BPA nélkül. Atkaálló és lélegző, a huzat pedig levehető és mosógépben mosható.' ),
  array( 'questioon' => 'Tényleg használni fogja a gyermekem?', 'answer' => 'Igen. Az ergonomikus forma támogatásnak érződik, nem valami furcsaságnak — a legtöbb gyermek 1–2 éjszaka alatt megszokja. A szülők gyakran jelzik, hogy az első hét után a gyerekek nem akarnak nélküle aludni. A 3 zónás szerkezet természetesen fogadja be a fejet — nincs „helyes használat”, nincs lefekvés előtti küzdelem.' ),
  array( 'questioon' => 'Működik, ha a gyermekem már szájon át lélegzik?', 'answer' => 'Igen — pontosan az ilyen gyerekeknek tervezték. A 3 zónás szerkezet segít megakadályozni a fej hátrabillenését, amitől a száj alvás közben kinyílik. A legtöbb gyermeknél 7–14 éjszakán belül az ajkak természetesen záródnak, és visszatér az orron át történő légzés.' ),
  array( 'questioon' => 'Mi van, ha a gyermekemnek nem segít?', 'answer' => 'Hagyja, hogy a gyermek 30 éjszakán át a KidsNesten aludjon. Ha nem lát különbséget — kevesebb szájon át légzés, csendesebb éjszakák, nyugodtabb alvás — írjon nekünk, és visszafizetjük a pénzt. Kérdések és apró betűs rész nélkül.' ),
);

// ErgoSit ortopéd ülőpárna — termék GYIK (NORIKS).
$jastuk_faq = array(
  array( 'questioon' => 'Hogyan enyhíti a NORIKS ErgoSit az ülés közbeni fájdalmat?', 'answer' => 'Az ErgoSit farokcsont-kivágása megszünteti a farokcsontra és az ülőidegre nehezedő közvetlen nyomást, míg a nagy sűrűségű memóriahabból készült anatómiai forma egyenletesen osztja el a testsúlyt a csípőn és a combokon. Ezzel tehermentesíti az érzékeny pontokat, és támogatja az egészséges, egyenes testtartást.' ),
  array( 'questioon' => 'Hol használhatom a párnát?', 'answer' => 'Bárhol, ahol ül — az autóban, irodai széken, étkezőszéken, kerekesszékben vagy otthon. A stabil, csúszásgátló alap a helyén tartja, így a kényelem egész nap Önnel tart.' ),
  array( 'questioon' => 'Ellaposodik a hab idővel?', 'answer' => 'Nem. Az ErgoSit nagy sűrűségű memóriahabot használ, amely hosszan tartó, mindennapi használat mellett is megőrzi formáját és keménységét — ellentétben az olcsó párnákkal, amelyek gyorsan ellaposodnak.' ),
  array( 'questioon' => 'Mosható a huzat?', 'answer' => 'Igen. A huzat levehető és mosógépben mosható, így a párna friss és tiszta marad. Az anyag lélegző és hipoallergén.' ),
  array( 'questioon' => 'Illik a székemhez vagy az ülésemhez?', 'answer' => 'Az ErgoSit univerzális formájú, és a legtöbb autóüléshez, irodai és konyhai székhez, valamint kerekesszékhez illik. Nincsenek méretek — egy modell mindenkinek megfelel.' ),
  array( 'questioon' => 'Mennyi idő alatt érzem a különbséget?', 'answer' => 'A legtöbb felhasználó már az első naptól kevesebb nyomást érez a farokcsontján és kényelmesebben ül. A jobb testtartás és a kisebb hátfájás hatása a rendszeres használattal tovább erősödik.' ),
  array( 'questioon' => 'Van pénzvisszafizetési garancia?', 'answer' => 'Igen, minden NORIKS ErgoSit 30 napos kényelmi garanciával érkezik. Ha nem érez kevesebb fájdalmat és több kényelmet, vegye fel velünk a kapcsolatot, és rendezzük.' ),
);

$controlpro_faq = array(
  array( 'questioon' => 'Hogyan kell használni?', 'answer' => 'Üljön le egy székre, helyezze az eszközt <strong>a térdei közé</strong>, és szorítsa ellenállással szemben. Ajánlott <strong>napi 3 sorozat, 10 ismétlés</strong>, ez körülbelül öt perc.' ),
  array( 'questioon' => 'Kell bármit behelyezni?', 'answer' => 'Nem. Nincs szonda, nincs behelyezés. Az eszköz <strong>a testen kívül</strong> működik.' ),
  array( 'questioon' => 'Mikor várhatók eredmények?', 'answer' => 'A legtöbb felhasználó <strong>3–6 hét</strong> rendszeres gyakorlás után számol be az első változásokról.' ),
  array( 'questioon' => 'Kell hozzá elem vagy alkalmazás?', 'answer' => 'Nem. Az eszköz teljesen mechanikus — elem, kábel és alkalmazás nélkül. Csak <strong>ismétlésszámlálót</strong> tartalmaz.' ),
  array( 'questioon' => 'Miben különbözik az EMS készülékektől?', 'answer' => 'Az EMS készülékek ön helyett húzzák össze az izmot. A ControlPro azt kívánja, hogy <strong>a munkát ön végezze</strong> valódi ellenállással szemben.' ),
  array( 'questioon' => 'Alkalmas prosztataműtét után?', 'answer' => 'Igen, sokan éppen prosztataműtét után használják. Ha lábadozik, előbb kérdezze meg kezelőorvosát.' ),
  array( 'questioon' => 'Hogyan kell tisztítani?', 'answer' => 'Törölje át nedves ruhával és enyhe tisztítószerrel. Ne merítse vízbe.' ),
  array( 'questioon' => 'Milyen a kiszállítás?', 'answer' => 'A kiszállítás <strong>diszkrét</strong>, semleges dobozban, a tartalom feltüntetése nélkül.' ),
  array( 'questioon' => 'Visszaküldhetem?', 'answer' => 'Igen, <strong>30 nap</strong> áll rendelkezésére a pénz visszatérítéséhez. Elég egy e-mail, űrlap nélkül.' ),
);

$is_cloath_faq = ( function_exists('noriks_is_type') && noriks_is_type('cloath') );
$cloath_faq = array(
  array(
    'questioon' => 'Mi van, ha nem vagyok elégedett a vásárlással?',
    'answer'    => '30 napja van, hogy kockázat nélkül kipróbálja a kendőt. Ha nem elégedett az eredménnyel, írjon ügyfélszolgálatunknak és visszaadjuk a pénzét — papírmunka és magyarázkodás nélkül.',
  ),
  array(
    'questioon' => 'Miből készül a kendő?',
    'answer'    => 'Sűrű mikroszálas szövetből, kétoldalas kialakítással: a bolyhos oldal felszedi a szennyeződést és a vizet, a hálós oldal fényesre políroz. A szélét puha szegély erősíti, ami nem karcol.',
  ),
  array(
    'questioon' => 'Miért drágább a hétköznapi kendőknél?',
    'answer'    => 'Mert sűrűbb és nehezebb a szokásos mikroszálnál — sokszorosan több vizet szív fel, nem szöszöl és több száz mosást bír. Egy kendő kivált egy egész sor olcsót, amelyek néhány mosás után foszlani kezdenek.',
  ),
  array(
    'questioon' => 'Meddig bírja a hétköznapi kendőkhöz képest?',
    'answer'    => 'Megfelelő ápolással több száz használatot bír. A bolti kendők általában 20 mosás után veszítik el a sűrűségüket és kezdenek csíkot hagyni.',
  ),
  array(
    'questioon' => 'Hagy csíkot vagy foltot?',
    'answer'    => 'Nem. A sűrűség és a kétoldalas kialakítás miatt a víz felszívódik ahelyett, hogy szétkenődne, így az üveg és a tükör csíkmentes marad — szösz nélkül.',
  ),
  array(
    'questioon' => 'Hogyan mossuk a legjobban?',
    'answer'    => 'Gépben 40 °C-on, öblítő nélküli mosószerrel (az öblítő eltömíti a szálakat és rontja a nedvszívást). Ne használjon fehérítőt és ne tegye szárítógépbe — szárítsa levegőn.',
  ),
  array(
    'questioon' => 'Miért tűnik a kendő egyes felvételeken sötétebbnek?',
    'answer'    => 'A megvilágítás miatt. A kendő sötétszürke, fekete szegéllyel; erős fényben világosabbnak, beltérben sötétebbnek hat.',
  ),
  array(
    'questioon' => 'Jó ajándéknak?',
    'answer'    => 'Igen — a 4 és 6 db-os csomag gyakori beköltözési és ünnepi ajándék. A kendők szépen összehajtva, ajándékozásra készen érkeznek.',
  ),
);

$is_cloud_faq = ( function_exists('noriks_is_type') && noriks_is_type('cloud') );
$cloud_faq = array(
  array(
    'questioon' => 'Mi van, ha nem felel meg a párna?',
    'answer'    => '60 éjszakája van kipróbálni. Ha nem elégedett, írjon ügyfélszolgálatunknak és a teljes összeget visszatérítjük — feltételek és papírmunka nélkül.',
  ),
  array(
    'questioon' => 'Hogyan kell helyesen használni?',
    'answer'    => 'Feküdjön az oldalára, tegye a párnát a térdei közé és húzza a pántot a felső lábára. A csípő, a medence és a gerinc legyen egy vonalban. A pánt levehető, és a párna használható a bokák vagy a nyak alatt is.',
  ),
  array(
    'questioon' => 'Tényleg a helyén marad, ha megfordulok?',
    'answer'    => 'Igen. Az állítható, patentos pánt a láb köré megy és a térdnél tartja a párnát, így nem esik ki, mint a hétköznapi párna. A pántnak két szorossági állása van, a láb kerülete szerint.',
  ),
  array(
    'questioon' => 'Miből készül a párna?',
    'answer'    => 'A magja orvosi minőségű memóriahab perforációkkal, amelyek biztosítják a levegő áramlását. A huzat szellőző anyagból készül, levehető és mosható. A hab CertiPUR-EU tanúsítvánnyal rendelkezik.',
  ),
  array(
    'questioon' => 'Túl kemény vagy túl puha?',
    'answer'    => 'Közepesen kemény — elég ahhoz, hogy egész éjjel tartsa a lábak távolságát, de nyomás alatt alkalmazkodik a térd formájához. Nem lapul le, és felkelés után visszanyeri a formáját.',
  ),
  array(
    'questioon' => 'Hogyan kell mosni?',
    'answer'    => 'A huzatot vegye le és mossa gépben 40 °C-on, öblítő és fehérítő nélkül, majd szárítsa levegőn. A habot ne mossa gépben — szükség esetén törölje át nedves ronggyal és hagyja megszáradni.',
  ),
  array(
    'questioon' => 'Mennyi idő megszokni?',
    'answer'    => 'A legtöbb használó már az első vagy második éjjel érzi a különbséget. Ha megszokta az összezárt térddel alvást, az első pár éjszaka szokatlan lehet a távolság — a test általában egy héten belül alkalmazkodik.',
  ),
  array(
    'questioon' => 'Alkalmas terhesség idején?',
    'answer'    => 'Igen. Terhességben a bal oldalon alvás az ajánlott, a térdek közti párna pedig tehermentesíti a csípőt és a derekat. Egészségügyi szövődmény esetén használat előtt kérdezze meg kezelőorvosát.',
  ),
);

$is_hyd_faq = ( function_exists('noriks_is_type') && noriks_is_type('hyd') );
$hyd_faq = array(
  array(
    'questioon' => 'Mi az a hidrogénes víz?',
    'answer'    => 'Közönséges ivóvíz, amelyben molekuláris hidrogén (H₂) van feloldva. A hidrogén a legkisebb molekula, és a kutatások szelektív antioxidáns hatással hozzák összefüggésbe.',
  ),
  array(
    'questioon' => 'Meddig tart egy ciklus?',
    'answer'    => 'A rövid ciklus 3 perc és körülbelül 1 600 ppb hidrogént ad, a hosszú 10 perc és akár 3 000 ppb-t. A ciklust gombnyomással választja ki.',
  ),
  array(
    'questioon' => 'Érintkezik a víz műanyaggal?',
    'answer'    => 'Nem. A palack boroszilikát üvegből készül, rozsdamentes acél alappal, így a vízben nincs műanyagíz és nincsenek részecskék.',
  ),
  array(
    'questioon' => 'Milyen vizet használhatok?',
    'answer'    => 'Bármilyen ivóvizet — csapvizet, szűrtet, palackozottat vagy desztilláltat. A PEM/SPE membránnak köszönhetően a készüléknek nincs szüksége ásványi anyagokra.',
  ),
  array(
    'questioon' => 'Kell szűrőt cserélni?',
    'answer'    => 'Nem. A generátornak tartós szűrője van, így nincs fogyóeszköz és nincs többletköltség.',
  ),
  array(
    'questioon' => 'Hogyan tölthető?',
    'answer'    => 'USB-kábellel; a teljes töltés 30–60 percig tart és több ciklusra elég. Ne töltse a palackot, amíg víz van benne.',
  ),
  array(
    'questioon' => 'Mikor igyam meg a vizet?',
    'answer'    => 'Legjobb rögtön a ciklus után, körülbelül 30 percen belül, mert a hidrogén koncentrációja idővel csökken.',
  ),
  array(
    'questioon' => 'Mi van, ha nem vagyok elégedett?',
    'answer'    => '30 nap áll rendelkezésére a pénzvisszatérítéshez. Ezen felül a készülékre 1 év garanciát adunk.',
  ),
);

$is_snug = ( function_exists('noriks_is_type') && noriks_is_type('snug') );
$snug_faq = array(
  array(
    'questioon' => 'Milyen méretű a párna?',
    'answer'    => 'Egy méret: <strong>105 cm hosszú és 30 cm széles</strong>. A válltól a térdig támasztja, de nem foglalja el az egész ágyat — ezért könnyű fogni és könnyű vele megfordulni.',
  ),
  array(
    'questioon' => 'Lelapul idővel?',
    'answer'    => 'Nem. A töltet több ezer finom, rugalmas szálból áll, amelyek visszatérnek a formájukba. Az a támasz, amit az első éjjel érez, kilencven éjszaka után is ugyanaz.',
  ),
  array(
    'questioon' => 'Mivel van töltve?',
    'answer'    => 'Nagy rugalmasságú szálas töltettel — kívül puha és kellemes, belül feszes és tartó. Memóriahab nélkül, ami felmelegszik.',
  ),
  array(
    'questioon' => 'Hogyan kell mosni?',
    'answer'    => 'A huzat levehető és mosógépben mosható 40 °C-on. Magát a párnát ne mossa gépben — szükség esetén szellőztesse és szárítsa levegőn.',
  ),
  array(
    'questioon' => 'Alkalmas terhesség alatt?',
    'answer'    => 'Igen. Az S-forma elöl a hasat, hátul a hátat támasztja, a terhesség alatt ajánlott pozíció pedig a bal oldalon alvás. Egészségügyi szövődmények esetén kérje orvosa tanácsát.',
  ),
  array(
    'questioon' => 'Mennyi idő megszokni?',
    'answer'    => 'A legtöbb felhasználó a második éjszakára megtalálja a pozícióját. Az S-forma más, mint egy egyenes párna, ezért az első pár éjjel a test tanulja, hova helyezkedjen.',
  ),
  array(
    'questioon' => 'Milyen színek elérhetők?',
    'answer'    => 'Hat szín: kék, rózsaszín, szürke, zöld, lila és sötétkék. A színt ezen az oldalon választja ki, a kosárba tétel előtt.',
  ),
  array(
    'questioon' => 'Visszaküldhetem?',
    'answer'    => 'Igen, <strong>30 nap</strong> áll rendelkezésére pénzvisszatérítésre vagy cserére. Elég egy e-mail, űrlapok nélkül.',
  ),
);

$is_kompwom = ( function_exists('noriks_is_type') && noriks_is_type('kompwom') );
$kompwom_faq = array(
  array(
    'questioon' => 'Hogyan válasszak méretet?',
    'answer'    => 'A mellbőség alapján — az határozza meg, hogyan ül a póló a mellen és a vállon. Ha két méret között van, vegye a <strong>nagyobbat</strong>. S-től 3XL-ig elérhető.',
  ),
  array(
    'questioon' => 'Látszik a ruha alatt?',
    'answer'    => 'Nem. A kötés varrás nélküli, vékony és matt, ezért eltűnik ing, zakó vagy testhezálló ruha alatt. Nincs szegély, ami kirajzolódna.',
  ),
  array(
    'questioon' => 'Feltekeredik napközben?',
    'answer'    => 'Nem. A kompresszió szélességében oszlik el, nem egy pontban szorít, ezért a póló egész nap a helyén marad.',
  ),
  array(
    'questioon' => 'A 3D vonalak nyomottak?',
    'answer'    => 'Nem. A mintázat <strong>magába az anyagba van szőve</strong>, ezért semmi nem reped és semmi nem pattogzik le az idővel, bárhányszor mossa.',
  ),
  array(
    'questioon' => 'Mennyire szorít?',
    'answer'    => 'Határozottan, de soha nem szűken. Normálisan kell tudnia lélegezni és enni, anélkül hogy a pólóra gondolna. Ha a nyom a bőrön húsz perccel a levétel után is látszik, a méret túl kicsi.',
  ),
  array(
    'questioon' => 'Hogyan kell mosni?',
    'answer'    => 'Gépben <strong>30 °C-on</strong>. Fehérítő nélkül, vasalás nélkül és szárítógép nélkül — levegőn szárítsa.',
  ),
  array(
    'questioon' => 'Milyen színek elérhetők?',
    'answer'    => 'Három szín: fekete, sötétszürke és rózsaszín. A színt és a méretet ezen az oldalon választja ki, a kosárba tétel előtt.',
  ),
  array(
    'questioon' => 'Visszaküldhetem?',
    'answer'    => 'Igen, <strong>30 nap</strong> áll rendelkezésére pénzvisszatérítésre vagy méretcserére. Elég egy e-mail, űrlapok nélkül.',
  ),
);

$is_slim = ( function_exists('noriks_is_type') && noriks_is_type('slim') );
$slim_faq = array(
  array('questioon' => 'Hogyan válasszam ki a méretet?',
    'answer'    => 'Mérje meg a <strong>derékbőségét</strong> a törzs legkeskenyebb részén, kicsivel a köldök fölött, és vesse össze a mérettáblázattal (XS-től 5XL-ig). Ha két méret között van, válassza a <strong>nagyobbat</strong>.'),
  array('questioon' => 'Legördül?',
    'answer'    => 'Nem. A széles, keresztezett pánt az egész derekat körbeöleli — elöl, oldalt és hátul —, így a nyomás eloszlik, ahelyett, hogy egy vonalban szorítana. A bugyi akkor is a helyén marad, amikor ül.'),
  array('questioon' => 'Látszik a ruha alatt?',
    'answer'    => 'Nem. A kötés vékony és sima, vastag varrások nélkül, így eltűnik testhezálló ruha, farmer és leggings alatt.'),
  array('questioon' => 'Bugyi helyett vagy fölötte kell hordani?',
    'answer'    => 'Ahogy Önnek kényelmesebb. A legtöbben önmagában hordják, hagyományos fehérneműként, de vékony bugyi fölött is viselhető.'),
  array('questioon' => 'Hordhatom szülés után?',
    'answer'    => 'Sok anyuka hordja szülés után, mert puha és szellős. Császármetszés után, vagy ha bizonytalan, viselés előtt konzultáljon orvosával.'),
  array('questioon' => 'Mennyire szorít?',
    'answer'    => 'Szilárdan, de nem szorosan. Normálisan kell tudnia lélegezni és ülni. Ha valahol dörzsöl vagy mély nyomot hagy, válassza a nagyobb méretet.'),
  array('questioon' => 'Hogyan kell mosni?',
    'answer'    => 'Kézzel vagy gépben <strong>30 °C-on</strong>, mosózsákban. Fehérítő, vasalás és szárítógép nélkül — levegőn szárítsa.'),
  array('questioon' => 'Milyen színekben kapható?',
    'answer'    => 'Hat színben: fekete, bézs, sötétkék, lila, fukszia és szilva. A színt és a méretet ezen az oldalon választja ki, mielőtt a kosárba teszi.'),
  array('questioon' => 'Visszaküldhetem?',
    'answer'    => 'Igen, <strong>30 napja</strong> van a pénz visszakérésére vagy a méret cseréjére. Elég egy e-mail, űrlapok nélkül.'),
);

$is_p6_tank = ( function_exists('noriks_is_type') && noriks_is_type('tank') );
$p6_tank_faq = array(
  array('questioon' => 'Milyen előnyei vannak a beépített melltartós trikónak?',
    'answer'    => 'A trikóba melltartó van beépítve, így merevítős melltartóra már nincs szüksége. Puha, szellőző, és elsimítja a hátat, a melltartó látható vonalai nélkül – olyan kényelmes, hogy elfelejti, hogy viseli.'),
  array('questioon' => 'Valóban megtart a beépített melltartó?',
    'answer'    => 'Igen. A beépített melltartó egész napos, valódi tartásra készült – nem csupán egy vékony pánt. A helyén marad, emel és tart, szúrás és bevágás nélkül.'),
  array('questioon' => 'Melyik méretre van szükségem?',
    'answer'    => 'A méretet a mellbőség alapján válassza ki: S 84 – 89 cm, M 89 – 97 cm, L 97 – 104 cm, XL 104 – 112 cm, 2XL 112 – 119 cm, 3XL 119 – 127 cm. Ha két méret között van, a lazább fazonhoz a nagyobbat, az erősebb tartáshoz a kisebbet válassza.'),
  array('questioon' => 'A betétek bele vannak varrva, vagy elmozdulnak?',
    'answer'    => 'A betétek bele vannak varrva, és nem csúsznak el – sem napközben, sem mosás után.'),
  array('questioon' => 'Hogyan kell mosni?',
    'answer'    => 'Mossa mosógépben, hideg vízzel, kímélő programon, és fektetve vagy felakasztva szárítsa. Kerülje a szárítógépet, hogy az anyag és a beépített melltartó tovább tartson.'),
  array('questioon' => 'Milyen színekben kapható?',
    'answer'    => 'Bézs, fekete és fehér színben, S-től 3XL-ig.'),
  array('questioon' => 'Mi van, ha nem felel meg?',
    'answer'    => '30 napja van a pénzvisszatérítésre vagy a méretcserére. A szállítás 25.000 Ft feletti rendelés esetén ingyenes, és utánvéttel fizet – csak akkor, amikor a csomag megérkezik.'),
);

$is_p6_utilitypants = ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') );
$p6_utilitypants_faq = array(
  array('questioon' => 'Melyik méretet rendeljem?',
    'answer'    => 'A szabás <strong>normál és szűk közötti</strong>. Ha két méret között van, <strong>a nagyobb méret megrendelését javasoljuk</strong>. Vásárlás előtt nézze meg a mérettáblázatot: méretek S-től (derék 78–82 cm) 3XL-ig (derék 102–107 cm).'),
  array('questioon' => 'Tényleg vízálló a nadrág?',
    'answer'    => 'Igen. A megerősített <strong>softshell</strong> nem szívja magába a vizet, mint a hagyományos vászon munkanadrágok vagy a farmerek — a víz egyszerűen lepereg az anyagról, így Ön <strong>egész nap száraz marad, és kényelmesen érzi magát</strong>, esőben is, és akkor is, ha nedves talajon térdel.'),
  array('questioon' => 'Hány zseb van rajta?',
    'answer'    => '<strong>10 funkcionális zseb:</strong> 2 mély felső elülső, 2 biztonságos, cipzáras oldalzseb a combon, 2 tépőzáras zseb a mérőszalagnak, 2 hátsó zseb és 2 zseb a csavarhúzónak vagy ollónak. Emellett <strong>szerszámtartó csat</strong> is van az övbújtatón.'),
  array('questioon' => 'Egész munkanapon át kényelmes?',
    'answer'    => 'Igen. Az anyag <strong>4 irányban rugalmas</strong>, és Önnel együtt mozog, a légáteresztő, nedvességelvezető réteg pedig megakadályozza, hogy az izzadság megrekedjen — a 12 órás munkanapokon is. Könnyű, és térdelve is kényelmes.'),
  array('questioon' => 'Elég strapabíró az építkezésre?',
    'answer'    => 'Igen. Kifejezetten szakemberek és szabadban dolgozók számára tervezték: <strong>megerősített a terhelt pontokon</strong>, <strong>dupla a térdrésze</strong>, és <strong>szakadásálló rip-stop anyagból</strong> készült. A Power-shell külső réteg rugalmas és erős, és megakadályozza a kopás látható nyomait.'),
  array('questioon' => 'Egész évben hordhatom?',
    'answer'    => 'Igen. A NORIKS UtilityPants <strong>mind a 4 évszakra</strong> készült: a hideg reggeleken melegít, napközben pedig a légáteresztő, nedvességelvezető rétegnek köszönhetően nem melegszik túl benne.'),
  array('questioon' => 'Milyen színekben és hosszban kapható?',
    'answer'    => '<strong>2 színben kapható: szürke és fekete</strong>. Egyféle hosszban készül; a belső szárhossz a mérettel együtt nő — 76,2 cm-től (S) 80,2 cm-ig (3XL).'),
  array('questioon' => 'Meddig küldhetem vissza a terméket?',
    'answer'    => 'A rendelés átvételétől számítva <strong>30 napos visszaküldési joga</strong> van, ha a termék eredeti csomagolásban és új állapotban van. Másik méretre van szüksége? Írjon nekünk, és segítünk a cserében.'),
  array('questioon' => 'Mennyibe kerül a szállítás?',
    'answer'    => '<strong>Ingyenes szállítás 25.000 Ft feletti rendelés esetén.</strong> Utánvéttel is fizethet.'),
);

$is_p6_puretitan = ( function_exists('noriks_is_type') && noriks_is_type('puretitan') );
$p6_puretitan_faq = array(
  array('questioon' => 'Leragad az étel a serpenyőben?',
    'answer'    => 'Nem, és pontosan ebben más a tiszta titán. A hagyományos inox serpenyővel ellentétben nincs szükség külön trükkökre vagy hosszú előmelegítésre – a megszokott módon főzhet. A kovácsolt, tiszta titán felülethez az étel természeténél fogva alig tapad, bármilyen vegyi bevonat nélkül.'),
  array('questioon' => 'Miért titán, és miért nem hagyományos bevonatos serpenyő?',
    'answer'    => 'A hagyományos serpenyő bevonata idővel kopik és pattogzik, ezért a serpenyőt néhány évente cserélni kell. A tiszta titán serpenyőn nincs bevonat – nincs benne PFAS, PTFE és PFOA –, így nincs, ami elkopjon vagy lepattogjon.'),
  array('questioon' => 'Megfelel az én főzőlapomhoz?',
    'answer'    => 'Igen – minden főzőlaphoz: indukció, gáz, elektromos főzőlap és üvegkerámia. Az alja ferrites rozsdamentes acélból készült, ezért indukción is működik, a serpenyő pedig sütőbe is tehető 260 °C-ig.'),
  array('questioon' => 'Használhatok fém konyhai eszközöket?',
    'answer'    => 'Igen. Fémlapátot, habverőt és csipeszt is használhat – a serpenyőn nincs bevonat, amely megkarcolódna vagy lepattogna.'),
  array('questioon' => 'Hogyan kell tisztítani?',
    'answer'    => 'Elég a meleg víz, egy kevés mosogatószer és egy mozdulat a szivaccsal. Mivel semmi sem ragad le és nem ég oda, a tisztítás néhány másodpercig tart. A serpenyő mosogatógépben is mosható.'),
  array('questioon' => 'Melyik méretet válasszam?',
    'answer'    => '26 cm – 1–2 főre (3 tojás), tojáshoz, zöldséghez és halhoz. 28 cm – a legsokoldalúbb választás 2–3 főre (5 tojás). 30 cm – családnak és nagyobb adagokhoz (8 tojás), hússzeletekhez és komplett ételekhez.'),
  array('questioon' => 'Felforrósodik a nyele?',
    'answer'    => 'Nem. A nyelet úgy tervezték, hogy hosszabb főzés után se forrósodjon fel. A nyél le is vehető – így a serpenyők tökéletesen egymásba rakhatók.'),
  array('questioon' => 'Visszaküldhetem?',
    'answer'    => 'Igen. 30 napos pénzvisszafizetést biztosítunk. A szállítás 25.000 Ft feletti rendelés esetén ingyenes, és utánvéttel fizet, amikor a csomag megérkezik.'),
);

$is_p6_gordura = ( function_exists('noriks_is_type') && noriks_is_type('gordura') );
$p6_gordura_faq = array(
  array('questioon' => 'Mi az a NORIKS ShapeBody?',
    'answer'    => 'A NORIKS ShapeBody egyrészes alakformáló body, a vállpántoktól a rövid szárakig. Első rétegként, közvetlenül a bőrön viselendő, ruha, szoknya vagy nadrág alatt.'),
  array('questioon' => 'Viselhetem a bodyhoz a saját melltartómat?',
    'answer'    => 'Igen. A body felsőrésze nyitott, és közvetlenül a mell alatt végződik, így azt a melltartót viselheti hozzá, amely már megvan — hagyományosat, pánt nélkülit vagy sportmelltartót. A melltartót a body előtt vagy után is felveheti.'),
  array('questioon' => 'Hogyan kell felvenni és bekapcsolni a bodyt?',
    'answer'    => 'Elöl kapocssoros pánt fut a mell alatti vonaltól a has alsó részéig. Kapcsolja ki a kapcsokat, lépjen bele a szárakba, húzza fel a bodyt a csípőn át, tegye a pántokat a vállára, majd zárja be a kapcsokat alulról felfelé. Így egyedül, segítség nélkül veheti fel és le a bodyt.'),
  array('questioon' => 'Milyenek a vállpántok és a szárak?',
    'answer'    => 'A vállpántok szélesek, és ugyanabból az anyagból készültek, mint a body, ezért nem vágnak a vállba, mint a vékony pántok. A rövid szárak a comb közepéig érnek, és a body színével megegyező csipkeszegélyben végződnek.'),
  array('questioon' => 'Látszik a body a ruha alatt?',
    'answer'    => 'A body sima szabású, a felső szegélye egyenes és a mell alatt fut, a szárak pedig vastag szegély helyett csipkében végződnek. Világos ruhához a bézs, sötéthez a fekete színt válassza.'),
  array('questioon' => 'Milyen színekben kapható?',
    'answer'    => 'A NORIKS ShapeBody két színben kapható: <strong>bézs</strong> és <strong>fekete</strong>. Mindkettő ugyanazzal a szabással, ugyanazokkal az elülső kapcsokkal és ugyanazzal a csipkeszegéllyel készül.'),
  array('questioon' => 'Milyen méretek vannak?',
    'answer'    => 'Hat méretben kapható: <strong>S, M, L, XL, 2XL és 3XL</strong>. A body szabása testhezálló, de az elülső kapcsokat erőlködés nélkül kell tudnia bezárni. Ha két méret között van, írjon nekünk a rendelés előtt.'),
  array('questioon' => 'Mi van, ha nem megfelelő a méret?',
    'answer'    => '<strong>30 napja van a visszaküldésre</strong>. A szállítás 25.000 Ft felett ingyenes, és utánvéttel fizet — csak akkor, amikor a csomag megérkezik.'),
);

$is_p6_grandpa = ( function_exists('noriks_is_type') && noriks_is_type('grandpa') );
$p6_grandpa_faq = array(
  array('questioon' => 'Befér a maszk a sisak és a síszemüveg alá?',
    'answer'    => 'Igen. Az anyag vékony és 4 irányban nyúlik, így simán fekszik bármilyen sísisak alatt és bármilyen síszemüveg mögött, gyűrődés nélkül.'),
  array('questioon' => 'Tényleg meleg, vagy csak poén?',
    'answer'    => 'Nagyon meleg. Polárral bélelt, szélálló, és eltakarja a fejet, az arcot és a nyakat. Elsősorban igazi símaszk, és csak utána poén.'),
  array('questioon' => 'Bepárásodik tőle a síszemüvegem?',
    'answer'    => 'Nem. Az anyag légáteresztő és elvezeti a nedvességet, így a lehelet kifelé távozik, nem pedig felfelé, a szemüvegbe.'),
  array('questioon' => 'Mosható?',
    'answer'    => 'Igen. Az arc szublimációs eljárással az anyagba van nyomva, nem a felületére, ezért nem repedezik és nem pereg le. Mossa mosógépben, hideg programon.'),
  array('questioon' => 'Melyik méretre van szükségem?',
    'answer'    => 'A maszk egyméretes, és 4 irányban nyúlik – S-től XL-ig illik a felnőtt fejekre, és a nyakat is takarja.'),
  array('questioon' => 'Milyen arcok közül választhatok?',
    'answer'    => 'Három hiperrealisztikus arc közül: Gordon nagypapa, Bajszos Manny és Foghíjas Gary. Az arcot a rendelés gomb feletti választóban adhatja meg.'),
  array('questioon' => 'Mi van, ha nem válik be?',
    'answer'    => '30 napja van a visszaküldésre, és visszakapja a pénzét. A szállítás 25.000 Ft feletti rendelésnél ingyenes, és utánvéttel fizet – csak akkor, amikor a csomag megérkezik.'),
);

$is_p6_straw = ( function_exists('noriks_is_type') && noriks_is_type('straw') );
$p6_straw_faq = array(
  array('questioon' => 'Használhatom mindennap, vagy csak vészhelyzetben?',
    'answer'    => 'Mindkettőre jó. Arra készült, hogy évekig álljon a fiókban, és azon a napon működjön, amikor szükség van rá, de használhatja kempingezéshez, túrázáshoz vagy tartaléknak is. A baktériumokat, a protozoonokat és a mikroműanyagot távolítja el, ezért a hétköznapokban nem helyettesíti a tisztított csapvizet.'),
  array('questioon' => 'Eltávolítja a vírusokat, a vegyszereket vagy a nehézfémeket?',
    'answer'    => 'Nem. Ezeket egyetlen üreges szálas szívószál sem távolítja el. Vírusok ellen kombinálja víztisztító tablettával vagy UV-fénnyel, vegyszerek ellen pedig aktív szenes szűrővel vagy fordított ozmózissal.'),
  array('questioon' => 'Mennyi vizet tud megszűrni?',
    'answer'    => 'Egy szívószál akár 6800 litert is megszűr – ez öt éven át napi kb. 3,8 liter.'),
  array('questioon' => 'Mi van a csomagban?',
    'answer'    => 'Vízszűrő szívószál és szűrőkészlet: víztasak, cső és öblítőfecskendő.'),
  array('questioon' => 'Hogyan kell használni a készletet?',
    'answer'    => 'Töltse meg a tasakot vízzel, csavarja rá a szívószálat, és akassza fel. A csövet csatlakoztassa a szívókához, és irányítsa egy lábasba vagy palackba – a tiszta víz magától csorog. Ha az átfolyás lelassul, tiszta vízzel töltött fecskendővel öblítse át a szűrőt a szívókán keresztül.'),
  array('questioon' => 'Van lejárati ideje?',
    'answer'    => 'Nincs, ha szárazon és fagytól védve tárolja. Elem és vegyszer nélkül, teljesen mechanikusan működik.'),
  array('questioon' => 'Rácsavarható palackra?',
    'answer'    => 'Igen, a menetes kupak a legtöbb szabványos műanyag palackra illik.'),
  array('questioon' => 'Mi van, ha nem vagyok elégedett?',
    'answer'    => '30 napja van a visszaküldésre, és visszakapja a pénzét. A szállítás 25.000 Ft felett ingyenes, és utánvéttel fizet.'),
);

$is_p6_leash = ( function_exists('noriks_is_type') && noriks_is_type('leash') );
$p6_leash_faq = array(
  array('questioon' => 'Egyszerűen el tudja vágni a tolvaj a kábelt?',
    'answer'    => 'A kábelben acélmag van, nem textil vagy műanyag. Egy gyors rántással vagy vágással semmire sem mennek – a tolvajok általában feladják, amint ellenállást éreznek.'),
  array('questioon' => 'Továbbra is tölthetem a telefont?',
    'answer'    => 'A vezeték nélküli és a MagSafe töltés a behelyezett lapkával is működik. Kábeles töltéshez a lapka néhány másodperc alatt kivehető – ragasztó és nyomok nélkül.'),
  array('questioon' => 'Illik a telefonomhoz és a tokomhoz?',
    'answer'    => 'Igen. A vékony lapka bármilyen telefon és tok közé befér, legyen az iPhone vagy Android, vastag védőtokkal is. Ha a tokja rápattintható a telefonra, a pánt működik.'),
  array('questioon' => 'Kinyílhat véletlenül a karabiner?',
    'answer'    => 'Nem. A karabiner csavarmenettel záródik, így nem nyílhat ki a tömegben, a sípályán vagy egy koncerten. Csak akkor nyílik, ha Ön kicsavarja.'),
  array('questioon' => 'Milyen hosszú a kábel?',
    'answer'    => 'Az acélkábel 60 cm-ig, nagyjából teljes karhosszig húzható ki, és magától visszahúzódik.'),
  array('questioon' => 'Levehetem a telefont, amikor szeretném?',
    'answer'    => 'Igen. Egyetlen mozdulattal lecsatolhatja a kampót a lapkáról, és amikor elindul otthonról, visszacsatolhatja.'),
  array('questioon' => 'Mennyi ideig tart a szállítás?',
    'answer'    => 'A rendeléseket gyorsan feladjuk, a szállítás pedig 25.000 Ft feletti rendelés esetén ingyenes. Utánvéttel fizet, amikor a csomag megérkezik.'),
  array('questioon' => 'Mi van, ha nem felel meg?',
    'answer'    => '30 napos pénzvisszafizetést biztosítunk – bonyodalmak és kérdések nélkül.'),
);

$is_p6_kneesleeve = ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') );
$p6_kneesleeve_faq = array(
  array('questioon' => 'Mire való a kompressziós térdszorító?',
    'answer'    => 'A térdszorító azért készült, hogy magabiztosabban mozogjon. Extra támaszt ad az ízületnek sportolás közben vagy intenzív terhelés után, követi a mozdulatait, és nagyobb stabilitás és kényelem érzését nyújtja.'),
  array('questioon' => 'Hogyan kell használni?',
    'answer'    => 'Viselje kiegészítőként sportolás közben – extra támaszként edzésen vagy hosszabb terhelésnél. Nem kell állandóan viselnie: húzza fel, amikor több támaszra és kényelemre vágyik.'),
  array('questioon' => 'A méreteim két méret közé esnek. Melyiket válasszam?',
    'answer'    => 'A kisebb méretet javasoljuk – így illeszkedik a legjobban a térdszorító. A méretet a comb legszélesebb részén mért körfogat alapján válassza ki (S 35–45 cm, M 46–50 cm, L 51–57 cm, XL 58–63 cm, 2XL 64–69 cm, 3XL 70–75 cm).'),
  array('questioon' => 'Viselhetem nadrág vagy farmer alatt?',
    'answer'    => 'Igen, bővebb, kényelmes nadrág vagy farmer alatt. Mindegyik térdszorító csupán 2 mm vastag.'),
  array('questioon' => 'Mit tartalmaz a csomag?',
    'answer'    => 'Egy pár térdszorítót – a bal és a jobb lábra. Az egyenletes támaszhoz azt javasoljuk, hogy párban viselje.'),
  array('questioon' => 'Hogyan kell ápolni?',
    'answer'    => 'Kézi mosást javasolunk hideg vízben, de mosógépben is mosható. Fektetve, levegőn szárítsa, hogy megőrizze a rugalmasságát. Ne vasalja, ne fehérítse, ne tisztíttassa vegyileg.'),
  array('questioon' => 'Milyen színekben kapható?',
    'answer'    => 'Fekete színben S-től 3XL-ig, fehérben S-től XL-ig.'),
  array('questioon' => 'Visszaküldhetem?',
    'answer'    => 'Igen. 30 napos pénzvisszafizetést biztosítunk. A szállítás 25.000 Ft feletti rendelés esetén ingyenes, és utánvéttel fizet, amikor a csomag megérkezik.'),
);

$is_shapeshorts = ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') );
$shapeshorts_faq = array(
  array('questioon' => 'Miben különbözik a hagyományos alakformáló fehérneműtől?',
    'answer'    => 'Férfi testalkatra szabták: a kompresszió a derékra és a hasra irányul, a szabás emeli a feneket és tartja a combot, a merevített magas derék pedig nem hajlik és nem gyűrődik.'),
  array('questioon' => 'Egész nap kényelmes?',
    'answer'    => 'Igen. Az anyag szellős, így meleg napokon sem melegít, a kompresszió pedig erős, de gyengéd – egész nap hordhatja dörzsölés nélkül.'),
  array('questioon' => 'Látszik a ruha alatt?',
    'answer'    => 'Nem. A rövidnadrág varrás nélküli és a helyén marad – hordja farmer, irodai nadrág vagy öltöny alatt.'),
  array('questioon' => 'Melyik méretet válasszam?',
    'answer'    => 'Mérje meg a derékbőségét, és válasszon a táblázat szerint: S 64–76 cm, M 77–83 cm, L 84–90 cm, XL 91–101 cm, 2XL 102–112 cm, 3XL 113–127 cm, 4XL 128–140 cm. Ha két méret között van, válassza a nagyobbat.'),
  array('questioon' => 'Elöl nyitható?',
    'answer'    => 'Igen, a rövidnadrág elöl nyitható, így a mosdóhoz nem kell levennie.'),
  array('questioon' => 'Hogyan ápoljam?',
    'answer'    => 'Mossa gépben hidegen, és szárítsa levegőn. Ne használjon fehérítőt és öblítőt, hogy a rövidnadrág megtartsa rugalmasságát és kompresszióját.'),
  array('questioon' => 'Milyen színekben kapható?',
    'answer'    => 'A rövidnadrág fekete színben kapható.'),
  array('questioon' => 'Visszaküldhetem, ha nem megfelelő?',
    'answer'    => 'Igen. 30 napja van a pénz visszakérésére. 25.000 Ft feletti rendelésnél a szállítás ingyenes, és utánvéttel fizet, amikor a csomag megérkezik.'),
);

$is_shiftclog = ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') );
$shiftclog_faq = array(
  array('questioon' => 'Kinek ajánljuk a NORIKS ShiftClog klumpát?',
    'answer'    => 'Mindenkinek, aki egész nap talpon van – ápolóknak, gondozóknak, szakácsoknak, pincéreknek, eladóknak –, de otthoni viseletre, kertbe és sétához is. A klumpa unisex.'),
  array('questioon' => 'Melyik méretet válasszam?',
    'answer'    => 'Az Ön cipőmérete (EU) szerint: 36-tól 46-ig. Két méret között van? Válassza a nagyobbat.'),
  array('questioon' => 'Kényelmes hosszú műszakokban is?',
    'answer'    => 'Igen. A vastag, puha talp és a párnázott sarok tompít minden lépést, és olyan könnyű, hogy egy egész napos talpon állás után sem érzi.'),
  array('questioon' => 'Van elég hely a lábujjaknak?',
    'answer'    => 'Igen. Az elülső rész széles, így a lábujjak természetesen szétterülhetnek – a klumpa nem szorítja és nem nyomja a lábat.'),
  array('questioon' => 'Csúszik?',
    'answer'    => 'Nem. A talp csúszásgátló mintázatú – kórházi és konyhai csempére, de nedves kültéri utakra is.'),
  array('questioon' => 'Hogyan tisztítható?',
    'answer'    => 'Egyszerűen törölje át nedves ruhával, vagy öblítse le vízzel. Gyorsan szárad, és könnyen tisztán tartható.'),
  array('questioon' => 'Milyen színekben kapható?',
    'answer'    => 'Fekete és bézs. Több párat is rendelhet különböző színekben.'),
  array('questioon' => 'Visszaküldhetem vagy kicserélhetem?',
    'answer'    => 'Igen. 30 napig visszakérheti a pénzét. 25.000 Ft feletti rendelésnél a szállítás ingyenes, és utánvéttel fizet, amikor megérkezik a csomag.'),
);

$is_tradesman = ( function_exists('noriks_is_type') && noriks_is_type('tradesman') );
$tradesman_faq = array(
  array('questioon' => 'Miből készül?',
    'answer'    => '56 % bambusz liocell, 38 % nejlon és 6 % elasztán. Pamut nélkül – a nejlon a sarkon és az orrnál meg van erősítve, ahol a zokni a legjobban kopik. Természetesen ellenáll a kellemetlen szagoknak, elvezeti a nedvességet, és nagyon puha a bőrön.'),
  array('questioon' => 'Melyik méretet válasszam?',
    'answer'    => 'Az EU cipőméret alapján: 39–42, 43–45, 46–49. Két méret között van? Válassza a nagyobbat.'),
  array('questioon' => 'Száraz marad a lábam?',
    'answer'    => 'A bambusz az egész műszak alatt elvezeti a nedvességet a bőrről, a hálós szellőzés pedig kiengedi az izzadságot. Az izzadást nem akadályozza meg, de kordában tartja – a nehéz munkabakancsban is.'),
  array('questioon' => 'Fent marad a bakancsban?',
    'answer'    => 'Igen. A dupla mandzsetta húzófüllel és a boltozatpánt a helyén tartja a zoknit – nem gyűrődik és nem csúszik le az egész műszakban.'),
  array('questioon' => 'Bírja a hosszú műszakokat?',
    'answer'    => 'Igen. A puha párnázás és a megerősített sarok tompít minden lépést – azoknak, akik 8–12 órát állnak betonon, sóderen vagy egyenetlen terepen.'),
  array('questioon' => 'Milyen magas?',
    'answer'    => 'Klasszikus magasság – kb. 18 cm a saroktól a mandzsetta pereméig.'),
  array('questioon' => 'Hogyan kell mosni?',
    'answer'    => 'Mossa hidegen, és szárítsa levegőn. A bambusz anyag sok mosás után is megőrzi puhaságát és formáját.'),
  array('questioon' => 'Visszaküldhetem?',
    'answer'    => 'Igen. 30 napja van a pénz visszakérésére. 25.000 Ft feletti rendelésnél ingyenes a szállítás, és utánvéttel fizet, amikor a csomag megérkezik.'),
);

$is_slabproof = ( function_exists('noriks_is_type') && noriks_is_type('slabproof') );
$slabproof_faq = array(
  array('questioon' => 'Melyik méretet rendeljem? Nagy a lábam.',
    'answer'    => 'Három méret van EU cipőméret szerint: <strong>39–42</strong>, <strong>43–45</strong> és <strong>46–49</strong>. Rendelje a szokásos cipőméretét.'),
  array('questioon' => 'Gyapjúból vannak? Nem bírom, ha szúr.',
    'answer'    => 'Nincs benne gyapjú, egyetlen szál sem. Semmi sem szúr, nincs kiütés, és melegben sem fő meg a láb. A kötés elvezeti az izzadságot a bőrről, ahelyett hogy megtartaná.'),
  array('questioon' => 'Nem fog úszni a lábam az izzadságban?',
    'answer'    => 'Pont ezért készültek így. A lábfej tetején lévő szellős háló és a nedvességet elvezető kötés leviszi az izzadságot a bőrről.'),
  array('questioon' => 'Hogyan kell mosni? Vigyáznom kell rájuk?',
    'answer'    => 'Gépben hidegen, szárítógépben alacsony hőfokon, a munkaruhával együtt. Nincs kézi mosás, kötélen szárítás vagy speciális mosószer.'),
  array('questioon' => 'Tényleg kibírják, vagy kilyukadnak, mint az összes többi?',
    'answer'    => 'A sarok és az orr dupla kötésű nejlonnal van megerősítve, pontosan ott, ahol a zoknik először adják meg magukat. Ha mégsem válnak be, <strong>30 napja van a pénz visszaigénylésére</strong>.'),
  array('questioon' => 'Mikor érzem a különbséget?',
    'answer'    => 'A párnázást már akkor, amikor először belelép. Azt, hogy nem csúsznak le és szárazak maradnak, a műszak során. A legtöbben már az első nap hazafelé észreveszik, az igazi jel pedig az, amikor másnap reggel megint ezeket veszi fel.'),
  array('questioon' => 'Mennyibe kerül a szállítás, és hogyan lehet fizetni?',
    'answer'    => 'A szállítás <strong>ingyenes 25.000 Ft feletti rendelésnél</strong>, fizetni pedig utánvéttel lehet, a csomag átvételekor.'),
  array('questioon' => 'Mi van, ha egyszerűen nem válnak be?',
    'answer'    => '<strong>30 napja van a pénz visszaigénylésére</strong>. Ha nem elégedett, írjon nekünk, és visszaadjuk a pénzét.'),
);

$is_bowl = ( function_exists('noriks_is_type') && noriks_is_type('bowl') );
$bowl_faq = array(
  array('questioon' => 'Mely kutyáknak való a tál?',
    'answer'    => '<strong>Kis fajtáknak</strong> — tacskó, francia bulldog, schnauzer, mopsz, máltai selyemkutya és hasonlók. A tál átmérője 15 cm, űrtartalma kb. 430 ml.'),
  array('questioon' => 'Mire jó a 15°-os dőlés?',
    'answer'    => 'A tál a kutya felé dől, így az eledel felé csúszik, a fej és a nyak pedig természetesebb helyzetben van. A kutyának nem kell az orrát a tál sarkába nyomnia, sem a nyakát a padlóig hajlítania.'),
  array('questioon' => 'Miért emelt?',
    'answer'    => 'A 11 cm-es állvány a kutya magasságához közelebb emeli a tálat, így állva eszik, kevesebb nyak- és háthajlítással. Ez különösen kíméletes az idős kutyáknak.'),
  array('questioon' => 'Használhatom víznek is?',
    'answer'    => 'Igen. A tál rozsdamentes acélból készült, és eledelhez és vízhez egyaránt alkalmas. Sokan kettőt rendelnek — egyet eledelnek, egyet víznek.'),
  array('questioon' => 'Hogyan kell tisztítani?',
    'answer'    => 'Öblítse le a tálat meleg vízzel és mosogatószerrel. A sima acél nem szívja magába a szagokat és nem tartja meg az ételmaradékot úgy, mint a műanyag.'),
  array('questioon' => 'Csúszik a padlón?',
    'answer'    => 'Az állvány stabil, és nem borul fel, amikor a kutya eszik. Nagyon sima padlón alátétet ajánlunk az állvány alá.'),
  array('questioon' => 'Visszaküldhetem?',
    'answer'    => 'Igen, <strong>30 nap</strong> pénzvisszafizetési garancia jár hozzá. Elég egy e-mail, űrlap nélkül.'),
);

$is_pal = ( function_exists('noriks_is_type') && noriks_is_type('pal') );
$pal_faq = array(
  array(
    'questioon' => 'Mire szolgál a második fogantyú?',
    'answer'    => 'A <strong>felállásra</strong>. Az alsó fogantyút akkor fogja meg, amikor felkel a fotelből, az ágyból vagy egy alacsony székről — a nyomás függőlegesen lefelé megy, így nem kell előredőlnie, és nem kell más segítségét kérnie.',
  ),
  array(
    'questioon' => 'Tényleg magától megáll?',
    'answer'    => 'Igen. A talp <strong>négy gumilábbal</strong> rendelkezik, amelyek egyenesen tartják a botot, amikor elengedi. Nem esik a földre, így nem kell lehajolnia érte.',
  ),
  array(
    'questioon' => 'Csúszik sima padlón?',
    'answer'    => 'Nem. A lábak csúszásgátló gumiból készültek, és megtartanak csempén, parkettán és laminált padlón. A talp a szabadban az egyenetlen talajhoz is alkalmazkodik.',
  ),
  array(
    'questioon' => 'Hogyan működik a lámpa?',
    'answer'    => 'A lámpa a fogantyúba van építve, és gombbal kapcsolható be. Megvilágítja az utat maga előtt — éjszakai fürdőszobázáshoz vagy alkonyati sétához.',
  ),
  array(
    'questioon' => 'Mit csinál a riasztó?',
    'answer'    => 'A gomb megnyomására <strong>hangos hangjelzés</strong> szólal meg, amely figyelmezteti a háziakat, ha elesik vagy segítségre van szüksége.',
  ),
  array(
    'questioon' => 'Állítható a magassága?',
    'answer'    => 'Igen. A magasság néhány másodperc alatt beállítható, szerszám nélkül, így a bot minden testmagassághoz megfelel.',
  ),
  array(
    'questioon' => 'Összecsukható?',
    'answer'    => 'Igen. Több részre csukható össze, és elfér a táskában vagy az autó kesztyűtartójában — praktikus utazáshoz és orvosi látogatásokhoz.',
  ),
  array(
    'questioon' => 'Visszaküldhetem?',
    'answer'    => 'Igen, <strong>30 nap</strong> áll rendelkezésére pénzvisszatérítésre vagy cserére. Elég egy e-mail, űrlapok nélkül.',
  ),
);

$is_red = ( function_exists('noriks_is_type') && noriks_is_type('red') );
$red_faq = array(
  array(
    'questioon' => 'Hogyan segít a vörösfény-terápia alagút-szindróma esetén?',
    'answer'    => 'A vörös és infravörös fény behatol a szövetbe és serkenti a <strong>sejtenergia (ATP) termelését</strong>, ami segít csillapítani a median ideg körüli gyulladást, javítani a keringést és támogatni a természetes gyógyulást.',
  ),
  array(
    'questioon' => 'Mennyi idő az első eredményekig?',
    'answer'    => 'A legtöbb felhasználó <strong>1 – 2 héten</strong> belül kevesebb éjszakai bizsergést érez. A szorítóerőben mutatkozó érzékelhető változás általában a negyedik hét körül jön. Legalább nyolc hét rendszeres, napi használatot javaslunk.',
  ),
  array(
    'questioon' => 'Biztonságos mindennap használni?',
    'answer'    => 'Igen. A készülék <strong>napi 15 perces kezelésekre</strong> készült. A fény ezeken az adagokon nem melegíti fel a szövetet. A készülék a kezelés végén magától kikapcsol.',
  ),
  array(
    'questioon' => 'Mindkét kézre jó?',
    'answer'    => 'Igen, a pánt <strong>a bal és a jobb kézre</strong> egyaránt felhelyezhető. Ha mindkét keze érintett, végezzen két egymást követő 15 perces kezelést, vagy válassza a két készüléket tartalmazó csomagot.',
  ),
  array(
    'questioon' => 'Milyen kézméretekre jó?',
    'answer'    => 'A rugalmas pánt állítható szíjjal <strong>a legtöbb felnőtt kézméretre</strong> jó, a nagyobbakra is. A hüvelykujj-nyílás a kezelés teljes ideje alatt a helyén tartja a készüléket.',
  ),
  array(
    'questioon' => 'Mi van a csomagban?',
    'answer'    => '1× NORIKS RED pánt, <strong>1× USB-C töltőkábel</strong> és útmutató az ajánlott kezelési protokollal.',
  ),
  array(
    'questioon' => 'Meddig bírja az akkumulátor?',
    'answer'    => 'Egy töltés <strong>akár 4 kezelésre</strong> elegendő. A készülék USB-C kábellel tölthető, így telefontöltőről vagy laptopról is tölthető.',
  ),
  array(
    'questioon' => 'Helyettesíti az orvost?',
    'answer'    => 'Nem. A NORIKS RED otthoni használatra készült készülék, és <strong>nem helyettesíti az orvosi vizsgálatot</strong> vagy az előírt kezelést. Tartós vagy erős panaszok esetén forduljon orvoshoz.',
  ),
  array(
    'questioon' => 'Visszaküldhetem?',
    'answer'    => 'Igen, <strong>30 nap</strong> áll rendelkezésére pénzvisszatérítésre vagy cserére. Elég egy e-mail, űrlapok nélkül.',
  ),
);

$is_kneeheat = ( function_exists('noriks_is_type') && noriks_is_type('kneeheat') );
$kneeheat_faq = array(
  array(
    'questioon' => 'Hogyan működik valójában a készülék?',
    'answer'    => 'Az akár <strong>42 °C-os</strong> meleg kitágítja az ereket és segíti a vér eljutását a mélyebb szövetekbe. A ritmikus légkompresszió kiszorítja a felgyűlt folyadékot és friss vért juttat a szövetbe, a <strong>60 Hz-es</strong> vibráció pedig oldja az ízület körüli merevséget. Mindhárom terápia egyszerre működik.',
  ),
  array(
    'questioon' => 'Milyen panaszokra való?',
    'answer'    => 'Krónikus, fokozatosan kialakult panaszokra — merev, fájó vagy duzzadt térdre, amely az évekkel és a terheléssel jelentkezik. Friss sérülés, nemrégi műtét vagy keringési zavar esetén előbb konzultáljon orvosával.',
  ),
  array(
    'questioon' => 'Mennyi ideig tart egy kezelés?',
    'answer'    => '<strong>12 percig.</strong> A készülék egy gombbal indul, és a kezelés végén magától leáll.',
  ),
  array(
    'questioon' => 'Mikor érezhető a különbség?',
    'answer'    => 'Sokan már az első kezelés után érzik, hogy a térd lazább. Érezhetőbb változás általában <strong>7–14 nap</strong> napi használat után jön.',
  ),
  array(
    'questioon' => 'Használhatom mindkét térdemre?',
    'answer'    => 'Igen. A pánt a bal és a jobb lábra is jó — ha mindkettő panaszos, indítson kezelést mindkettőn.',
  ),
  array(
    'questioon' => 'Miben különbözik a TENS készüléktől vagy a melegítőpárnától?',
    'answer'    => 'A TENS elfedi a fájdalomjelet, a melegítőpárna pedig csak a felszínt melegíti, és néhány perc alatt kihűl. A KneeHeat tartós meleget, kompressziót és vibrációt egyesít, hogy a mélyebb szövetekre hasson.',
  ),
  array(
    'questioon' => 'Kell tölteni?',
    'answer'    => 'Igen, a készülék vezeték nélküli, és a mellékelt USB-C kábellel tölthető. Egy töltés több kezelésre elég.',
  ),
  array(
    'questioon' => 'Minden lábméretre jó?',
    'answer'    => 'A pántok állíthatók, és a csomagban hosszabbító pánt is van nagyobb lábméretekhez.',
  ),
);

$is_winecooler = ( function_exists('noriks_is_type') && noriks_is_type('winecooler') );
$winecooler_faq = array(
  array('questioon' => 'Hogyan működik a többdarabos ajánlat?',
    'answer'    => 'Egyszerűen válassza a <strong>1x db</strong>, <strong>2x db</strong> vagy <strong>3x db</strong> ajánlatot — a kiválasztott számú borhűtő kerül a kosárba, a kedvezményt pedig automatikusan levonjuk.'),
  array('questioon' => 'Milyen fizetési módok közül választhatok?',
    'answer'    => 'Nálunk Apple Pay, Google Pay, Mastercard és Visa kártyával fizethet.'),
  array('questioon' => 'Hogyan működik?',
    'answer'    => 'Tegye a borhűtő rudat legalább 1 órára a fagyasztóba. A lehűtött rudat helyezze a borosüvegbe. Igyon egy kortyot, hogy legyen egy kis hely, és élvezze a tökéletesen hűtött bort minden töltésnél.'),
  array('questioon' => 'Szállítási információk',
    'answer'    => 'Ingyenes szállítás 25.000 Ft feletti rendelésnél. A szállítási idő a feladástól számítva 5–12 munkanap.'),
  array('questioon' => 'Visszaküldési feltételek',
    'answer'    => '30 napos visszaküldési jog. Ha nem teljesen elégedett a vásárlással, a rendelés kézhezvételétől számított 30 napon belül vegye fel velünk a kapcsolatot, és szívesen segítünk a termék visszaküldésében vagy a pénz visszatérítésében.'),
);

// NORIKS MamaBelt: pogosta vprasanja (kot HR auto_reviews/FAQ_HR_mamabelt.php).
$is_mamabelt = ( function_exists('noriks_is_type') && noriks_is_type('mamabelt') );
$mamabelt_faq = array(
  array('questioon' => 'Hogyan kell felszerelni az adaptert?',
    'answer'    => 'Négy lépésben: az adapter hevederét húzza át az ülés és a háttámla között, vezesse át az ülés alatt (ne legyen megcsavarodva), a végét fűzze át a csat felső és alsó nyílásán, majd húzza lefelé, hogy az adapter szorosan rögzüljön.'),
  array('questioon' => 'Hogyan kell utána becsatolni az övet?',
    'answer'    => 'Ugyanúgy, mint máskor – csak a biztonsági öv alsó szárát becsatolás előtt húzza át az adapter kampóján. Így az öv alsó szára alacsonyan, a combokon marad.'),
  array('questioon' => 'Meglazul az ülésen?',
    'answer'    => 'Az adapter hevederének hossza állítható, és megfeszítés után szorosan tart. Az adapter belső rétege acélból, a külső hőre lágyuló gumiból készült.'),
  array('questioon' => 'Megfelel az autómhoz?',
    'answer'    => 'Az adaptert az ülésre kell felhelyezni, a heveder hossza pedig állítható, így a legtöbb szabványos autóüléshez illik.'),
  array('questioon' => 'Használhatom a várandósság után is?',
    'answer'    => 'Igen. Bár a várandósság idejére tervezték, mindenkinek megfelel, akit zavar az öv alsó szára a hasán.'),
  array('questioon' => 'Milyen színekben kapható?',
    'answer'    => 'Fekete és rózsaszín.'),
  array('questioon' => 'Van kedvezmény több darabra?',
    'answer'    => 'Igen – 2 vagy 3 darab vásárlásakor a darabár alacsonyabb. Az ajánlatokat a rendelés gomb felett találja.'),
  array('questioon' => 'Mi van, ha nem válik be?',
    'answer'    => '30 napja van a pénz visszakérésére. 25.000 Ft feletti rendelésnél ingyenes a szállítás, és utánvéttel fizet, amikor a csomag megérkezik.'),
);

$faq_pick = function( $title, $list ) use ( $is_p6_tank, $p6_tank_faq, $is_p6_utilitypants, $p6_utilitypants_faq, $is_p6_puretitan, $p6_puretitan_faq, $is_p6_gordura, $p6_gordura_faq, $is_p6_leash, $p6_leash_faq, $is_p6_grandpa, $p6_grandpa_faq, $is_p6_straw, $p6_straw_faq, $is_p6_kneesleeve, $p6_kneesleeve_faq, $is_shapeshorts, $shapeshorts_faq, $is_shiftclog, $shiftclog_faq, $is_mamabelt, $mamabelt_faq, $is_winecooler, $winecooler_faq, $is_slim, $slim_faq, $is_tradesman, $tradesman_faq, $is_slabproof, $slabproof_faq, $is_bowl, $bowl_faq, $is_snug, $snug_faq, $is_kompwom, $kompwom_faq, $is_pal, $pal_faq, $is_red, $red_faq, $is_kneeheat, $kneeheat_faq, $is_hyd_faq, $hyd_faq, $is_cloud_faq, $cloud_faq, $is_cloath_faq, $cloath_faq, $is_controlpro_faq, $controlpro_faq, $is_knc, $knc_faq, $is_bunion_page, $bunion_faq, $is_ortopas_page, $ortopas_faq, $is_fisiorest_page, $fisiorest_faq, $is_norikshers_page, $norikshers_faq, $is_leakboxers, $leakboxers_faq, $is_kompmajice, $kompmajice_faq, $is_kidsnest, $kidsnest_faq, $is_jastuk, $jastuk_faq, $is_kneefix_faq, $kneefix_faq ) {
  $is_info = ( stripos( (string) $title, 'Termék Információ' ) !== false );
  if ( $is_snug && $is_info ) { return $snug_faq; }
  if ( $is_kompwom && $is_info ) { return $kompwom_faq; }
  if ( $is_p6_tank && $is_info ) { return $p6_tank_faq; }
  if ( $is_p6_utilitypants && $is_info ) { return $p6_utilitypants_faq; }
  if ( $is_p6_puretitan && $is_info ) { return $p6_puretitan_faq; }
  if ( $is_p6_gordura && $is_info ) { return $p6_gordura_faq; }
  if ( $is_p6_leash && $is_info ) { return $p6_leash_faq; }
  if ( $is_p6_grandpa && $is_info ) { return $p6_grandpa_faq; }
  if ( $is_p6_straw && $is_info ) { return $p6_straw_faq; }
  if ( $is_p6_kneesleeve && $is_info ) { return $p6_kneesleeve_faq; }
  if ( $is_shapeshorts && $is_info ) { return $shapeshorts_faq; }
  if ( $is_shiftclog && $is_info ) { return $shiftclog_faq; }
  if ( $is_tradesman && $is_info ) { return $tradesman_faq; }
  if ( $is_slim && $is_info ) { return $slim_faq; }
  if ( $is_slabproof && $is_info ) { return $slabproof_faq; }
  if ( $is_bowl && $is_info ) { return $bowl_faq; }
  if ( $is_mamabelt && $is_info ) { return $mamabelt_faq; }
  if ( $is_winecooler && $is_info ) { return $winecooler_faq; }
  if ( $is_pal && $is_info ) { return $pal_faq; }
  if ( $is_red && $is_info ) { return $red_faq; }
  if ( $is_kneeheat && $is_info ) { return $kneeheat_faq; }
  if ( $is_hyd_faq && $is_info ) { return $hyd_faq; }
  if ( $is_cloud_faq && $is_info ) { return $cloud_faq; }
  if ( $is_cloath_faq && $is_info ) { return $cloath_faq; }
  if ( $is_jastuk && $is_info ) {
    return $jastuk_faq;
  }
  if ( $is_controlpro_faq && $is_info ) { return $controlpro_faq; }
  if ( $is_kneefix_faq && $is_info ) { return $kneefix_faq; }
  if ( $is_kidsnest && $is_info ) {
    return $kidsnest_faq;
  }
  if ( $is_leakboxers && $is_info ) {
    return $leakboxers_faq;
  }
  if ( $is_kompmajice && $is_info ) {
    return $kompmajice_faq;
  }
  if ( $is_norikshers_page && $is_info ) {
    return $norikshers_faq;
  }
  if ( $is_fisiorest_page && $is_info ) {
    return $fisiorest_faq;
  }
  if ( $is_bunion_page && $is_info ) {
    return $bunion_faq;
  }
  if ( $is_ortopas_page && $is_info ) {
    return $ortopas_faq;
  }
  if ( $is_knc && $is_info ) {
    return $knc_faq;
  }
  return $list;
};

$render_faq_items = function( $list ) {
  if ( $list && is_array( $list ) ):
    foreach ( $list as $faq_item ): ?>
      <div class="faq-item">
        <button class="faq-question">
          <?php echo function_exists('noriks_no_free_exchange') ? noriks_no_free_exchange( $faq_item["questioon"] ) : $faq_item["questioon"]; ?>
          <span class="arrow">&#9660;</span>
        </button>
        <div class="faq-answer">
          <p><?php echo function_exists('noriks_no_free_exchange') ? noriks_no_free_exchange( $faq_item["answer"] ) : $faq_item["answer"]; ?></p>
        </div>
      </div>
    <?php endforeach;
  endif;
};

$faq_title_1 = get_field('faq_title_1', 'option');
$faq_title_2 = get_field('faq_title_2', 'option');
$faq_title_3 = get_field('faq_title_3', 'option');
?>

<section class="faq-section">
    <h2>Gyakran ismételt kérdések</h2>

    <!-- first faq container -->
    <div class="faq-container">
        <h4 style="text-align:left; font-size: 1rem; font-weight: 700; color: #222223; margin-bottom: 10px; "><?php echo $faq_title_1; ?></h4>
        <?php $render_faq_items( $faq_pick( $faq_title_1, $faq_list ) ); ?>
    </div>
    <!-- first faq container -->

    <!-- 2 faq container -->
    <div class="faq-container">
        <br/>
        <h4 style="text-align:left; font-size: 1rem; font-weight: 700; color: #001e36; margin-bottom: 10px; "><?php echo $faq_title_2; ?></h4>
        <?php $render_faq_items( $faq_pick( $faq_title_2, $faq_list2 ) ); ?>
    </div>
    <!-- 2 faq container -->

    <!-- 3 faq container -->
    <div class="faq-container">
        <br/>
        <h4 style="text-align:left; font-size: 1rem; font-weight: 700; color: #001e36; margin-bottom: 10px; "><?php echo $faq_title_3; ?></h4>
        <?php $render_faq_items( $faq_pick( $faq_title_3, $faq_list3 ) ); ?>
    </div>
    <!-- 3 faq container -->
</section>

<script>
document.querySelectorAll('.faq-question').forEach(button => {
    button.addEventListener('click', () => {
        const faqAnswer = button.nextElementSibling;
        const arrow = button.querySelector('.arrow');
        if (faqAnswer.style.maxHeight) {
            faqAnswer.style.maxHeight = null;
            arrow.style.transform = 'rotate(0deg)';
        } else {
            document.querySelectorAll('.faq-answer').forEach(item => {
                item.style.maxHeight = null;
            });
            document.querySelectorAll('.arrow').forEach(item => {
                item.style.transform = 'rotate(0deg)';
            });
            faqAnswer.style.maxHeight = faqAnswer.scrollHeight + 'px';
            arrow.style.transform = 'rotate(180deg)';
        }
    });
});
</script>
