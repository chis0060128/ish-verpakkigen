<?php
/**
 * Appearance > ISH setup: a status check and one-click helpers for a fresh
 * install (business types, info pages, menus, classic checkout).
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_menu',
	function () {
		add_theme_page( __( 'ISH setup', 'ish' ), __( 'ISH setup', 'ish' ), 'manage_options', 'ish-setup', 'ish_setup_page' );
	}
);

/**
 * Starter pages (Dutch). Legal pages are drafts to be checked by a lawyer.
 *
 * @return array<string,array{0:string,1:string}>
 */
function ish_starter_pages() {
	$tel = esc_html( (string) ish_mod( 'phone' ) );
	return array(
		'over-ons'             => array( 'Over ons', '<p>ISH Verpakkingen is een Belgische groothandel in horecaverpakkingen. We leveren koffiebekers, foodboxen, soep- en saladebakken, pizzadozen, draagtassen en aluminium aan koffiebars, frituren, pizzeria\'s, bakkerijen, traiteurs en foodtrucks.</p><p>Je bestelt per doos, tegen groothandelsprijzen, en we leveren snel in heel België. Grote hoeveelheid nodig? Bel ons gerust op ' . $tel . '.</p><h2>Waar we voor staan</h2><ul><li>Eerlijke prijzen per doos, met staffelkorting</li><li>Snelle levering uit eigen voorraad</li><li>Persoonlijk contact met een vaste aanspreekpersoon</li></ul><p>[Vul hier het verhaal van het bedrijf aan: sinds wanneer, waar en wie.]</p>' ),
		'contact'              => array( 'Contact', '<p>Vragen over een product, een grote bestelling of je account? We helpen je graag.</p><ul><li>Telefoon: ' . $tel . '</li><li>E-mail: [e-mailadres]</li><li>Adres: [adres], België</li><li>Openingsuren: [ma – vr, uren]</li></ul><p>[Plaats hier het formulier van je formulierplugin, bv. Contact Form 7 of WPForms.]</p>' ),
		'levering-verzending'  => array( 'Levering & verzending', '<p>We leveren in heel België. Op voorraad en voor 14u besteld op een werkdag? Dan vertrekt je bestelling dezelfde dag.</p><ul><li>Bestelling onder het minimum: vaste verzendkost (zie winkelwagen)</li><li>Vanaf het minimum: gratis levering</li><li>Levertijd: 1 tot 2 werkdagen</li><li>Volle pallet: op afspraak, prijs op aanvraag</li></ul><h2 id="retour">Retourneren</h2><p>Ongeopende dozen kun je binnen 14 dagen na levering terugsturen. Meld je retour via de contactpagina. Voor zakelijke klanten gelden de algemene voorwaarden.</p>' ),
		'veelgestelde-vragen'  => array( 'Veelgestelde vragen', '<details><summary>Zijn jullie prijzen inclusief btw?</summary><p>We tonen prijzen standaard excl. btw. Met de knop bovenaan wissel je naar incl. btw.</p></details><details><summary>Wat is de minimale bestelling?</summary><p>Eén doos per product.</p></details><details><summary>Hoe werkt de staffelkorting?</summary><p>Hoe meer dozen van hetzelfde product, hoe lager de prijs per doos. Je ziet de korting op elke productpagina en ze wordt automatisch toegepast in je winkelwagen.</p></details><details><summary>Hoe kan ik betalen?</summary><p>Met Bancontact, KBC/CBC, Belfius, Visa, Mastercard of overschrijving.</p></details><details><summary>Wanneer wordt mijn bestelling geleverd?</summary><p>Voor 14u besteld, de volgende werkdag in België.</p></details><details><summary>Kan ik verpakking met mijn logo bestellen?</summary><p>Ja. Vraag een gratis offerte aan via Bedrukken met logo.</p></details>' ),
		'zakelijk'             => array( 'Zakelijk bestellen', '<p>Voor horecazaken, bakkers, traiteurs, foodtrucks en kantines: prijzen excl. btw, een correcte btw-factuur en snel opnieuw bestellen.</p><ul><li>Prijzen altijd excl. btw</li><li>Btw-nummer automatisch gecontroleerd</li><li>Staffelkorting op elke doos</li><li>Palletprijzen op aanvraag</li></ul><p><a href="' . esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/' ) ) . '">Maak een account aan</a> en kies bij het afrekenen voor “Bedrijf”.</p>' ),
		'bedrukken-met-logo'   => array( 'Bedrukken met logo', '<p>Laat bekers, zakken en pizzadozen bedrukken met je eigen logo. Stuur je logo, wij maken een gratis voorstel met prijs per aantal.</p><ol><li>Stuur je logo en de aantallen</li><li>Je krijgt een gratis proef en offerte</li><li>Na akkoord produceren en leveren we</li></ol><p>[Plaats hier het offerteformulier van je formulierplugin.]</p>' ),
		'prijsgarantie'        => array( 'Beste prijsgarantie', '<p>We kopen groot in en houden onze kosten laag. Daarom durven we het te zeggen: vind je het ergens goedkoper, dan doen wij beter.</p><h2>Zo werkt het</h2><ol><li>Stuur ons de link naar het product, de prijs die je zag en het aantal dozen (via de contactpagina of ' . $tel . ').</li><li>We controleren de prijs binnen 1 werkdag.</li><li>Je krijgt een prijs die lager ligt, voor dat product en dat aantal.</li></ol><h2>Voorwaarden</h2><ul><li>Zelfde product, maat en aantal per doos</li><li>Webshop gevestigd in België of Nederland</li><li>Prijs incl. verzendkosten, op voorraad</li><li>Geen tijdelijke acties of fouten</li></ul><p><strong>Concept: de exacte voorwaarden bevestigt ISH voor de lancering.</strong></p>' ),
		'shop-per-sector'      => array( 'Shop per sector', '<p>Kies je type zaak en zie meteen alle verpakkingen die erbij passen.</p><!-- wp:shortcode -->[ish_sectors]<!-- /wp:shortcode -->' ),
		'algemene-voorwaarden' => array( 'Algemene voorwaarden', '<p><strong>Concepttekst: laat deze pagina nakijken door een Belgische jurist voor de lancering.</strong></p><h2>1. Identiteit</h2><p>ISH Verpakkingen, [adres], ondernemingsnummer [KBO], btw BE[nummer], ' . $tel . '.</p><h2>2. Bestelling</h2><p>Een bestelling is definitief zodra je de bevestigingsmail ontvangt.</p><h2>3. Prijzen</h2><p>Prijzen worden standaard excl. btw getoond. Staffelkortingen gelden per product.</p><h2>4. Levering</h2><p>Zie Levering &amp; verzending.</p><h2>5. Betaling</h2><p>Via Mollie (Bancontact, kaart, KBC/CBC, Belfius) of overschrijving.</p><h2>6. Herroeping</h2><p>Consumenten hebben 14 dagen herroepingsrecht. Zie Herroepingsrecht.</p><h2>7. Toepasselijk recht</h2><p>Het Belgisch recht is van toepassing.</p>' ),
		'privacybeleid'        => array( 'Privacybeleid', '<p><strong>Concepttekst: laat deze pagina nakijken door een Belgische jurist voor de lancering.</strong></p><p>ISH Verpakkingen verwerkt je gegevens om je bestelling te leveren, te factureren en je te helpen bij vragen.</p><h2>Welke gegevens</h2><p>Naam, bedrijf, btw-nummer, adres, e-mail, telefoon en je bestellingen.</p><h2>Met wie we ze delen</h2><p>Onze betaalpartner Mollie, de vervoerder en onze hostingpartner, alleen voor zover nodig.</p><h2>Je rechten</h2><p>Je kunt je gegevens inkijken, laten verbeteren of laten wissen. Mail ons via [e-mailadres]. Je kunt ook klacht indienen bij de Gegevensbeschermingsautoriteit.</p>' ),
		'cookiebeleid'         => array( 'Cookiebeleid', '<p><strong>Concepttekst: laat deze pagina nakijken door een Belgische jurist voor de lancering.</strong></p><p>We gebruiken noodzakelijke cookies voor je winkelwagen, je login en je keuze voor prijzen excl. of incl. btw. Statistiek- en marketingcookies plaatsen we alleen als je daarvoor toestemming geeft.</p>' ),
		'herroepingsrecht'     => array( 'Herroepingsrecht', '<p><strong>Concepttekst: laat deze pagina nakijken door een Belgische jurist voor de lancering.</strong></p><p>Als consument heb je het recht om binnen 14 dagen na levering zonder opgave van reden af te zien van je aankoop. Stuur de producten ongeopend terug. Dit recht geldt niet voor zakelijke aankopen.</p><h2>Modelformulier</h2><p>Aan ISH Verpakkingen, [adres]: Ik deel u hierbij mede dat ik onze overeenkomst betreffende de verkoop van de volgende producten herroep: [producten], besteld op [datum], ontvangen op [datum]. Naam, adres, handtekening, datum.</p>' ),
	);
}

/**
 * Run a setup action.
 */
add_action(
	'admin_post_ish_setup',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'ish' ) );
		}
		check_admin_referer( 'ish_setup' );
		$do  = isset( $_POST['do'] ) ? sanitize_key( $_POST['do'] ) : '';
		$msg = '';

		if ( 'sectors' === $do && function_exists( 'ish_default_sectors' ) ) {
			$n = 0;
			foreach ( ish_default_sectors() as $slug => $s ) {
				if ( ! term_exists( $slug, 'ish_sector' ) ) {
					$r = wp_insert_term( $s[0], 'ish_sector', array( 'slug' => $slug, 'description' => $s[1] ) );
					if ( ! is_wp_error( $r ) ) {
						++$n;
						update_term_meta( $r['term_id'], 'ish_icon', $s[2] );
						update_term_meta( $r['term_id'], 'ish_color', $s[3] );
					}
				}
			}
			/* translators: %d: number created */
			$msg = sprintf( __( '%d business types created.', 'ish' ), $n );
		}

		if ( 'pages' === $do ) {
			$n = 0;
			foreach ( ish_starter_pages() as $slug => $p ) {
				if ( get_page_by_path( $slug ) ) {
					continue;
				}
				$id = wp_insert_post(
					array(
						'post_type'    => 'page',
						'post_status'  => 'publish',
						'post_name'    => $slug,
						'post_title'   => $p[0],
						'post_content' => $p[1],
					)
				);
				if ( $id && ! is_wp_error( $id ) ) {
					++$n;
					if ( 'algemene-voorwaarden' === $slug ) {
						update_option( 'woocommerce_terms_page_id', $id );
					}
					if ( 'privacybeleid' === $slug ) {
						update_option( 'wp_page_for_privacy_policy', $id );
					}
				}
			}
			/* translators: %d: number created */
			$msg = sprintf( __( '%d pages created.', 'ish' ), $n );
		}

		if ( 'menus' === $do ) {
			$locs = get_theme_mod( 'nav_menu_locations', array() );
			$defs = array(
				'footer_service' => array( __( 'Footer – customer service', 'ish' ), array( 'veelgestelde-vragen', 'levering-verzending', 'prijsgarantie', 'zakelijk', 'bedrukken-met-logo', 'contact' ) ),
				'footer_about'   => array( __( 'Footer – about & legal', 'ish' ), array( 'over-ons', 'algemene-voorwaarden', 'privacybeleid', 'cookiebeleid', 'herroepingsrecht' ) ),
			);
			foreach ( $defs as $loc => $def ) {
				if ( ! empty( $locs[ $loc ] ) ) {
					continue;
				}
				$menu_id = wp_create_nav_menu( $def[0] );
				if ( is_wp_error( $menu_id ) ) {
					continue;
				}
				foreach ( $def[1] as $slug ) {
					$page = get_page_by_path( $slug );
					if ( $page ) {
						wp_update_nav_menu_item(
							$menu_id,
							0,
							array(
								'menu-item-object-id' => $page->ID,
								'menu-item-object'    => 'page',
								'menu-item-type'      => 'post_type',
								'menu-item-status'    => 'publish',
							)
						);
					}
				}
				$locs[ $loc ] = $menu_id;
			}
			if ( empty( $locs['primary'] ) && function_exists( 'ish_top_categories' ) ) {
				$menu_id = wp_create_nav_menu( __( 'Main bar', 'ish' ) );
				if ( ! is_wp_error( $menu_id ) ) {
					foreach ( array_slice( ish_top_categories(), 0, 6 ) as $c ) {
						wp_update_nav_menu_item(
							$menu_id,
							0,
							array(
								'menu-item-object-id' => $c->term_id,
								'menu-item-object'    => 'product_cat',
								'menu-item-type'      => 'taxonomy',
								'menu-item-status'    => 'publish',
							)
						);
					}
					$locs['primary'] = $menu_id;
				}
			}
			set_theme_mod( 'nav_menu_locations', $locs );
			$msg = __( 'Menus created and assigned.', 'ish' );
		}

		if ( 'translations' === $do && function_exists( 'ish_tr_import' ) ) {
			/* translators: %d: number of texts */
			$msg = sprintf( __( '%d French and English texts filled in.', 'ish' ), ish_tr_import( false ) );
		}

		if ( 'classic' === $do && function_exists( 'wc_get_page_id' ) ) {
			foreach ( array( 'cart' => '[woocommerce_cart]', 'checkout' => '[woocommerce_checkout]' ) as $page => $sc ) {
				$id = wc_get_page_id( $page );
				if ( $id > 0 ) {
					wp_update_post(
						array(
							'ID'           => $id,
							'post_content' => '<!-- wp:shortcode -->' . $sc . '<!-- /wp:shortcode -->',
						)
					);
				}
			}
			$msg = __( 'Cart and checkout now use the classic shortcodes.', 'ish' );
		}

		if ( function_exists( 'ish_flush_menu_cache' ) ) {
			ish_flush_menu_cache();
		}
		wp_safe_redirect( add_query_arg( array( 'page' => 'ish-setup', 'ish_msg' => rawurlencode( $msg ) ), admin_url( 'themes.php' ) ) );
		exit;
	}
);

/**
 * Is the checkout page still the Checkout block?
 *
 * @return bool
 */
function ish_checkout_is_block() {
	if ( ! function_exists( 'wc_get_page_id' ) ) {
		return false;
	}
	$id = wc_get_page_id( 'checkout' );
	return $id > 0 && has_block( 'woocommerce/checkout', $id );
}

/**
 * Admin notice when the checkout still uses blocks.
 */
add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! ish_checkout_is_block() ) {
			return;
		}
		echo '<div class="notice notice-warning"><p>' . wp_kses_post( sprintf( /* translators: %s: link */ __( 'ISH theme: the B2B checkout fields (company, VAT number) need the classic checkout. <a href="%s">Switch it in ISH setup</a>.', 'ish' ), esc_url( admin_url( 'themes.php?page=ish-setup' ) ) ) ) . '</p></div>';
	}
);

/**
 * The setup screen.
 */
function ish_setup_page() {
	$checks = array(
		array( class_exists( 'WooCommerce' ), __( 'WooCommerce is active', 'ish' ) ),
		array( ! ish_checkout_is_block(), __( 'Checkout uses the classic checkout (needed for VAT number fields)', 'ish' ) ),
		array( 'no' === get_option( 'woocommerce_prices_include_tax' ), __( 'Prices are entered excl. VAT (WooCommerce > Settings > Tax)', 'ish' ) ),
		array( 'yes' === get_option( 'woocommerce_calc_taxes' ), __( 'Taxes are enabled with a 21% standard rate for Belgium', 'ish' ) ),
		array( (bool) get_option( 'permalink_structure' ), __( 'Pretty permalinks are on (Settings > Permalinks)', 'ish' ) ),
		array( in_array( 'fr_BE', get_available_languages(), true ) || in_array( 'fr_FR', get_available_languages(), true ), __( 'French language files for WordPress and WooCommerce are installed (for /fr/)', 'ish' ) ),
		array( ish_seo_plugin_active(), __( 'An SEO plugin is active (Rank Math or Yoast)', 'ish' ) ),
		array( class_exists( 'Mollie\\WooCommerce\\Plugin' ) || defined( 'M4W_PLUGIN_DIR' ) || ish_plugin_active( 'mollie-payments-for-woocommerce/mollie-payments-for-woocommerce.php' ), __( 'Mollie Payments for WooCommerce is active (Bancontact)', 'ish' ) ),
		array( taxonomy_exists( 'ish_sector' ) && wp_count_terms( array( 'taxonomy' => 'ish_sector', 'hide_empty' => false ) ) > 0, __( 'Business types exist', 'ish' ) ),
		array( (bool) get_page_by_path( 'algemene-voorwaarden' ), __( 'Info and legal pages exist', 'ish' ) ),
	);
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$msg = isset( $_GET['ish_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['ish_msg'] ) ) : '';
	echo '<div class="wrap"><h1>' . esc_html__( 'ISH setup', 'ish' ) . '</h1>';
	if ( $msg ) {
		echo '<div class="notice notice-success"><p>' . esc_html( $msg ) . '</p></div>';
	}
	echo '<h2>' . esc_html__( 'Status', 'ish' ) . '</h2><ul>';
	foreach ( $checks as $c ) {
		echo '<li>' . ( $c[0] ? '✅ ' : '⚠️ ' ) . esc_html( $c[1] ) . '</li>';
	}
	echo '</ul><h2>' . esc_html__( 'One-click helpers', 'ish' ) . '</h2><p>' . esc_html__( 'Each helper only adds what is missing; nothing is overwritten except the cart/checkout page content.', 'ish' ) . '</p>';
	$buttons = array(
		'sectors' => __( 'Create default business types', 'ish' ),
		'pages'   => __( 'Create info and legal pages (Dutch drafts)', 'ish' ),
		'menus'   => __( 'Create and assign menus', 'ish' ),
		'classic' => __( 'Switch cart and checkout to classic', 'ish' ),
	);
	if ( function_exists( 'ish_tr_import' ) ) {
		$buttons['translations'] = __( 'Fill in French and English texts (empty fields only)', 'ish' );
	}
	foreach ( $buttons as $do => $label ) {
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline-block;margin:0 8px 8px 0">';
		wp_nonce_field( 'ish_setup' );
		echo '<input type="hidden" name="action" value="ish_setup"><input type="hidden" name="do" value="' . esc_attr( $do ) . '">';
		submit_button( $label, 'secondary', 'submit', false );
		echo '</form>';
	}
	echo '<p><a class="button button-primary" href="' . esc_url( admin_url( 'customize.php?autofocus[panel]=ish' ) ) . '">' . esc_html__( 'Open theme settings', 'ish' ) . '</a></p></div>';
}

/**
 * is_plugin_active() without requiring plugin.php everywhere.
 *
 * @param string $file Plugin file.
 * @return bool
 */
function ish_plugin_active( $file ) {
	return in_array( $file, (array) get_option( 'active_plugins', array() ), true );
}
