<?php

/**
 * Title: Footer
 * Slug: systemstrap/footer
 * Categories: footer, systemstrap
 * Keywords: footer, colophon, navigation, social links, brand, systemstrap
 * Description: A responsive site footer with branding, navigation, social links, and a compact colophon.
 * Block Types: core/template-part/footer
 * Viewport Width: 1440
 */

?>

<!-- wp:group {"metadata":{"patternName":"systemstrap/footer"},"align":"full","backgroundColor":"base","layout":{"type":"default"},"gradient":"absolute-03"} -->
<div class="wp-block-group alignfull has-base-background-color has-background has-absolute-03-gradient-background">

	<!-- wp:group {"align":"full","style":{"border":{"top":{"color":"var:preset|color|border-color","style":"solid","width":"1px"},"right":{"width":"0"},"bottom":{"width":"0"},"left":{"width":"0"}},"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|20","bottom":"0","left":"var:preset|spacing|20"}}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignfull" style="border-top-color:var(--wp--preset--color--border-color);border-top-style:solid;border-top-width:1px;border-right-width:0;border-bottom-width:0;border-left-width:0;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--20);padding-bottom:0;padding-left:var(--wp--preset--spacing--20)">

		<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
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

			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"right","verticalAlignment":"center"}} -->
			<div class="wp-block-group">

				<!-- wp:navigation {"metadata":{"ignoredHookedBlocks":["woocommerce/customer-account","woocommerce/mini-cart"]},"overlayMenu":"never","style":{"spacing":{"blockGap":"var(--wp--custom--navigation-gap)"}},"layout":{"type":"flex","justifyContent":"right","flexWrap":"wrap"}} -->

					<!-- wp:home-link {<?php echo substr( serialize_block_attributes( array( 'label' => _x( 'Home', 'footer navigation label', 'systemstrap' ) ) ), 1, -1 ); ?>} /-->

					<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => _x( 'Colors', 'footer navigation label', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"<?php echo esc_url( home_url( '/#colors' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->

					<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => _x( 'Styles', 'footer navigation label', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"<?php echo esc_url( home_url( '/#theme-styles' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->

					<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => _x( 'Type', 'footer navigation label', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"<?php echo esc_url( home_url( '/#typography' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->

					<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => _x( 'Publish', 'footer navigation label', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"<?php echo esc_url( home_url( '/#publishing' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->

				<!-- /wp:navigation -->

				<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
				<div class="wp-block-group">

					<!-- wp:social-links {"size":"has-small-icon-size","className":"is-style-logos-only","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|10"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
					<ul class="wp-block-social-links has-small-icon-size is-style-logos-only">

						<!-- wp:social-link {"url":"#","service":"facebook"} /-->

						<!-- wp:social-link {"url":"#","service":"instagram"} /-->

						<!-- wp:social-link {"url":"#","service":"youtube"} /-->

						<!-- wp:social-link {"url":"#","service":"github"} /-->

					</ul>
					<!-- /wp:social-links -->

				</div>
				<!-- /wp:group -->

			</div>
			<!-- /wp:group -->

		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

	<!-- wp:group {"align":"full","style":{"border":{"top":{"color":"var:preset|color|border-color","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|10","right":"var:preset|spacing|20","bottom":"var:preset|spacing|10","left":"var:preset|spacing|20"}}},"backgroundColor":"secondary-bg","layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignfull has-secondary-bg-background-color has-background" style="border-top-color:var(--wp--preset--color--border-color);border-top-style:solid;border-top-width:1px;padding-top:var(--wp--preset--spacing--10);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--10);padding-left:var(--wp--preset--spacing--20)">

		<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
		<div class="wp-block-group alignwide">

			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size">
	<?php esc_html_e( 'Designed with', 'systemstrap' ); ?>
	<a href="<?php echo esc_url( 'https://wordpress.org/' ); ?>"><?php esc_html_e( 'WordPress', 'systemstrap' ); ?></a>
</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><?php esc_html_e( 'Theme by SystemStrap', 'systemstrap' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><?php esc_html_e( 'Built for what’s next.', 'systemstrap' ); ?></p>
			<!-- /wp:paragraph -->

		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
