<?php
/**
 * 6 izdelkov, prenesenih s HR 3. 12. 2026 (HU): Comfort (tank), UtilityPants, PureTitan, ShapeBody (gordura), Leash, KneeSleeve.
 * Tabele velikosti (zavihek + modal) in cena tave po premeru. Samo barve in velikosti, ki so v dobavi.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( ! function_exists( 'noriks_port6_tip' ) ) {
	function noriks_port6_tip( $product_id = null ) {
		if ( ! function_exists( 'noriks_is_type' ) ) { return ''; }
		foreach ( array( 'tank', 'utilitypants', 'puretitan', 'gordura', 'leash', 'kneesleeve', 'grandpa', 'straw' ) as $t ) {
			if ( noriks_is_type( $t, $product_id ) ) { return $t; }
		}
		return '';
	}

	function noriks_port6_tabela( $product_id = null ) {
		$t = array(
			'tank' => array(
				'uvod' => 'A méretet a <strong>mellbőség</strong> alapján válassza ki – mérőszalaggal, a mell legteltebb pontján mérve.',
				'glava' => array( 'Méret', 'Mellbőség' ),
				'vrstice' => array( array( 'S', '84 – 89 cm' ), array( 'M', '89 – 97 cm' ), array( 'L', '97 – 104 cm' ), array( 'XL', '104 – 112 cm' ), array( '2XL', '112 – 119 cm' ), array( '3XL', '119 – 127 cm' ) ),
				'opomba' => 'Két méret között van? A lazább fazonhoz a nagyobbat, az erősebb tartáshoz a kisebbet válassza.',
			),
			'kneesleeve' => array(
				'uvod' => 'A méretet a <strong>combkörfogat</strong> alapján válassza ki – mérje meg mérőszalaggal a comb legszélesebb részén.',
				'glava' => array( 'Méret', 'Combkörfogat' ),
				'vrstice' => array( array( 'S', '35 – 45 cm' ), array( 'M', '46 – 50 cm' ), array( 'L', '51 – 57 cm' ), array( 'XL', '58 – 63 cm' ), array( '2XL', '64 – 69 cm' ), array( '3XL', '70 – 75 cm' ) ),
				'opomba' => 'Két méret között van? Válassza a kisebbet.',
			),
			'gordura' => array(
				'uvod' => 'A body <strong>hat méretben</strong> kapható, S-től 3XL-ig.',
				'glava' => array( 'Méret', 'Konfekcióméret (EU)' ),
				'vrstice' => array( array( 'S', '36 – 38' ), array( 'M', '38 – 40' ), array( 'L', '40 – 42' ), array( 'XL', '42 – 44' ), array( '2XL', '44 – 46' ), array( '3XL', '46 – 48' ) ),
				'opomba' => 'Válassza azt a méretet, amelyet általában hord.',
			),
			'puretitan' => array(
				'uvod' => 'A serpenyő három átmérőben kapható – válasszon aszerint, <strong>hány főre főz</strong>.',
				'glava' => array( 'Átmérő', 'Kinek ajánljuk' ),
				'vrstice' => array( array( '26 cm', '3 tojás · 1–2 adag – gyors, mindennapi főzéshez' ), array( '28 cm', '5 tojás · 2–3 adag – a leggyakoribb választás a mindennapokra' ), array( '30 cm', '8 tojás · 3–4 adag – családnak és nagyobb adagokhoz' ) ),
				'opomba' => '',
			),
			'utilitypants' => array(
				'uvod' => '<strong>Szabás: normál és szűk között.</strong> Ha két méret között van, <strong>a nagyobb méretet javasoljuk</strong>. Minden méret cm-ben értendő.',
				'glava' => array( 'Méret', 'Derék', 'Csípő', 'Testmagasság', 'Hossz', 'Belső szárhossz' ),
				'vrstice' => array( array( 'S', '78–82', '94–98', '170–175', '102', '76,2' ), array( 'M', '82–86', '98–102', '175–180', '104', '77' ), array( 'L', '86–91', '102–107', '180–185', '106', '77,8' ), array( 'XL', '91–96', '107–112', '185–190', '108', '78,6' ), array( '2XL', '96–102', '112–118', '185–190', '110', '79,4' ), array( '3XL', '102–107', '119–125', '190–195', '111', '80,2' ) ),
				'opomba' => '<strong>Derék:</strong> körfogat a csípőcsont teteje és a legalsó borda között félúton. <strong>Csípő:</strong> a legszélesebb részen, kb. 4 cm-rel a cipzár alatt. <strong>Belső szárhossz:</strong> a lépéstől a bokáig (a nadrág mérete, nem a testé).',
			),
		);
		$k = noriks_port6_tip( $product_id );
		return isset( $t[ $k ] ) ? $t[ $k ] : array();
	}

	/** PureTitan: cena na kos po premeru => array( redna, array( 1 kos, 2 kosa, 3 kosi ) ). Paket = vsota cen na kos izbranih premerov. */
	function noriks_puretitan_cene() {
		return array(
			'26 cm' => array( 47990, array( 23990, 19490, 16990 ) ),
			'28 cm' => array( 51990, array( 25990, 20990, 18490 ) ),
			'30 cm' => array( 55990, array( 27990, 22490, 19990 ) ),
		);
	}
}
