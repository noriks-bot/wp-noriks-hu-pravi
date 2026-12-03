<?php
/**
 * NORIKS PureTitan — tava od 100 % cistog titana bez premaza: why sekcije po strukturi originala
 * (titanoxufficiale.com/products/padella-100-titanio-puro-titanox-it).
 *
 * STRUKTURA ORIGINALA:
   1. "IN AZIONE": naslov + vodoravni karusel 5 pokoncnih videov kuhanja - pri nas enako (5 videov originala, karusel s puscicami)
   2. "Hanno ritrovato il piacere di cucinare" + ocena + karusel kartic kupcev (fotografija ali video zgoraj, citat, ime, preverjen kupec) - pri nas enako, 6 kartic (videi in fotografije originala; znamka na etiketi in vrecki zamenjana z NORIKS, fotografije z vidno tujo znamko izpuscene); tuja ocena/stevilo mnenj zamenjana z nasim (4,8 / 1.081)
   3. trak logotipov medijev (ticker) - IZPUSCENO: tuje znamke medijev
   4. "7 MOTIVI": naslov + 7 ostevilcenih vrstic slika/video ob besedilu - pri nas 7 vrstic cik-cak z mediji originala (4 videi, 3 slike); "dozivljenjsko jamstvo" zamenjano z izdrzljivostjo, zdravstvene trditve izpuscene
   5. gumb CTA - IZPUSCENO (brez CTA blokov)
   6. "IL PROBLEMA": naslov + 3 kartice s sliko v vrsti (lijepljenje, premaz v hrani, nova tava vsake 2 godine) - pri nas enako, 3 kartice z ikonami in slikami originala
   7. slideshow brez vsebine - IZPUSCENO
   8. "RECENSIONI DEI CLIENTI": karusel tekstnih mnenj z zvezdicami, naslovom in imenom - pri nas mreza 6 kartic mnenj (3 v vrsti) + nasa ocena
   9. promo slika ustanovitelja s tujo znamko in akcijo - IZPUSCENO (tuja znamka, akcija)
  10. ponovljena nakupna skatla - IZPUSCENO (je ze zgoraj)
  11. FAQ - pri nas FAQ v sekciji mnenj (Informacije o proizvodu)
  12. "OFFERTA LIMITATA" z odstevalnikom - IZPUSCENO (promo)
  13. 4 ikone (brezplacna dostava, podpora, 30 dni, varno placilo) - pri nas skupna sekcija NORIKS pogoji na koncu
 * BARVA ORIGINALA: #273b84 (temno modre oznake in gumbi na infografikah originala); svetel ton za --bg #eef1f8, akcent #273b84
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$wspt_tema = get_template_directory_uri();
$wspt_img = $wspt_tema . '/img/puretitan/';
$wspt_svg = '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">';
$wspt_vid = function ( $pot ) use ( $wspt_tema ) {
	return '<video src="' . esc_url( $wspt_tema . $pot ) . '" poster="' . esc_url( $wspt_tema . str_replace( '.mp4', '.jpg', $pot ) ) . '" autoplay muted loop playsinline webkit-playsinline preload="metadata"></video>';
};
$wspt_razlogi = array(
	array( 'video' => '/img/puretitan/noriks-puretitan-razlog-1.mp4', 'znacka' => 'Bevonat nélkül', 'naslov' => 'Felület, amelyre <em>semmi sem ragad rá</em>',
		'p' => array( 'A tiszta titánhoz az étel természeténél fogva alig tapad, a serpenyő kovácsolt felületén pedig apró kiemelkedések ezrei csökkentik az étel érintkezését az aljával. Pontosan ennek a kombinációnak köszönhető, hogy a tojás, a hal és a hús magától elválik – bármilyen bevonat nélkül.',
			'Nincs szükség külön trükkökre vagy hosszú előmelegítésre, mint egy hagyományos inox serpenyőnél. Főzzön a megszokott módon, fordítsa meg lapáttal, és az étel csúszik.' ),
		'zak' => 'A tojás lecsúszik a serpenyőről – bevonat nélkül is.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-razlog-2.webp', 'alt' => 'Sérült bevonatú hagyományos serpenyő és tiszta titán serpenyő gáztűzhelyen', 'znacka' => 'PFAS-mentes', 'naslov' => 'Bevonat nélkül – <em>PFAS, PTFE és PFOA nélkül</em>',
		'p' => array( 'A hagyományos serpenyő bevonata idővel kopik, és az apró bevonatdarabkák az ételben kötnek ki. A NORIKS PureTitan serpenyőn nincs bevonat, amely leválhatna – közvetlenül a tiszta titán felületen főz.',
			'Nincs vegyi réteg, nincs impregnálás és nincsenek rejtett adalékok. A serpenyőben csak az van, amit Ön tett bele: az étel.' ),
		'zak' => 'Csak a titán és az étel – semmi a kettő között.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-razlog-3.webp', 'alt' => 'Lazac tésztával tiszta titán serpenyőben', 'znacka' => 'Egyenletesen', 'naslov' => 'Titán a <em>teltebb ízekért</em>',
		'p' => array( 'A serpenyő gyorsan felmelegszik, a hő pedig egyenletesen oszlik el a teljes alján – nincsenek hideg szélek és odaégett közép. A hús szép kérget kap, a zöldség megpirul, a szaftok pedig az ételben maradnak.',
			'Az egyenletes sütés kevesebb kevergetést és kevesebb találgatást jelent: az étel a szélétől a közepéig egyformán sül át, és teltebb az íze.' ),
		'zak' => 'A szélétől a közepéig egyformán átsütve.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-razlog-4-hu.webp?v=2', 'alt' => 'Tojás hagyományos serpenyőben sok olajjal és titán serpenyőben kevés olajjal', 'znacka' => '', 'naslov' => '<em>3-szor kevesebb</em> olaj',
		'p' => array( 'Többé nem kell olajban úsztatnia az ételt, hogy sikerüljön. A kovácsolt felületnek egyetlen csepp zsiradék is elég ugyanahhoz az eredményhez – a tojás, a palacsinta vagy a hússzelet kevés olajjal sem ragad le.',
			'A kevesebb olaj a serpenyőben könnyebb ételt jelent a tányéron és kevesebb zsírfoltot a tűzhelyen.' ),
		'zak' => 'Egy csepp olaj is elég.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-razlog-5.mp4', 'znacka' => 'Minden főzőlap', 'naslov' => '<em>Minden típusú főzőlaphoz</em>',
		'p' => array( 'Indukció, gáz, elektromos főzőlap, üvegkerámia vagy sütő – a serpenyő minden típusú főzőlapon működik, és könnyedén beilleszkedik a konyhájába.',
			'A serpenyő alja indukcióhoz készült, sütőben pedig 260 °C-ig használható. A húst a főzőlapon pirítja meg, és a sütőben fejezi be – ugyanabban a serpenyőben.' ),
		'zak' => 'Egy serpenyő a főzőlapra és a sütőbe.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-razlog-6.mp4', 'znacka' => 'Mosogatógép', 'naslov' => '<em>Pár másodperc alatt</em> tiszta',
		'p' => array( 'Meleg víz, egy kevés mosogatószer, egy mozdulat a szivaccsal – és a serpenyő olyan, mint az új. Mivel az étel nem ragad le és nem ég oda, nincs súrolás, sem éjszakai áztatás.',
			'A serpenyő mosogatógépben is mosható, de erre valószínűleg nem is lesz szüksége.' ),
		'zak' => 'Szivacs, víz – és kész.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-razlog-7.mp4?v=2', 'znacka' => 'Fémből', 'naslov' => 'Fémből készült, <em>tartósságra tervezve</em>',
		'p' => array( 'Ez nem egy eldobható serpenyő, amelynek a bevonata csak titánnak látszik. Fémből készült, ellenálló, és arra tervezték, hogy évekig a konyhájában maradjon.',
			'Fémlapátot, habverőt és csipeszt is bátran használhat – nincs bevonat, amely megkarcolódna vagy lepattogna.' ),
		'zak' => 'Egyszer megveszi – évekig főz benne.' ),
);
$wspt_kupci = array(
	array( 'video' => '/img/puretitan/noriks-puretitan-kupac-1.mp4?v=2', 'ime' => 'Veronika S.', 't' => 'Felvettem videóra az első receptemet ezzel a serpenyővel. Elegem volt abból, hogy olyan serpenyőben főzök, amelyről pattogzik a bevonat. Most nyugodtan főzök, és semmi sem ragad le. 100%-ig ajánlom!' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-kupac-2-hu.webp', 'alt' => 'Sült csirke burgonyával tiszta titán serpenyőben', 'ime' => 'Katalin M.', 't' => 'Az első csirke az új serpenyőben. Kicsit féltem, hogy bevonat nélkül leragad, de egyáltalán nem. A mosogatás is csak két percig tartott. Elégedett vagyok a vásárlással.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-kupac-3.mp4', 'ime' => 'Petra V.', 't' => 'Azért vettem, hogy megszabaduljak a régi bevonatos serpenyőmtől, de végül a sütés minősége nyűgözött le a legjobban. Az ételeim különösebb fáradság nélkül mindig sikerülnek.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-kupac-4.webp?v=2', 'alt' => 'Vásárló tiszta titán serpenyőt tart a kerti grill felett', 'ime' => 'András D.', 't' => 'Szinte minden nap főzök, és még egy karcolás sincs a serpenyőn. Egyértelmű – ez a legjobb befektetés, amit a konyhámért tehettem.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-kupac-5.mp4', 'ime' => 'Edit R.', 't' => 'A húsgombóc a specialitásom. A régi serpenyőmben leragadt, szétesett, és folyton kapargatnom kellett. Most magától csúszik, és sokkal egyenletesebben sül.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-kupac-6.webp', 'alt' => 'Anya a gyerekeivel a konyhában, kezében tiszta titán serpenyő', 'ime' => 'Erzsébet B.', 't' => 'Bevonat nélküli serpenyőt szerettem volna, amelyben nyugodtan főzhetek az egész családnak. A gyerekek a kedvenc ételeiket eszik, én pedig nem azon gondolkodom, mi pattogzik le a serpenyőről.' ),
);
$wspt_recenzije = array(
	array( 'Nyugodtabban főzök', 'Korábban nem gondoltam arra, milyen felületen főzök… most már figyelek rá. Automatikussá vált, és őszintén szólva teljesen megváltoztatta a főzéshez való hozzáállásomat. Köszönöm!', 'Nóra P.' ),
	array( 'Az egyetlen serpenyő, amely tartja az ígéretét', 'Mindent kipróbáltam – öntöttvasat, inoxot, kerámiát. Semmi sem tartott sokáig. Ez 8 hónapja megvan: nulla karcolás, semmi sem ragad le. A lazac magától elválik.', 'Márk B.' ),
	array( 'Kevesebb gond', 'Munka után gyorsan szoktam főzni, és zavart, ha az étel leragadt vagy odaégett. Most minden tisztább, gyorsabb és egyszerűbb. Időt spóroltam vele.', 'Sára T.' ),
	array( 'Egyszerűen, gyorsan, stressz nélkül', 'Őszintén szólva visszaadta a főzés örömét. Könnyű használni, szinte semmi sem ragad le, és nem kell minden mozdulatra figyelnem.', 'Kinga F.' ),
	array( 'Érezni a különbséget', 'Elég sok serpenyőt kipróbáltam, és ez tényleg más. Egyenletesebben és tisztábban süt, és jobban kézben tartom a dolgokat. Össze sem hasonlítható a bevonatos serpenyőkkel.', 'Eszter G.' ),
	array( 'Bonyodalmak nélkül', 'Nem vagyok szakács, csak bonyodalmak nélkül szeretnék főzni. Ez a serpenyő pontosan ezt tudja. És nincs több bevonat, ami az ételbe pattogzik. Csak erre volt szükségem.', 'Anikó L.' ),
);
?>
<div class="wspt">

<section class="wspt__s wspt__s--bg"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">Működés közben</div>
  <h2 class="wspt__h2 wspt__c">NORIKS PureTitan <em>valódi konyhában</em></h2>
  <p class="wspt__p wspt__c">Tojás, steak, hal és zöldség – nézze meg, hogyan sül és válik le az étel a kovácsolt tiszta titán felületről, bevonat és sok olaj nélkül.</p>
  <div class="wspt__kar wspt__kar--vid" data-wspt-kar>
    <?php foreach ( array( '/img/puretitan/noriks-puretitan-na-djelu-1.mp4', '/img/puretitan/noriks-puretitan-na-djelu-2.mp4', '/img/puretitan/noriks-puretitan-na-djelu-3.mp4', '/img/puretitan/noriks-puretitan-na-djelu-4.mp4?v=2', '/img/puretitan/noriks-puretitan-na-djelu-5.mp4' ) as $wspt_v ) : ?>
    <div class="wspt__vk"><?php echo $wspt_vid( $wspt_v ); ?></div>
    <?php endforeach; ?>
  </div>
  <p class="wspt__zak">Ön a megszokott módon főz – az étel pedig magától leválik.</p>
</div></section>

<section class="wspt__s"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">Vásárlóink főznek</div>
  <h2 class="wspt__h2 wspt__c">Újra örömüket lelik a főzésben, <em>bevonat nélkül</em></h2>
  <div class="wspt__ocena"><span class="wspt__zv">★★★★★</span><strong>Kiváló 4,8 / 5</strong><span>1.081 vélemény alapján</span></div>
  <div class="wspt__kar wspt__kar--kup" data-wspt-kar>
    <?php foreach ( $wspt_kupci as $k ) : ?>
    <div class="wspt__kk">
      <div class="wspt__kkm"><?php echo isset( $k['video'] ) ? $wspt_vid( $k['video'] ) : '<img src="' . esc_url( $wspt_tema . $k['slika'] ) . '" alt="' . esc_attr( $k['alt'] ) . '" loading="eager" decoding="async">'; ?></div>
      <div class="wspt__kkt">
        <span class="wspt__prov"><?php echo $wspt_svg; ?><circle cx="12" cy="12" r="9"/><path d="M7.8 12.3l2.8 2.8 5.6-5.8"/></svg>Ellenőrzött vásárló</span>
        <p>„<?php echo esc_html( $k['t'] ); ?>“</p>
        <strong><?php echo esc_html( $k['ime'] ); ?></strong>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <p class="wspt__zak">Az első tojástól a vasárnapi ebédig – a serpenyő, amelyet minden nap elővesznek.</p>
</div></section>

<section class="wspt__s wspt__s--bg"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">7 ok</div>
  <h2 class="wspt__h2 wspt__c">Miért a NORIKS PureTitan lesz <em>az utolsó serpenyő, amelyet megvesz</em></h2>
  <p class="wspt__p wspt__c">Tiszta titán serpenyő, amely az összes többit kiváltja.</p>
  <div class="wspt__razlogi">
    <?php foreach ( $wspt_razlogi as $n => $r ) : ?>
    <div class="wspt__dva<?php echo $n % 2 ? ' wspt__dva--rev' : ''; ?>">
      <div class="wspt__media"><?php echo isset( $r['video'] ) ? $wspt_vid( $r['video'] ) : '<img src="' . esc_url( $wspt_tema . $r['slika'] ) . '" alt="' . esc_attr( $r['alt'] ) . '" loading="eager" decoding="async">'; ?><?php if ( $r['znacka'] ) : ?><span class="wspt__znacka"><?php echo esc_html( $r['znacka'] ); ?></span><?php endif; ?></div>
      <div>
        <span class="wspt__st"><?php echo (int) $n + 1; ?></span>
        <h3 class="wspt__h3"><?php echo wp_kses( $r['naslov'], array( 'em' => array() ) ); ?></h3>
        <?php foreach ( $r['p'] as $p ) : ?><p class="wspt__p"><?php echo esc_html( $p ); ?></p><?php endforeach; ?>
        <p class="wspt__zak"><?php echo esc_html( $r['zak'] ); ?></p>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div></section>

<section class="wspt__s"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">A probléma</div>
  <h2 class="wspt__h2 wspt__c">A hagyományos serpenyők <em>nem tartják be az ígéretüket</em></h2>
  <p class="wspt__p wspt__c">A szép ígéretek mögött egy serpenyő rejtőzik, amely kopik, pattogzik, és néhány évente újra meg kell vennie.</p>
  <div class="wspt__grid">
    <div class="wspt__k"><div class="wspt__km"><img src="<?php echo esc_url( $wspt_img . 'noriks-puretitan-problem-1.webp' ); ?>" alt="Sérült bevonatú serpenyőre ragadt tojás" loading="eager" decoding="async"><span class="wspt__kst">1</span></div><div class="wspt__kt"><span class="wspt__ik"><?php echo $wspt_svg; ?><circle cx="12" cy="12" r="8.5"/><path d="M8 15c1-1.2 2.4-1.8 4-1.8s3 .6 4 1.8"/><path d="M9 9.5h.01M15 9.5h.01"/></svg></span><strong>A végén minden leragad</strong><p>A bevonat minden főzéskor kopik. Az étel leragad, egyre több zsiradék kell hozzá, és mégsem sikerül.</p></div></div>
    <div class="wspt__k"><div class="wspt__km"><img src="<?php echo esc_url( $wspt_img . 'noriks-puretitan-problem-2.webp' ); ?>" alt="Hússzelet és zöldbab tányéron, figyelmeztető jelzéssel" loading="eager" decoding="async"><span class="wspt__kst">2</span></div><div class="wspt__kt"><span class="wspt__ik"><?php echo $wspt_svg; ?><path d="M12 3l9 16H3z"/><path d="M12 10v4M12 17h.01"/></svg></span><strong>A bevonat a tányéron köt ki</strong><p>A bevonat minden főzéskor kopik és pattogzik. Az apró bevonatdarabkák az egész család ételében kötnek ki.</p></div></div>
    <div class="wspt__k"><div class="wspt__km"><img src="<?php echo esc_url( $wspt_img . 'noriks-puretitan-problem-3.webp' ); ?>" alt="Régi, sérült serpenyők a szemetesben" loading="eager" decoding="async"><span class="wspt__kst">3</span></div><div class="wspt__kt"><span class="wspt__ik"><?php echo $wspt_svg; ?><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/><path d="M10 11v6M14 11v6"/></svg></span><strong>2 évente új serpenyő</strong><p>A bevonat elkopik, és a serpenyő a szemétben végzi. Megvenni olcsó, de 10 év alatt közel 60.000 Ft-ba kerül Önnek.</p></div></div>
  </div>
  <p class="wspt__zak">Ezért készítettünk bevonat nélküli serpenyőt – tiszta titánból.</p>
</div></section>

<section class="wspt__s wspt__s--bg"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">Vásárlói vélemények</div>
  <h2 class="wspt__h2 wspt__c">Mit mondanak azok, akik <em>már ebben főznek</em></h2>
  <div class="wspt__grid wspt__grid--rec">
    <?php foreach ( $wspt_recenzije as $r ) : ?>
    <div class="wspt__rk">
      <span class="wspt__zv">★★★★★</span>
      <strong class="wspt__rn"><?php echo esc_html( $r[0] ); ?></strong>
      <p><?php echo esc_html( $r[1] ); ?></p>
      <div class="wspt__ri"><span class="wspt__av"><?php echo esc_html( mb_substr( $r[2], 0, 1 ) ); ?></span><span><strong><?php echo esc_html( $r[2] ); ?></strong> · Ellenőrzött vélemény</span></div>
    </div>
    <?php endforeach; ?>
  </div>
  <p class="wspt__zak"><span class="wspt__vel">4,8 / 5</span> 1.081 vélemény és több mint 120.000 vásárló alapján.</p>
</div></section>

<section class="wspt__s npg-s"><?php $npg = array( 'izdelek' => 'NORIKS PureTitan', 'barva' => '#273b84' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>
</div>
<style>
.wspt{color:#1c1c1c;font-family:inherit}
.wspt__s{padding:72px 0;background:#fff}.wspt__s.wspt__s--bg{background:#eef1f8}
.wspt__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wspt__c{text-align:center}
.wspt__kicker{font-size:12.5px;letter-spacing:1.8px;text-transform:uppercase;color:#273b84;margin:0 0 8px;font-weight:700}
.wspt__kicker::before{content:"";display:inline-block;width:22px;height:2px;background:#273b84;vertical-align:middle;margin:-2px 10px 0 0;border-radius:2px}
.wspt__h2{font-size:clamp(24px,3vw,34px);font-weight:800;line-height:1.2;margin:0 0 18px;color:#1c1c1c}.wspt__h2 em,.wspt__h3 em{font-style:italic;color:#273b84}
.wspt__h3{font-size:clamp(21px,2.4vw,27px);font-weight:800;line-height:1.25;margin:0 0 14px;color:#1c1c1c}
.wspt__p{font-size:15.5px;line-height:1.65;color:#333;margin:0 0 14px}
.wspt__zak{font-size:16px;font-weight:800;line-height:1.5;margin:22px 0 0}
.wspt__v>.wspt__zak{text-align:center}
.wspt__dva .wspt__zak{border-left:3px solid #273b84;padding-left:14px;margin-top:16px}
/* karusel */
.wspt__karw{position:relative;margin-top:26px}
.wspt__kar{display:grid;grid-auto-flow:column;gap:20px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;padding:4px 2px 14px}
.wspt__kar::-webkit-scrollbar{display:none}
.wspt__kar>*{scroll-snap-align:start}
.wspt__kar--vid{grid-auto-columns:calc((100% - 80px) / 5)}
.wspt__kar--kup{grid-auto-columns:calc((100% - 40px) / 3)}
.wspt__pus{position:absolute;top:50%;transform:translateY(-50%);width:44px;height:44px;border-radius:50%;border:0;background:#fff;box-shadow:0 4px 14px rgba(39,59,132,.25);font-size:24px;line-height:44px;cursor:pointer;z-index:2;color:#273b84;padding:0}
.wspt__pus--l{left:-16px}.wspt__pus--d{right:-16px}
.wspt__vk{border-radius:16px;overflow:hidden;aspect-ratio:9/16;background:#1c1c1c;box-shadow:0 10px 26px rgba(39,59,132,.18)}
.wspt__vk video{width:100%;height:100%;object-fit:cover;display:block}
/* kupci */
.wspt__ocena{display:flex;align-items:center;justify-content:center;gap:10px;flex-wrap:wrap;font-size:15px;color:#444;margin:-4px 0 0}
.wspt__ocena strong{font-size:17px;color:#1c1c1c}
.wspt__zv{color:#e0a33c;letter-spacing:2px;font-size:17px}
.wspt__kk{background:#fff;border-radius:16px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 8px 24px rgba(39,59,132,.12)}
.wspt__kkm{aspect-ratio:1/1;background:#1c1c1c}.wspt__kkm img,.wspt__kkm video{width:100%;height:100%;object-fit:cover;display:block}
.wspt__kkt{padding:20px 22px 22px;flex:1;display:flex;flex-direction:column}
.wspt__kkt p{margin:10px 0 14px;font-size:15.5px;line-height:1.55;color:#333;flex:1}
.wspt__kkt strong{font-size:15px}
.wspt__prov{display:inline-flex;align-items:center;gap:6px;font-size:12.5px;font-weight:700;letter-spacing:.6px;text-transform:uppercase;color:#1f8a4c}
.wspt__prov svg{width:18px;height:18px}
/* 7 razloga */
.wspt__razlogi{display:flex;flex-direction:column;gap:56px;margin-top:34px}
.wspt__dva{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}.wspt__dva--rev>div:first-child{order:2}
.wspt__media{position:relative;border-radius:16px;overflow:hidden;box-shadow:0 14px 34px rgba(39,59,132,.20);aspect-ratio:4/5;background:#1c1c1c}
.wspt__media img,.wspt__media video{width:100%;height:100%;object-fit:cover;display:block}
.wspt__razlogi .wspt__media{aspect-ratio:1/1}
.wspt__znacka{position:absolute;left:16px;top:16px;background:#fff;color:#273b84;font-size:12px;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:7px 12px;border-radius:20px;box-shadow:0 4px 12px rgba(0,0,0,.15)}
.wspt__st{display:inline-flex;align-items:center;justify-content:center;width:46px;height:46px;border-radius:50%;background:#273b84;color:#fff;font-size:20px;font-weight:800;margin:0 0 14px;box-shadow:0 6px 14px rgba(39,59,132,.30)}
/* problem */
.wspt__grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;margin-top:26px;align-items:stretch}
.wspt__k{background:#fff;border-radius:16px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 8px 24px rgba(39,59,132,.12);transition:transform .2s,box-shadow .2s}
.wspt__k:hover,.wspt__rk:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(39,59,132,.20)}
.wspt__km{position:relative}.wspt__km img{width:100%;aspect-ratio:4/3;object-fit:cover;display:block}
.wspt__kst{position:absolute;left:14px;top:14px;width:36px;height:36px;border-radius:50%;background:#c62828;color:#fff;font-weight:800;display:flex;align-items:center;justify-content:center}
.wspt__kt{padding:22px 24px 24px;text-align:center;flex:1}
.wspt__kt strong{display:block;font-size:18px;font-weight:800;margin:0 0 8px}.wspt__kt p{margin:0;font-size:15px;line-height:1.6;color:#444}
.wspt__ik{width:54px;height:54px;border-radius:50%;background:#dfe5f3;color:#273b84;border:1px solid #273b84;display:flex;align-items:center;justify-content:center;margin:-50px auto 12px;position:relative;box-shadow:0 0 0 5px #fff}
/* recenzije */
.wspt__rk{background:#fff;border-radius:16px;padding:26px 24px;display:flex;flex-direction:column;box-shadow:0 8px 24px rgba(39,59,132,.10);transition:transform .2s,box-shadow .2s}
.wspt__rn{display:block;font-size:17px;font-weight:800;margin:8px 0 8px}
.wspt__rk p{margin:0 0 16px;font-size:15.5px;line-height:1.55;color:#333;flex:1}
.wspt__ri{display:flex;align-items:center;gap:10px;font-size:14px;color:#555}
.wspt__av{width:38px;height:38px;border-radius:50%;background:#dfe5f3;color:#273b84;font-weight:800;display:flex;align-items:center;justify-content:center;flex:0 0 38px}
.wspt__vel{font-size:22px;color:#273b84}
@media (max-width:860px){
  .wspt__s{padding:48px 0}
  .wspt__v{padding:0 16px}
  .wspt__dva{grid-template-columns:1fr;gap:22px}.wspt__dva--rev>div:first-child{order:0}
  .wspt__razlogi{gap:44px}
  .wspt__kar--vid{grid-auto-columns:46%}
  .wspt__kar--kup{grid-auto-columns:84%}
  .wspt__pus--l{left:4px}.wspt__pus--d{right:4px}
  .wspt__grid{grid-template-columns:1fr;gap:30px}
}
@media (min-width:561px) and (max-width:860px){.wspt__grid--rec{grid-template-columns:1fr 1fr;gap:20px}}
</style>
<script>
(function(){document.querySelectorAll('[data-wspt-kar]').forEach(function(k){
  var w=document.createElement('div');w.className='wspt__karw';k.parentNode.insertBefore(w,k);w.appendChild(k);
  ['l','d'].forEach(function(s){var b=document.createElement('button');b.type='button';b.className='wspt__pus wspt__pus--'+s;b.setAttribute('aria-label',s==='l'?'Prethodno':'Sljedeće');b.innerHTML=s==='l'?'&#8249;':'&#8250;';
    b.addEventListener('click',function(){var x=k.firstElementChild;var d=x?x.getBoundingClientRect().width+20:300;k.scrollBy({left:s==='l'?-d:d,behavior:'smooth'});});w.appendChild(b);});
});})();
</script>
