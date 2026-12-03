<?php
/**
 * NORIKS KneeSleeve — kompresijske navlake za koljena i noge: why sekcije po strukturi originala (reabtec.com/products/knitec-compression-supports-for-knees-and-legs).
 *
 * STRUKTURA ORIGINALA:
   1. trak logotipov medijev (Runner's World, Men's Health) - pri nas trak 4 prednosti z ikonami (tujih medijev in znamk ne kazemo)
   2. Our Athletes Trust: karusel fotografij sportnikov z imeni in opisi - pri nas mreza 3 fotografij sportnikov (3 v vrsti) z opisom sporta; imena tujih sportnikov, klubov in znamk izpuscena, logotipi na oblacilih odstranjeni
   3. video levo, besedilo desno: Regain control of your performance and mobility - pri nas video z originala (kader brez tuje znamke) + besedilo
   4. besedilo levo, animacija desno: Relieve pain and protect your knees - pri nas animacija z originala (mp4) + besedilo o oporu in stabilnosti (brez zdravstvenih trditev)
   5. promo trak BUY 2 GET 1 FREE - IZPUSCENO (tekoci promo trak, ponudbe ne nudimo)
   6. slika levo, besedilo desno: Reducing inflammation and swelling - pri nas slika z originala + besedilo o udobju kompresije (brez zdravstvenih trditev)
   7. besedilo levo, slika desno: One Solution. Multiple Conditions (seznam stanj) - pri nas slika z lokaliziranim seznamom aktivnosti (diagnoze zamenjane z aktivnostmi) + besedilo, nosenje v paru
   8. mnenja Trustpilot (kartice z mnenji) - pri nas 3 kartice mnenj z zvezdicami; Trustpilot in tuja ocena izpuscena, zdravstvene trditve izpuscene
   9. mreza 3 slik + besedilo: KniTec V2 is here - Lighter. Cooler. Stronger. - pri nas naslov + besedilo, pod tem mreza 3 slik (lokalizirane infografike)
   10. slika (tablica velikosti) + besedilo: New sizing - pri nas slika tablice (HR, samo EU cm) + tabela velikosti
   11. Beware of imitations + Over 46,000 athletes (samo besedilo) - IZPUSCENO: tuja znamka in tuje stevilo kupcev (nase stevilo v NORIKS pogojih)
   12. Customer Reviews s fotografijami - pri nas 3 kartice mnenj s fotografijami kupcev
   13. FAQ - pri nas FAQ v sekciji mnenj (Informacije o proizvodu)
   14. Featured collections, blog, Need help - IZPUSCENO (drugi izdelki tuje trgovine)
   15. Instagram galerija: Real people. Real results. - pri nas karusel 5 fotografij (napisi na majicah lokalizirani v NORIKS)
 * BARVA ORIGINALA: #d8dc1e (neonsko rumena barva znamke na slikah in vodnih zigih originala, crni izdelki); svetel ton za --bg #f6f7dc, akcent #5c5e0c
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$wsk_img = get_template_directory_uri() . '/img/kneesleeve/';
$wsk_svg = '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">';
?>
<div class="wsknee">

<section class="wsknee__s wsknee__s--bg wsknee__traka"><div class="wsknee__v wsknee__tmreza">
  <div class="wsknee__tk"><span class="wsknee__ti"><?php echo $wsk_svg; ?><path d="M12 3c3 3.5 5 6.3 5 9a5 5 0 0 1-10 0c0-2.7 2-5.5 5-9z"/></svg></span><div class="wsknee__tt"><strong>Könnyű és légáteresztő</strong><span>Kötött anyag, amely hosszú edzésen is lélegzik</span></div></div>
  <div class="wsknee__tk"><span class="wsknee__ti"><?php echo $wsk_svg; ?><rect x="4" y="5" width="16" height="5" rx="2.5"/><path d="M7 7.5h.01M10 7.5h.01M13 7.5h.01M16 7.5h.01"/><path d="M8 10v9M16 10v9"/></svg></span><div class="wsknee__tt"><strong>Csúszásgátló szilikon</strong><span>Hosszú távon is a helyén marad</span></div></div>
  <div class="wsknee__tk"><span class="wsknee__ti"><?php echo $wsk_svg; ?><circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="4.5"/><circle cx="12" cy="12" r="1"/></svg></span><div class="wsknee__tt"><strong>Célzott kompresszió</strong><span>Körülöleli a térdet, a vádlit és a combot</span></div></div>
  <div class="wsknee__tk"><span class="wsknee__ti"><?php echo $wsk_svg; ?><circle cx="14" cy="4.5" r="2"/><path d="M8 21l3-6 3 2v4M6 12l3-3 4 1 3 3 3 1"/></svg></span><div class="wsknee__tt"><strong>Minden sporthoz</strong><span>Futás, edzőterem, foci, Hyrox</span></div></div>
</div></section>

<section class="wsknee__s"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Akik edzenek, ezt viselik</div>
  <h2 class="wsknee__h2 wsknee__c">A sportolók bíznak benne – <em>futópályán, sportpályán és edzőteremben</em></h2>
  <p class="wsknee__p wsknee__c">Edzők, futók és versenyzők ott viselik, ahol a térd és a láb a legtöbbet dolgozik: az atlétikai pályán, az edzőteremben és a versenyeken. A kompresszió minden mozdulatot követ, a térdszorító pedig az első ismétléstől az utolsóig a helyén marad.</p>
  <div class="wsknee__grid wsknee__g3">
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-sportas-1.webp' ); ?>" alt="Sportoló az atlétikai pályán, lábán kompressziós térdszorítóval" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__oz">Atlétika</span><strong>Sportteljesítmény-edző</strong><p>Minden nap a pályán: gyorsaság, erő és helyes mozgás – olyan kompresszióval, amely nem zavar.</p></div></div>
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-sportasica-2.webp' ); ?>" alt="Sportolónő pihen az atlétikai pályán kompressziós térdszorítóban" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__oz">Futás</span><strong>Hosszútávfutónő</strong><p>Kilométerek pályán és úton – a térdszorító hosszú edzéseken sem csúszik le és nem dörzsöl.</p></div></div>
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-sportas-3.webp' ); ?>" alt="Hyrox versenyző zsákkal a vállán és kompressziós térdszorítóval a térdén" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__oz">Hyrox</span><strong>Versenyző és edző</strong><p>Kitörések, guggolások és teherhordás – stabil érzés a térdben az egész verseny alatt.</p></div></div>
  </div>
  <p class="wsknee__zak">Az első edzéstől a versenyig – térdszorító, amely Önnel együtt dolgozik.</p>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v wsknee__dva">
  <div class="wsknee__media"><video src="<?php echo esc_url( get_template_directory_uri() . '/img/kneesleeve/noriks-kneesleeve-pokret-video.mp4' ); ?>" poster="<?php echo esc_url( get_template_directory_uri() . '/img/kneesleeve/noriks-kneesleeve-pokret-video.jpg' ); ?>" autoplay muted loop playsinline webkit-playsinline preload="auto"></video><span class="wsknee__znacka">Új generáció</span></div>
  <div>
    <div class="wsknee__kicker">Mozgékonyság és teljesítmény</div>
    <h2 class="wsknee__h2">Vegye vissza az irányítást <em>a mozgása felett</em></h2>
    <p class="wsknee__p">Több <em>kényelem</em>, több <em>támasz</em> és jobb <em>érzés mozgás közben</em> – ezt ígéri az új modell. Ha egy hosszú nap vagy kemény edzés után a térde megterhelt, minden lépés kihívás lehet.</p>
    <p class="wsknee__p">Ezért a NORIKS KneeSleeve térdszorító célzott megerősítéssel készült a térd körül és a láb teljes hosszában – hogy szabadabban mozogjon, biztonságosabban eddzen és korlátok nélkül éljen. A kompressziós kötött anyag körülöleli a térdet, a vádlit és a combot, és minden mozdulatot követ.</p>
    <ul class="wsknee__kv">
      <li><em>Célzott kompresszió</em> – támasz a térd körül és a láb mentén</li>
      <li><em>Mozgást követő kötött anyag</em> – nem korlátoz</li>
      <li><em>Szilikonszegély</em> – a térdszorító a helyén marad</li>
    </ul>
    <p class="wsknee__zak">Mozogjon szabadabban – lépésről lépésre.</p>
  </div>
</div></section>

<section class="wsknee__s"><div class="wsknee__v wsknee__dva wsknee__dva--rev">
  <div class="wsknee__media"><video src="<?php echo esc_url( get_template_directory_uri() . '/img/kneesleeve/noriks-kneesleeve-koljeno-video.mp4' ); ?>" poster="<?php echo esc_url( get_template_directory_uri() . '/img/kneesleeve/noriks-kneesleeve-koljeno-video.jpg' ); ?>" autoplay muted loop playsinline webkit-playsinline preload="auto"></video></div>
  <div>
    <div class="wsknee__kicker">Térdtámasz</div>
    <h2 class="wsknee__h2">Stabilitás és védelem <em>a térdének</em></h2>
    <p class="wsknee__p">A térdszorító második bőrként öleli körül a térdet, és pontos, egyenletes támaszt ad az ízület körül. Nem egy ponton szorít, hanem a teljes felületen elosztja a nyomást – így alig érezni.</p>
    <p class="wsknee__p">Elkíséri Önt a hosszú vagy intenzív terhelés során, és <em>nagyobb stabilitást</em> és <em>tartós kényelmet</em> ad – a bemelegítéstől az utolsó kilométerig. Sokan hosszú sétákon vagy egész napos állás közben is viselik.</p>
    <ul class="wsknee__kv">
      <li><em>Második bőr</em> – mindössze 2 mm vékony kötött anyag</li>
      <li><em>Egyenletes támasz</em> – nyomáspontok nélkül</li>
      <li><em>Hosszú terheléshez</em> – több óra után is kényelmes</li>
    </ul>
    <p class="wsknee__zak">Nagyobb biztonság minden lépésnél.</p>
  </div>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v wsknee__dva">
  <div class="wsknee__media"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-kompresija.webp' ); ?>" alt="A kompressziós térdszorító körülöleli a térdet és a vádlit" loading="eager" decoding="async"></div>
  <div>
    <div class="wsknee__kicker">Edzés közben és után</div>
    <h2 class="wsknee__h2">Kellemes kompresszió <em>és könnyebb lábak</em></h2>
    <p class="wsknee__p">A térdszorító edzés közbeni és utáni viseletre készült. Az egyenletes kompresszió körülöleli a comb és a vádli izmait, így a láb kevésbé „lebeg” mozgás közben, és a fáradtság is könnyebben viselhető.</p>
    <p class="wsknee__p">Ezért sokan a sportolás után is magukon hagyják – a kellemesebb érzésért pihenés, hazautazás vagy nyújtás közben. A kötött anyag lélegzik, így hosszabb viselés után sem lesz meleg és ragacsos.</p>
    <ul class="wsknee__kv">
      <li><em>Edzés közben</em> – stabilitás és kontroll érzése</li>
      <li><em>Edzés után</em> – kellemes kompresszió pihenés közben</li>
      <li><em>Légáteresztő kötött anyag</em> – száraz és kellemes</li>
    </ul>
    <p class="wsknee__zak">A bemelegítéstől a nyújtásig – ugyanabban a párban.</p>
  </div>
</div></section>

<section class="wsknee__s"><div class="wsknee__v wsknee__dva wsknee__dva--rev">
  <div class="wsknee__media wsknee__media--kv"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-za-sve-aktivnosti-hu.webp' ); ?>" alt="Kompressziós térdszorító futáshoz, edzőterembe, focihoz, túrázáshoz és hosszú álláshoz" loading="eager" decoding="async"></div>
  <div>
    <div class="wsknee__kicker">Egy termék, sok helyzet</div>
    <h2 class="wsknee__h2">Egyetlen megoldás <em>mindenhez, amit csinál</em></h2>
    <p class="wsknee__p">A futástól és az edzőteremtől a fociig, a túrázásig vagy az egész napos állómunkáig – a kompressziós térdszorító az Ön igényeihez igazodik, és minden lépésnél megbízható kényelmet, stabilitást és védelmet nyújt.</p>
    <p class="wsknee__p">Az egyenletes támaszhoz azt javasoljuk, hogy <em>párban</em> viselje – mert ha az egyik térd szenved, a másik veszi át a terhet. Ezért a térdszorító párban érkezik, a bal és a jobb lábra.</p>
    <div class="wsknee__red3">
      <div><span class="wsknee__pi"><?php echo $wsk_svg; ?><circle cx="14" cy="4.5" r="2"/><path d="M8 21l3-6 3 2v4M6 12l3-3 4 1 3 3 3 1"/></svg></span><strong>Futás</strong><span>utak és ösvények</span></div>
      <div><span class="wsknee__pi"><?php echo $wsk_svg; ?><path d="M4 9v6M7 7v10M17 7v10M20 9v6M7 12h10"/></svg></span><strong>Edzőterem</strong><span>guggolás, kitörés</span></div>
      <div><span class="wsknee__pi"><?php echo $wsk_svg; ?><path d="M3 20l6-10 4 6 3-4 5 8z"/></svg></span><strong>Hegyek</strong><span>fel és le</span></div>
    </div>
    <p class="wsknee__zak">Viselje párban – mindkét láb egyensúlyáért.</p>
  </div>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Vásárlói tapasztalatok</div>
  <h2 class="wsknee__h2 wsknee__c">Mit mondanak azok, akik <em>ebben edzenek</em></h2>
  <div class="wsknee__grid wsknee__g3">
    <div class="wsknee__k wsknee__k--tekst"><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><strong>Újra félelem nélkül edzek</strong><p>Évekig kínlódtam a térdemmel, és ez a térdszorító igazi változást hozott. Újra edzhetek anélkül, hogy minden mozdulattól félnék.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">D</i>Dávid K.</span></div></div>
    <div class="wsknee__k wsknee__k--tekst"><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><strong>Nagy különbség az edzésen</strong><p>Amint elkezdtem hordani az edzéseken, nagy különbséget vettem észre – több stabilitás és sokkal több magabiztosság mozgás közben.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">G</i>Gergő P.</span></div></div>
    <div class="wsknee__k wsknee__k--tekst"><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><strong>Nem dörzsöl, nem tör fel</strong><p>Egy ultramaraton előtt vettem, és egy nappal előtte érkezett meg. Több mint 100.000 lépést tettem meg benne mindenféle dörzsölés és feltörés nélkül. Mindenkinek ajánlom, aki hosszú távot fut.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">N</i>Norbert A.</span></div></div>
  </div>
  <p class="wsknee__zak">Stabilitás, kényelem és magabiztosság – minden edzésen.</p>
</div></section>

<section class="wsknee__s"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Új generáció</div>
  <h2 class="wsknee__h2 wsknee__c">Könnyebb. Szellőzőbb. <em>Erősebb.</em></h2>
  <div class="wsknee__dvastolpca">
    <p class="wsknee__p">A kompressziós térdszorítók új generációja úgy készült, hogy optimális támaszt nyújtson, és hosszú távon kövesse a teljesítményét. A rugalmasságnak és a <em>célzott kompressziónak</em> köszönhetően az Ön mozdulataihoz igazodik – a gördülékeny mozgásért és a legnagyobb kényelemért.</p>
    <p class="wsknee__p"><em>Könnyű és ellenálló</em> kialakítása megfelel a sportolók igényeinek, közben megőrzi a <em>mozgás szabadságát</em> edzés közben. A régebbi modellhez képest a kötött anyag vékonyabb, simább, és nincsenek rajta vastag varrások.</p>
  </div>
  <div class="wsknee__grid wsknee__g3 wsknee__galerija3">
    <div class="wsknee__gm"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-trcanje-park.webp' ); ?>" alt="Futó kompressziós térdszorítóban a hídon" loading="eager" decoding="async"></div>
    <div class="wsknee__gm"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-v2-detalji-hu.webp' ); ?>" alt="A térdszorító részletei: csúszásgátló szilikon, ízületi támasz, vádlikompresszió" loading="eager" decoding="async"></div>
    <div class="wsknee__gm"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-usporedba-hu.webp' ); ?>" alt="A térdszorító új és régi változatának összehasonlítása" loading="eager" decoding="async"></div>
  </div>
  <p class="wsknee__zak">Vékonyabb anyag, ugyanaz a támasz – és teljes mozgásszabadság.</p>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v wsknee__dva">
  <div class="wsknee__media wsknee__media--cela"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-tablica-velicina-hu.webp' ); ?>" alt="Mérettáblázat combkörfogat szerint" loading="eager" decoding="async"></div>
  <div>
    <div class="wsknee__kicker">Méretek</div>
    <h2 class="wsknee__h2">Új méretek a <em>még jobb illeszkedésért</em></h2>
    <p class="wsknee__p">A mérettáblázatot többféle testalkathoz igazítottuk – hogy a térdszorító feszesen illeszkedjen, de ne szorítson. A megfelelő mérethez mérje meg a combkörfogatát a legszélesebb ponton, és nézze meg a táblázatot.</p>
    <div class="wsknee__tw"><table class="wsknee__tab"><thead><tr><th>Méret</th><th>Combkörfogat</th></tr></thead><tbody>
      <tr><td>S: 35 – 45 cm</td><td>35 – 45 cm</td></tr>
      <tr><td>M: 46 – 50 cm</td><td>46 – 50 cm</td></tr>
      <tr><td>L: 51 – 57 cm</td><td>51 – 57 cm</td></tr>
      <tr><td>XL: 58 – 63 cm</td><td>58 – 63 cm</td></tr>
      <tr><td>2XL: 64 – 69 cm</td><td>64 – 69 cm</td></tr>
      <tr><td>3XL: 70 – 75 cm</td><td>70 – 75 cm</td></tr>
    </tbody></table></div>
    <p class="wsknee__zak">Két méret között van? Válassza a kisebbet.</p>
  </div>
</div></section>

<section class="wsknee__s"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Vásárlói vélemények</div>
  <h2 class="wsknee__h2 wsknee__c">Vásárlói fotók – <em>valódi edzésen</em></h2>
  <p class="wsknee__p wsknee__c">Vásárlóink füvön, edzőszőnyegen és az úton is viselik – így néz ki rajtuk.</p>
  <div class="wsknee__grid wsknee__g3">
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-kupac-1.webp' ); ?>" alt="Vásárló fekete kompressziós térdszorítóban a füvön" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><p>Eddig remek – nagyon kényelmes, és egész nap tudom viselni.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">S</i>Szilvia D.</span></div></div>
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-kupac-2.webp' ); ?>" alt="Vásárló kompressziós térdszorítóban edzőszőnyegen" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><p>Nagyon tetszik a támasz, amit ad – magabiztosabban futok. Könnyebb felhúzni, mint a kompressziós leggingset.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">S</i>Sára D.</span></div></div>
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-kupac-3.webp' ); ?>" alt="Vásárló kompressziós térdszorítóban és sportcipőben az úton" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><p>Kiváló minőség! Hosszú futásokon és az edzőteremben is viseltem – remek támasz a térdnek. Melegen ajánlom.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">M</i>Mihály L.</span></div></div>
  </div>
  <p class="wsknee__zak">Jól illeszkedik, a helyén marad, és jól is néz ki.</p>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Valódi emberek, valódi edzések</div>
  <h2 class="wsknee__h2 wsknee__c">Nézze meg <em>mozgás közben</em></h2>
  <p class="wsknee__p wsknee__c">Futás, nyújtás, ugrások és hosszú séták – térdszorító, amely megváltoztatja, ahogyan mozog, lépésről lépésre.</p>
  <div class="wsknee__kar">
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-1.webp' ); ?>" alt="Futó kompressziós térdszorítóban a hídon" loading="eager" decoding="async"></div>
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-2.webp' ); ?>" alt="Sportoló felhúzza a kompressziós térdszorítót" loading="eager" decoding="async"></div>
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-3.webp' ); ?>" alt="Futás a parkban kompressziós térdszorítóval" loading="eager" decoding="async"></div>
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-4.webp' ); ?>" alt="Ugrás a pályán kompressziós térdszorítóban" loading="eager" decoding="async"></div>
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-5.webp' ); ?>" alt="Sportoló kompressziós térdszorítóban naplementekor" loading="eager" decoding="async"></div>
  </div>
  <p class="wsknee__zak">Próbálja ki, és érezze a különbséget mozgás közben.</p>
</div></section>

<section class="wsknee__s npg-s"><?php $npg = array( 'izdelek' => 'NORIKS KneeSleeve', 'barva' => '#d8dc1e' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>
</div>
<style>
.wsknee{color:#1c1c1c;font-family:inherit}
.wsknee__s{padding:72px 0;background:#fff}.wsknee__s.wsknee__s--bg{background:#f6f7dc}
.wsknee__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wsknee__c{text-align:center}
.wsknee__kicker{font-size:12.5px;letter-spacing:1.8px;text-transform:uppercase;color:#5c5e0c;margin:0 0 8px;font-weight:700}
.wsknee__kicker::before{content:"";display:inline-block;width:22px;height:2px;background:#d8dc1e;vertical-align:middle;margin:-2px 10px 0 0;border-radius:2px;box-shadow:0 0 0 1px rgba(92,94,12,.25)}
.wsknee__h2{font-size:clamp(24px,3vw,34px);font-weight:800;line-height:1.2;margin:0 0 18px;color:#1c1c1c}.wsknee__h2 em{font-style:italic;color:#5c5e0c}
.wsknee__p{font-size:15.5px;line-height:1.65;color:#333;margin:0 0 14px}.wsknee__p em{font-style:normal;font-weight:700;color:#1c1c1c}
.wsknee__zak{font-size:16px;font-weight:800;line-height:1.5;margin:18px 0 0}
.wsknee__v>.wsknee__zak{text-align:center}
.wsknee__dva .wsknee__zak{border-left:3px solid #d8dc1e;padding-left:14px}
/* trak */
.wsknee__s.wsknee__traka{padding:40px 0}
.wsknee__tmreza{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
.wsknee__tk{display:flex;align-items:center;gap:14px;background:#fff;border-radius:16px;padding:22px 18px;box-shadow:0 8px 24px rgba(92,94,12,.12)}
.wsknee__ti{flex:0 0 52px;width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,#1c1c1c,#3a3a3a);color:#d8dc1e;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 14px rgba(0,0,0,.22)}
.wsknee__tt strong{display:block;font-size:16.5px;font-weight:800;line-height:1.25}.wsknee__tt span{display:block;font-size:13.5px;line-height:1.4;color:#5a5f6b;margin-top:3px}
/* slika + besedilo */
.wsknee__dva{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}.wsknee__dva--rev>div:first-child{order:2}
.wsknee__media{position:relative;border-radius:16px;overflow:hidden;box-shadow:0 14px 34px rgba(0,0,0,.14);aspect-ratio:4/5;background:#e9e9e9}
.wsknee__media img,.wsknee__media video{width:100%;height:100%;object-fit:cover;display:block}
.wsknee__media--kv{aspect-ratio:1/1;background:#fff}.wsknee__media--kv img{object-fit:contain}
.wsknee__media--cela{aspect-ratio:auto;background:#fff}.wsknee__media--cela img{height:auto;object-fit:contain}
.wsknee__znacka{position:absolute;left:16px;top:16px;background:#d8dc1e;color:#1c1c1c;font-size:12px;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:7px 12px;border-radius:20px;box-shadow:0 4px 12px rgba(0,0,0,.15)}
.wsknee__kv{list-style:none;margin:4px 0 6px;padding:0}.wsknee__kv li{position:relative;padding-left:32px;margin:0 0 12px;font-size:15.5px;line-height:1.55;list-style:none}
.wsknee__kv li::before{content:"\2713";position:absolute;left:0;top:1px;width:21px;height:21px;border-radius:50%;background:#1c1c1c;color:#d8dc1e;font-size:12px;display:flex;align-items:center;justify-content:center}
.wsknee__kv em{font-style:normal;font-weight:800}
.wsknee__red3{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin:8px 0 6px}
.wsknee__red3>div{background:#fff;border-radius:14px;padding:16px 10px;text-align:center;box-shadow:0 6px 18px rgba(0,0,0,.06)}
.wsknee__red3 strong{display:block;font-size:15px}.wsknee__red3>div>span:not(.wsknee__pi){font-size:13px;color:#555}
.wsknee__pi{width:44px;height:44px;border-radius:50%;background:#eef0b4;color:#5c5e0c;display:flex;align-items:center;justify-content:center;margin:0 auto 8px}.wsknee__pi svg{width:22px;height:22px}
/* kartice */
.wsknee__grid{display:grid;gap:22px;margin-top:24px;align-items:stretch}.wsknee__g3{grid-template-columns:repeat(3,1fr)}
.wsknee__k{background:#fff;border-radius:16px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 8px 22px rgba(0,0,0,.08);transition:transform .2s,box-shadow .2s}
.wsknee__k:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(92,94,12,.18)}
.wsknee__km img{width:100%;aspect-ratio:4/5;object-fit:cover;display:block}
.wsknee__kt{padding:20px 22px 22px;flex:1;display:flex;flex-direction:column}.wsknee__kt strong{display:block;font-size:17px;margin:0 0 6px}.wsknee__kt p{margin:0 0 12px;font-size:15.5px;line-height:1.55;color:#333;flex:1}
.wsknee__k--tekst .wsknee__kt{padding:28px 26px}
.wsknee__oz{display:inline-block;align-self:flex-start;background:#d8dc1e;color:#1c1c1c;font-size:13px;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:5px 10px;border-radius:20px;margin-bottom:10px}
.wsknee__zv{color:#e0a33c;letter-spacing:2px;display:block;margin-bottom:8px}
.wsknee__ime{display:flex;align-items:center;gap:10px;font-weight:700;font-size:14px}
.wsknee__av{flex:0 0 34px;width:34px;height:34px;border-radius:50%;background:#eef0b4;color:#5c5e0c;font-style:normal;font-weight:800;font-size:14px;display:inline-flex;align-items:center;justify-content:center}
/* nova generacija */
.wsknee__dvastolpca{display:grid;grid-template-columns:1fr 1fr;gap:32px;margin-top:6px}
.wsknee__gm{border-radius:16px;overflow:hidden;box-shadow:0 10px 28px rgba(0,0,0,.10)}.wsknee__gm img{width:100%;aspect-ratio:1/1;object-fit:cover;display:block}
/* tabela */
.wsknee__tw{overflow-x:auto;margin:6px 0 4px}.wsknee__tab{width:100%;border-collapse:collapse;background:#fff;border-radius:14px;overflow:hidden;font-size:15px}
.wsknee__tab th,.wsknee__tab td{padding:11px 14px;border-bottom:1px solid #eee;text-align:left}.wsknee__tab th{background:#111!important;color:#fff!important;font-weight:700}
.wsknee__tab tr:nth-child(even) td{background:#fafaf0}
/* karusel */
.wsknee__kar{display:grid;grid-auto-flow:column;grid-auto-columns:calc((100% - 66px)/4);gap:22px;margin-top:24px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:thin;padding-bottom:8px}
.wsknee__kar>*{scroll-snap-align:start}
.wsknee__km2{border-radius:16px;overflow:hidden;box-shadow:0 10px 26px rgba(0,0,0,.12)}.wsknee__km2 img{width:100%;aspect-ratio:3/4;object-fit:cover;display:block}
@media (max-width:860px){.wsknee__s{padding:46px 0}.wsknee__s.wsknee__traka{padding:30px 0}
.wsknee__dva{grid-template-columns:1fr;gap:24px}.wsknee__dva--rev>div:first-child{order:0}
.wsknee__tmreza{grid-template-columns:1fr 1fr;gap:12px}.wsknee__tk{flex-direction:column;text-align:center;padding:18px 12px;gap:10px}.wsknee__tt strong{font-size:15px}
.wsknee__g3{grid-auto-flow:column;grid-auto-columns:82%;grid-template-columns:none;overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:6px}.wsknee__g3>*{scroll-snap-align:start}
.wsknee__dvastolpca{grid-template-columns:1fr;gap:0}.wsknee__kar{grid-auto-columns:72%}}
@media (max-width:767px){.wsknee__v{padding:0 16px}}
@media (max-width:420px){.wsknee__red3{grid-template-columns:1fr 1fr 1fr;gap:8px}.wsknee__red3>div{padding:12px 4px}.wsknee__red3 strong{font-size:13.5px}}
</style>
