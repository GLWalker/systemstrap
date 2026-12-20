<?php

/**
 * Title: Header
 * Slug: systemstrap/header
 * Categories: header, systemstrap
 * Keywords: header, masthead, navigation, brand, utilities, systemstrap
 * Description: A responsive site header with branding, primary navigation, search, offcanvas utilities, and WooCommerce controls.
 * Block Types: core/template-part/header
 * Viewport Width: 1440
 */

?>

<!-- wp:group {"metadata":{"patternName":"systemstrap/header"},"align":"full","style":{"border":{"top":{"width":"0"},"right":{"width":"0"},"bottom":{"color":"var:preset|color|border-color","style":"solid","width":"1px"},"left":{"width":"0"}},"spacing":{"padding":{"top":"var:preset|spacing|10","right":"var:preset|spacing|20","bottom":"var:preset|spacing|10","left":"var:preset|spacing|20"}}},"backgroundColor":"base","layout":{"type":"constrained"},"gradient":"absolute-03"} -->
<div class="wp-block-group alignfull has-base-background-color has-background has-absolute-03-gradient-background" style="border-top-width:0;border-right-width:0;border-bottom-color:var(--wp--preset--color--border-color);border-bottom-style:solid;border-bottom-width:1px;border-left-width:0;padding-top:var(--wp--preset--spacing--10);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--10);padding-left:var(--wp--preset--spacing--20)">

	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
	<div class="wp-block-group alignwide">

		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
		<div class="wp-block-group">

			<!-- wp:image {"width":"42px","sizeSlug":"full","linkDestination":"custom","style":{"color":{"duotone":"var:preset|duotone|duotone-11"}}} -->
			<figure class="wp-block-image size-full is-resized">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<img
						src="<?php echo esc_url( get_theme_file_uri( '/assets/media/SystemStrap-Logo.png' ) ); ?>"
						alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
						style="width:42px;height:auto"
					/>
				</a>
			</figure>
			<!-- /wp:image -->

			<!-- wp:site-title {"level":0,"style":{"layout":{"selfStretch":"fit","flexSize":null},"typography":{"textAlign":"left"}}} /-->

		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right","verticalAlignment":"center"}} -->
		<div class="wp-block-group">

			<!-- wp:navigation {"metadata":{"ignoredHookedBlocks":["woocommerce/customer-account","woocommerce/mini-cart"]},"style":{"spacing":{"blockGap":"var(--wp--custom--navigation-gap)"}},"layout":{"type":"flex","justifyContent":"right","flexWrap":"nowrap"}} -->

				<!-- wp:home-link {<?php echo substr( serialize_block_attributes( array( 'label' => _x( 'Home', 'header navigation label', 'systemstrap' ) ) ), 1, -1 ); ?>} /-->

				<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => _x( 'Colors', 'header navigation label', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"<?php echo esc_url( home_url( '/#colors' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->

				<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => _x( 'Styles', 'header navigation label', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"<?php echo esc_url( home_url( '/#theme-styles' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->

				<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => _x( 'Type', 'header navigation label', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"<?php echo esc_url( home_url( '/#typography' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->

				<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => _x( 'Publish', 'header navigation label', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"<?php echo esc_url( home_url( '/#publishing' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->

			<!-- /wp:navigation -->

			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right","verticalAlignment":"center"}} -->
			<div class="wp-block-group">

				<!-- wp:icon {"icon":"core/search","style":{"dimensions":{"width":"32px"}},"systemDialogAction":true,"systemDialogTemplatePart":"modal-search","systemDialogPosition":"center"} /-->

				<!-- wp:icon {"icon":"core/drawer-left","style":{"dimensions":{"width":"32px"}},"systemDialogAction":true,"systemDialogTemplatePart":"offcanvas-part"} /-->

				<?php if ( class_exists( 'WooCommerce' ) ) : ?>
					<!-- wp:woocommerce/customer-account {"displayStyle":"icon_only","hasDropdownNavigation":true} /-->

					<!-- wp:woocommerce/mini-cart /-->
				<?php endif; ?>

			</div>
			<!-- /wp:group -->

		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
