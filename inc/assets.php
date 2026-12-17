<?php
/**
 * Styles and scripts. One CSS file, one deferred JS file, self-hosted fonts.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	function () {
		$css = ISH_DIR . '/assets/css/main.css';
		$js  = ISH_DIR . '/assets/js/main.js';
		wp_enqueue_style( 'ish', ISH_URI . '/assets/css/main.css', array(), ISH_VERSION . '.' . filemtime( $css ) );

		$deps = array();
		if ( class_exists( 'WooCommerce' ) ) {
			wp_enqueue_script( 'wc-cart-fragments' );
			$deps[] = 'wc-cart-fragments';
		}
		wp_enqueue_script(
			'ish',
			ISH_URI . '/assets/js/main.js',
			$deps,
			ISH_VERSION . '.' . filemtime( $js ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		$data = array(
			'home'      => home_url( '/' ),
			'storeApi'  => function_exists( 'ish_tr_lang' ) && ish_tr_lang() ? add_query_arg( 'ish_lang', ish_tr_lang(), rest_url( 'wc/store/v1/products' ) ) : rest_url( 'wc/store/v1/products' ),
			'lang'      => ish_lang(),
			'cartUrl'   => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '',
			'currency'  => '€',
			'tiers'     => ish_parse_tiers( ish_mod( 'tiers' ) ),
			'freeMin'   => (float) ish_mod( 'free_shipping_min' ),
			'i18n'      => array(
				'added'      => __( 'added to your cart', 'ish' ),
				'viewCart'   => __( 'View cart', 'ish' ),
				'noResults'  => __( 'No products found', 'ish' ),
				'allResults' => __( 'Show all results', 'ish' ),
				'boxes'      => __( 'boxes', 'ish' ),
				'box'        => __( 'box', 'ish' ),
				'perPiece'   => __( 'per piece', 'ish' ),
				'total'      => __( 'Total', 'ish' ),
				'save'       => __( 'you save', 'ish' ),
				'excl'       => __( 'excl. VAT', 'ish' ),
				'incl'       => __( 'incl. VAT', 'ish' ),
				'chooseSize' => __( 'Choose a size', 'ish' ),
				'incl21'     => __( 'incl. 21% VAT', 'ish' ),
				/* translators: 1: extra boxes, 2: discount percent */
				'more'       => __( 'Order %1$d more boxes and pay %2$s%% less per box.', 'ish' ),
				'top'        => __( 'You get the highest volume discount.', 'ish' ),
			),
		);
		wp_localize_script( 'ish', 'ISH', $data );

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}

		// Block styles only where block content is shown.
		if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() ) ) {
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'wp-block-library-theme' );
			wp_dequeue_style( 'global-styles' );
			wp_dequeue_style( 'classic-theme-styles' );
		}
		wp_dequeue_style( 'wc-blocks-style' );
	},
	20
);

/* We style WooCommerce ourselves: no default WooCommerce CSS. */
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

/**
 * Preload fonts and set the btw class before first paint (no flicker,
 * cache safe because it runs in the browser).
 */
add_action(
	'wp_head',
	function () {
		$fonts = array( 'inter-var.woff2', 'poppins-700.woff2' );
		foreach ( $fonts as $f ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( ISH_URI . '/assets/fonts/' . $f ) );
		}
		$def = 'incl' === ish_mod( 'vat_default' ) ? 'incl' : 'excl';
		echo "<script>(function(){var m=document.cookie.match(/(?:^|; )ish_vat=(incl|excl)/),v=m?m[1]:'" . esc_js( $def ) . "';document.documentElement.classList.add('vat-'+v,'js');})();</script>\n";
	},
	1
);

/**
 * Inline @font-face so the CSS file can be cached across theme updates of fonts.
 */
add_action(
	'wp_head',
	function () {
		$u = esc_url( ISH_URI . '/assets/fonts/' );
		echo '<style id="ish-fonts">'
			. "@font-face{font-family:Inter;font-style:normal;font-weight:400 700;font-display:swap;src:url({$u}inter-var.woff2) format('woff2')}"
			. "@font-face{font-family:Poppins;font-style:normal;font-weight:600;font-display:swap;src:url({$u}poppins-600.woff2) format('woff2')}"
			. "@font-face{font-family:Poppins;font-style:normal;font-weight:700;font-display:swap;src:url({$u}poppins-700.woff2) format('woff2')}"
			. "@font-face{font-family:Poppins;font-style:normal;font-weight:800;font-display:swap;src:url({$u}poppins-800.woff2) format('woff2')}"
			. "</style>\n";
	},
	2
);

/**
 * Admin: media picker for term images.
 */
add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( in_array( $hook, array( 'term.php', 'edit-tags.php' ), true ) ) {
			wp_enqueue_media();
			wp_enqueue_script( 'ish-admin', ISH_URI . '/assets/js/admin.js', array( 'jquery' ), ISH_VERSION, true );
		}
	}
);
