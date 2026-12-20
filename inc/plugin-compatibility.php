<?php
/**
 * Optional plugin compatibility for SystemStrap-owned page contracts.
 *
 * @package systemstrap
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return whether the compatibility layer should initialize theme-owned Woo support.
 *
 * The legacy companion may remain installed. If it is still active, its early
 * bootstrap is allowed to finish the request so duplicate historical hooks do
 * not run beside the first-class theme implementation.
 *
 * @return bool
 */
function strap_should_load_woocommerce_integration() {
	return class_exists( 'WooCommerce' ) && ! function_exists( 'strap_woocommerce_init' );
}

if ( strap_should_load_woocommerce_integration() ) {
	require_once get_template_directory() . '/inc/woocommerce-integration.php';
}

/**
 * Return whether the current frontend request needs WooCommerce legacy layout CSS.
 *
 * @return bool
 */
function strap_is_woocommerce_legacy_layout_context() {
	if ( is_admin() ) {
		return true;
	}

	$conditionals = array( 'is_woocommerce', 'is_cart', 'is_checkout', 'is_account_page', 'is_wc_endpoint_url' );

	foreach ( $conditionals as $conditional ) {
		if ( function_exists( $conditional ) && call_user_func( $conditional ) ) {
			return true;
		}
	}

	$post_type = get_query_var( 'post_type' );

	if ( 'product' === $post_type || ( is_array( $post_type ) && in_array( 'product', $post_type, true ) ) ) {
		return true;
	}

	$post = get_queried_object();

	if ( ! $post instanceof WP_Post || '' === $post->post_content ) {
		return false;
	}

	if ( false !== strpos( $post->post_content, '<!-- wp:woocommerce/' ) ) {
		return true;
	}

	$shortcodes = array(
		'add_to_cart',
		'add_to_cart_url',
		'best_selling_products',
		'featured_products',
		'order_tracking',
		'product',
		'product_attribute',
		'product_categories',
		'product_category',
		'product_page',
		'products',
		'recent_products',
		'sale_products',
		'shop_messages',
		'top_rated_products',
		'woocommerce_cart',
		'woocommerce_checkout',
		'woocommerce_my_account',
	);

	foreach ( $shortcodes as $shortcode ) {
		if ( has_shortcode( $post->post_content, $shortcode ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Keep WooCommerce's legacy layout styles off unrelated frontend requests.
 *
 * WooCommerce block assets remain authoritative for the Customer Account and
 * Mini-Cart blocks in the global header.
 *
 * @param array $styles WooCommerce frontend stylesheet definitions.
 * @return array
 */
function strap_filter_woocommerce_legacy_layout_styles( $styles ) {
	if ( strap_is_woocommerce_legacy_layout_context() ) {
		return $styles;
	}

	unset( $styles['woocommerce-layout'], $styles['woocommerce-smallscreen'] );

	return $styles;
}
add_filter( 'woocommerce_enqueue_styles', 'strap_filter_woocommerce_legacy_layout_styles' );

/**
 * Return whether the theme-owned BuddyPress integration should initialize.
 *
 * The companion remains authoritative while it is active so its historical
 * hooks cannot run beside the first-class theme bridge during migration.
 *
 * @return bool
 */
function strap_should_load_buddypress_integration() {
	return class_exists( 'BuddyPress' ) && ! function_exists( 'strap_buddypress_init' );
}

if ( strap_should_load_buddypress_integration() ) {
	require_once get_template_directory() . '/inc/buddypress-integration.php';
}

/**
 * Restore the SystemStrap content-width contract on WooCommerce page wrappers.
 */
function strap_enqueue_woocommerce_width_compatibility() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	/* WooCommerce applies a generic 1000px block-theme max-width to Cart,
	 * Checkout, and Account application wrappers. SystemStrap already owns the
	 * page-width contract, so this restores its contentSize; it is not component styling. */
	$css = '
.woocommerce-cart main .woocommerce,
.woocommerce-checkout main .woocommerce,
.woocommerce-account main .woocommerce {
	max-width: var(--wp--style--global--content-size) !important;
}
';

	wp_add_inline_style( 'strap-main-styles', $css );
}
add_action( 'wp_enqueue_scripts', 'strap_enqueue_woocommerce_width_compatibility', 9 );

/**
 * Preserve compact grouped-product quantity dimensions within the form baseline.
 */
function strap_enqueue_woocommerce_grouped_product_quantity_compatibility() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	$css = '
/*
 * Grouped product quantity controls
 *
 * WooCommerce only constrains the native grouped quantity input width and
 * alignment. SystemStrap\'s global form-control defaults therefore remain in
 * force and are intentionally too generous for this compact table context.
 *
 * Preserve the SystemStrap form-control surface, border, radius, shadow,
 * colors, and focus treatment; only adapt the dimensional properties required
 * by the grouped-product quantity role.
 */
.wp-block-woocommerce-add-to-cart-form .woocommerce-grouped-product-list-item__quantity .quantity .qty {
	box-sizing: border-box;
	font-size: var(--wp--preset--font-size--small);
	line-height: 1.4;
	padding-block: var(--wp--preset--spacing--20);
	padding-inline: var(--wp--preset--spacing--20);
}
';

	wp_add_inline_style( 'strap-main-styles', $css );
}
add_action( 'wp_enqueue_scripts', 'strap_enqueue_woocommerce_grouped_product_quantity_compatibility', 9 );

/**
 * Return safe custom Product Template surface declarations.
 *
 * @param array $parsed_block Parsed block data.
 * @return array<string, string>
 */
function strap_get_woocommerce_product_template_custom_surface_declarations( $parsed_block ) {
	$attributes = isset( $parsed_block['attrs'] ) && is_array( $parsed_block['attrs'] ) ? $parsed_block['attrs'] : array();
	$style      = isset( $attributes['style'] ) && is_array( $attributes['style'] ) ? $attributes['style'] : array();
	$color      = isset( $style['color'] ) && is_array( $style['color'] ) ? $style['color'] : array();
	$values     = array(
		'background' => isset( $color['background'] ) && is_string( $color['background'] ) ? $color['background'] : '',
		'gradient'   => isset( $color['gradient'] ) && is_string( $color['gradient'] ) ? $color['gradient'] : '',
	);
	$styles     = array();

	foreach ( $values as $property => $value ) {
		if ( '' === trim( $value ) ) {
			continue;
		}

		$declaration = safecss_filter_attr( '--strap-woocommerce-product-template-' . $property . ':' . trim( $value ) . ';' );

		if ( str_starts_with( $declaration, '--strap-woocommerce-product-template-' . $property . ':' ) ) {
			$styles[ $property ] = rtrim( $declaration, ';' );
		}
	}

	return $styles;
}

/**
 * Route custom Product Template paint to WooCommerce's public product items.
 *
 * @param string $block_content Rendered block markup.
 * @param array  $parsed_block  Parsed block data.
 * @return string
 */
function strap_render_woocommerce_product_template_compatibility( $block_content, $parsed_block ) {
	$styles = strap_get_woocommerce_product_template_custom_surface_declarations( $parsed_block );

	if ( empty( $styles ) || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $block_content;
	}

	$processor = new WP_HTML_Tag_Processor( $block_content );

	if ( ! $processor->next_tag( array( 'tag_name' => 'ul' ) ) ) {
		return $block_content;
	}

	foreach ( array_keys( $styles ) as $property ) {
		$processor->add_class( 'has-strap-woocommerce-product-template-custom-' . $property );
	}

	$current_style = trim( (string) $processor->get_attribute( 'style' ) );
	$processor->set_attribute( 'style', trim( $current_style . ';' . implode( ';', $styles ), ';' ) . ';' );

	return $processor->get_updated_html();
}

/**
 * Register Product Template compatibility only while WooCommerce is active.
 */
function strap_register_woocommerce_product_template_compatibility() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	add_filter( 'render_block_woocommerce/product-template', 'strap_render_woocommerce_product_template', 10, 2 );
}
add_action( 'init', 'strap_register_woocommerce_product_template_compatibility', 20 );

/**
 * Coordinate Product Template paint compatibility and optional presentation.
 *
 * @param string $block_content Rendered block markup.
 * @param array  $parsed_block  Parsed block data.
 * @return string
 */
function strap_render_woocommerce_product_template( $block_content, $parsed_block ) {
	$block_content = strap_render_woocommerce_product_template_compatibility( $block_content, $parsed_block );

	if ( function_exists( 'strap_woocommerce_render_product_template_presentation' ) ) {
		$block_content = strap_woocommerce_render_product_template_presentation( $block_content, $parsed_block );
	}

	return $block_content;
}

/**
 * Generate Product Template presentation compatibility CSS.
 *
 * @return string
 */
function strap_get_woocommerce_product_template_compatibility_css() {
	$settings  = wp_get_global_settings();
	$colors    = $settings['color']['palette']['theme'] ?? array();
	$gradients = $settings['color']['gradients']['theme'] ?? array();
	$root      = ':is(.wp-block-woocommerce-product-template, .wc-block-product-template)';
	$css       = '
/* Woo Product Template compatibility: direct public product items own paint. */
' . $root . '.has-strap-woocommerce-product-template-custom-background { background-color: transparent !important; }
' . $root . '.has-strap-woocommerce-product-template-custom-background > li.wc-block-product { background-color: var(--strap-woocommerce-product-template-background) !important; }
' . $root . '.has-strap-woocommerce-product-template-custom-gradient { background-image: none !important; }
' . $root . '.has-strap-woocommerce-product-template-custom-gradient > li.wc-block-product { background-image: var(--strap-woocommerce-product-template-gradient) !important; }

/* Woo Stack has no parent gap support; normalize its public item seam only. */
' . $root . '.is-product-collection-layout-list > li.wc-block-product:not(:last-child) { margin-block-end: var(--wp--style--block-gap, var(--wp--preset--spacing--30)); }

/* Product Template owns this default; an authored Product Button size wins. */
.wc-block-product-template > li.wc-block-product .wp-block-button.wc-block-components-product-button > .wp-block-button__link.wp-element-button.wc-block-components-product-button__button:not(:where(
	[style*="font-size"],
	.has-x-small-font-size,
	.has-small-font-size,
	.has-medium-font-size,
	.has-large-font-size,
	.has-x-large-font-size,
	.has-xx-large-font-size,
	.has-xxx-large-font-size,
	.has-huge-font-size
)) { font-size: var(--wp--preset--font-size--small); }
';

	foreach ( $colors as $color ) {
		$slug = sanitize_title( $color['slug'] ?? '' );

		if ( '' === $slug ) {
			continue;
		}

		$css .= sprintf(
			"%1\$s.has-%2\$s-background-color { background-color: transparent !important; }\n%1\$s.has-%2\$s-background-color > li.wc-block-product { background-color: var(--wp--preset--color--%2\$s) !important; }\n",
			$root,
			$slug
		);
	}

	foreach ( $gradients as $gradient ) {
		$slug = sanitize_title( $gradient['slug'] ?? '' );

		if ( '' === $slug ) {
			continue;
		}

		$css .= sprintf(
			"%1\$s.has-%2\$s-gradient-background { background-image: none !important; }\n%1\$s.has-%2\$s-gradient-background > li.wc-block-product { background-image: var(--wp--preset--gradient--%2\$s) !important; }\n",
			$root,
			$slug
		);
	}

	return $css;
}

/**
 * Emit Product Template compatibility in the active Global Styles lane.
 */
function strap_enqueue_woocommerce_product_template_compatibility() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	strap_ensure_global_styles_handle();
	wp_add_inline_style( 'global-styles', strap_get_woocommerce_product_template_compatibility_css() );
}
add_action( 'wp_enqueue_scripts', 'strap_enqueue_woocommerce_product_template_compatibility', 9998 );
add_action( 'enqueue_block_editor_assets', 'strap_enqueue_woocommerce_product_template_compatibility', 9998 );

/**
 * Return baseline Woo Product Reviews compatibility CSS.
 *
 * This keeps public review output coherent with SystemStrap Comments without
 * applying optional List or Panel presentation.
 *
 * @return string
 */
function strap_get_woocommerce_reviews_compatibility_css() {
	return '
/* Woo Product Reviews baseline: native review data and interaction remain Woo-owned. */
.wp-block-woocommerce-product-reviews { display: grid; gap: var(--wp--preset--spacing--30); }
.wp-block-woocommerce-product-reviews :is(.wp-block-woocommerce-product-review-template, #reviews #comments > .commentlist) { list-style: none; margin: 0; padding: 0; }
.wp-block-woocommerce-product-reviews :is(.wp-block-woocommerce-product-review-template, #reviews #comments > .commentlist) > li + li { margin-top: var(--wp--preset--spacing--30); }
.wp-block-woocommerce-product-reviews :is(.wp-block-woocommerce-product-review-author-name, #reviews #comments .comment-author) { font-weight: var(--wp--custom--font-weight-button); }
.wp-block-woocommerce-product-reviews :is(.wp-block-woocommerce-product-review-date, #reviews #comments .meta) { font-size: var(--wp--preset--font-size--small); opacity: .68; }
.wp-block-woocommerce-product-reviews :is(.wp-block-woocommerce-product-review-content, #reviews #comments .description) { font-size: var(--wp--preset--font-size--medium); }
.wp-block-woocommerce-product-reviews :is(.wp-block-woocommerce-product-review-template, #reviews #comments .commentlist) ol { list-style: none; margin: var(--wp--preset--spacing--20) 0 0 var(--wp--preset--spacing--30); padding: var(--wp--preset--spacing--20) 0 0 var(--wp--preset--spacing--20); }
.wp-block-woocommerce-product-reviews .comment-respond { display: grid; gap: var(--wp--preset--spacing--20); }
.wp-block-woocommerce-product-reviews .comment-respond :is(.comment-form-author, .comment-form-email, .comment-form-url, .comment-form-comment, .comment-form-rating, .comment-form-cookies-consent, .form-submit) { margin: 0; }
.wp-block-woocommerce-product-reviews .comment-respond :is(.comment-form-author, .comment-form-email, .comment-form-url, .comment-form-comment, .comment-form-rating) > label { display: block; margin-bottom: var(--wp--preset--spacing--10); }
.wp-block-woocommerce-product-reviews .comment-respond form.comment-form { display: grid; gap: var(--wp--preset--spacing--20); }
.wp-block-woocommerce-product-reviews .comment-respond form.comment-form > .form-submit { margin-top: var(--wp--preset--spacing--10) !important; }
.wp-block-woocommerce-product-details #reviews .comment-respond { display: grid; gap: var(--wp--preset--spacing--20); }
.wp-block-woocommerce-product-details #reviews .comment-respond :is(.comment-form-author, .comment-form-email, .comment-form-url, .comment-form-comment, .comment-form-rating, .comment-form-cookies-consent, .form-submit) { margin: 0; }
.wp-block-woocommerce-product-details #reviews .comment-respond :is(.comment-form-author, .comment-form-email, .comment-form-url, .comment-form-comment, .comment-form-rating) > label { display: block; margin-bottom: var(--wp--preset--spacing--10); }
.wp-block-woocommerce-product-details #reviews .comment-respond form.comment-form { display: grid; gap: var(--wp--preset--spacing--20); }
.wp-block-woocommerce-product-details #reviews .comment-respond :is(.comment-form-author, .comment-form-email, .comment-form-url) > input,
.wp-block-woocommerce-product-details #reviews .comment-respond .comment-form-comment > textarea { box-sizing: border-box; display: block; inline-size: 100%; }
.wp-block-woocommerce-product-details #reviews .comment-respond form.comment-form > .form-submit { margin-top: var(--wp--preset--spacing--10) !important; }
.wp-block-woocommerce-product-reviews :is(.wp-block-woocommerce-product-reviews-pagination, .woocommerce-pagination) { display: flex; flex-wrap: wrap; gap: var(--wp--preset--spacing--20); font-size: var(--wp--preset--font-size--small); }
';
}

/**
 * Emit Product Reviews baseline compatibility in the Global Styles lane.
 */
function strap_enqueue_woocommerce_reviews_compatibility() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	strap_ensure_global_styles_handle();
	wp_add_inline_style( 'global-styles', strap_get_woocommerce_reviews_compatibility_css() );
}
add_action( 'wp_enqueue_scripts', 'strap_enqueue_woocommerce_reviews_compatibility', 9998 );
add_action( 'enqueue_block_editor_assets', 'strap_enqueue_woocommerce_reviews_compatibility', 9998 );

/**
 * Return baseline My Account compatibility CSS.
 *
 * This normalizes only WooCommerce's stable public application markup to the
 * existing SystemStrap typography, control, table, and spacing contracts.
 * Optional System UI presentation remains companion-owned.
 *
 * @return string
 */
function strap_get_woocommerce_account_compatibility_css() {
	return '
/* Woo My Account baseline: public application semantics remain Woo-owned. */
.woocommerce-account .woocommerce-MyAccount-navigation > ul { list-style: none; margin: 0; padding: 0; }
.woocommerce-account .woocommerce-MyAccount-navigation li { margin: 0; padding: 0 !important; }
.woocommerce-account .woocommerce-MyAccount-navigation li + li { margin-top: 0; }
.woocommerce-account .woocommerce-MyAccount-navigation a { display: block; padding: var(--wp--preset--spacing--10) var(--wp--preset--spacing--20); font-family: var(--wp--preset--font-family--button); font-weight: var(--wp--custom--font-weight-nav); line-height: 1.3; text-decoration: none; }
.woocommerce-account .woocommerce-MyAccount-navigation a:hover { text-decoration: underline; }
.woocommerce-account .woocommerce-MyAccount-navigation a[aria-current="page"] { font-weight: var(--wp--custom--font-weight-heading); }
.woocommerce-account .woocommerce-MyAccount-content { display: grid; gap: var(--wp--preset--spacing--30); }
.woocommerce-account .woocommerce :is(h2, h3) { font-family: var(--wp--preset--font-family--heading); font-weight: var(--wp--custom--font-weight-heading); }
.woocommerce-account .woocommerce :is(.woocommerce-form-row, .form-row) { margin: 0 0 var(--wp--preset--spacing--20); }
.woocommerce-account .woocommerce :is(.woocommerce-form-row, .form-row) > label { display: block; margin-bottom: var(--wp--preset--spacing--10); line-height: 1.6 !important; }
/* Woo block-theme form-row selectors load after global styles; preserve only the theme-owned text-control typography. */
.woocommerce-account .woocommerce :is(input.input-text, textarea.input-text, select) { font-family: var(--wp--preset--font-family--body) !important; font-size: var(--wp--preset--font-size--medium) !important; font-weight: var(--wp--custom--font-weight-body) !important; line-height: 1.6 !important; }
.woocommerce-account .woocommerce :is(input, select, textarea):disabled { cursor: not-allowed; opacity: .65; }
.woocommerce-account .woocommerce .woocommerce-invalid :is(input, select, textarea) { border-color: var(--wp--custom--form-invalid-border-color); }
.woocommerce-account .woocommerce-MyAccount-content table { width: 100%; border-collapse: collapse; font-family: var(--wp--preset--font-family--body); }
.woocommerce-account .woocommerce-MyAccount-content :is(th, td) { padding: var(--wp--preset--spacing--20) var(--wp--preset--spacing--30); border-color: var(--wp--preset--color--border-color); border-style: var(--wp--custom--border-style); border-width: 0 0 var(--wp--custom--border-width); text-align: start; }
.woocommerce-account .woocommerce-MyAccount-content th { font-weight: var(--wp--custom--font-weight-heading); }
.woocommerce-account :is(.woocommerce-error, .woocommerce-info, .woocommerce-message) { margin: 0 0 var(--wp--preset--spacing--30); font-size: var(--wp--preset--font-size--small); line-height: 1.5; }
		.woocommerce-account :is(a, button, input, select, textarea):focus-visible { outline: 2px solid var(--wp--custom--form-focus-border-color); outline-offset: var(--wp--custom--focus-ring-offset); }
@media (max-width: 600px) {
	.woocommerce-account .woocommerce-MyAccount-content :is(th, td) { padding-inline: var(--wp--preset--spacing--20); }
}
';
}

/**
 * Emit My Account baseline compatibility only while WooCommerce is active.
 */
function strap_enqueue_woocommerce_account_compatibility() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	strap_ensure_global_styles_handle();
	wp_add_inline_style( 'global-styles', strap_get_woocommerce_account_compatibility_css() );
}
add_action( 'wp_enqueue_scripts', 'strap_enqueue_woocommerce_account_compatibility', 9998 );

/**
 * Register Product Categories System UI compatibility.
 */
function strap_register_woocommerce_product_categories_compatibility() {
	if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'register_block_style' ) ) {
		return;
	}

	$styles = array(
		'system-badge'      => array(
			'label' => __( 'System Badge', 'systemstrap' ),
		),
		'system-flat-list'  => array(
			'label' => __( 'System Flat List', 'systemstrap' ),
		),
		'system-list'       => array(
			'label' => __( 'System List', 'systemstrap' ),
		),
		'system-list-flush' => array(
			'label' => __( 'System List Flush', 'systemstrap' ),
		),
	);

	foreach ( $styles as $name => $args ) {
		register_block_style(
			'woocommerce/product-categories',
			array(
				'name'  => $name,
				'label' => $args['label'],
			)
		);
	}
}
add_action( 'init', 'strap_register_woocommerce_product_categories_compatibility', 20 );

add_filter( 'strap_variation_asset_consumers', static function ( $assets ) {
	if ( class_exists( 'WooCommerce' ) && isset( $assets['core/categories'] ) ) {
		$assets['woocommerce/product-categories'] = $assets['core/categories'];
	}
	return $assets;
} );

/**
 * Map Woo Product Categories list roles to the canonical Categories System UI.
 *
 * @param string $block_content Rendered Product Categories markup.
 * @param array  $block         Parsed block data.
 * @return string
 */
function strap_map_woocommerce_product_categories_system_ui( $block_content, $block ) {
	$supported_styles = array(
		'is-style-system-badge',
		'is-style-system-flat-list',
		'is-style-system-list',
		'is-style-system-list-flush',
	);
	$block_classes    = preg_split( '/\s+/', $block['attrs']['className'] ?? '', -1, PREG_SPLIT_NO_EMPTY );
	$selected_styles  = array_values( array_intersect( $supported_styles, $block_classes ) );
	$is_editor_render = is_admin();

	if ( function_exists( 'wp_is_serving_rest_request' ) && wp_is_serving_rest_request() ) {
		$request_context  = isset( $_GET['context'] ) ? sanitize_key( wp_unslash( $_GET['context'] ) ) : '';
		$is_editor_render = 'edit' === $request_context;
	}

	if ( ! $is_editor_render || empty( $selected_styles ) || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $block_content;
	}

	$processor = new WP_HTML_Tag_Processor( $block_content );

	if ( ! $processor->next_tag( array( 'class_name' => 'wp-block-woocommerce-product-categories' ) ) ) {
		return $block_content;
	}

	$processor->add_class( 'wp-block-categories' );
	$processor->add_class( $selected_styles[0] );

	if ( ! $processor->next_tag( array( 'class_name' => 'wc-block-product-categories-list' ) ) ) {
		return $block_content;
	}

	$processor->add_class( 'wp-block-categories-list' );
	$processor->add_class( $selected_styles[0] );

	while ( $processor->next_tag( array( 'class_name' => 'wc-block-product-categories-list-item-count' ) ) ) {
		$processor->add_class( 'wp-block-categories__count' );
	}

	return $processor->get_updated_html();
}
add_filter( 'render_block_woocommerce/product-categories', 'strap_map_woocommerce_product_categories_system_ui', 10, 2 );
