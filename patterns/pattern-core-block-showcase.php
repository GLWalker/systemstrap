<?php

/**
 * Title: Core Block Showcase
 * Slug: systemstrap/core-block-showcase
 * Categories: systemstrap
 * Description: A large WordPress-native showcase of default Core blocks, organized as complete editable units.
 * Keywords: blocks, showcase, typography, media, widgets, query
 */
?>
<!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'Core Block Showcase', 'systemstrap' ) ) ), 1, -1 ); ?>},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--30)">

	<!-- wp:group {"tagName":"header","align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
	<header class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--50)">
		<!-- wp:heading {"level":1,"fontSize":"display-5"} -->
		<h1 class="wp-block-heading has-display-5-font-size"><?php esc_html_e( 'SystemStrap Core Block Showcase', 'systemstrap' ); ?></h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"fontSize":"large"} -->
		<p class="has-large-font-size"><?php esc_html_e( 'A practical tour of default WordPress blocks, arranged as complete editable units rather than a pile of disconnected controls.', 'systemstrap' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Use this pattern to inspect typography, colors, spacing, media, widgets, queries, comments, navigation, and layout behavior across the active SystemStrap style variation.', 'systemstrap' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"left"}} -->
		<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Overview', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#overview","kind":"custom"} /-->
		<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Typography', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#typography","kind":"custom"} /-->
		<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Buttons', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#buttons","kind":"custom"} /-->
		<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Media', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#media","kind":"custom"} /-->
		<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Layout', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#layout","kind":"custom"} /-->
		<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Widgets', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#widgets","kind":"custom"} /-->
		<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Queries', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#queries","kind":"custom"} /-->
		<!-- wp:navigation-submenu {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'More', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#more","kind":"custom"} -->
		<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Tables', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#tables","kind":"custom"} /-->
		<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Details', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#details","kind":"custom"} /-->
		<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Comments', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#comments","kind":"custom"} /-->
		<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Back to top', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#overview","kind":"custom"} /-->
		<!-- /wp:navigation-submenu -->
		<!-- /wp:navigation -->
	</header>
	<!-- /wp:group -->

	<!-- wp:group {"anchor":"overview","align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
	<div id="overview" class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--60)">
		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Overview', 'systemstrap' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:columns {"align":"wide"} -->
		<div class="wp-block-columns alignwide">
			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'WordPress first', 'systemstrap' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'Every section uses Core blocks in combinations that make sense to an editor. Blocks that belong together stay together.', 'systemstrap' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'Variation ready', 'systemstrap' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'Switch Global Styles to test how the same content responds to different palettes, font stacks, borders, shadows, and spacing choices.', 'systemstrap' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'Safe to edit', 'systemstrap' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'Duplicate rows, apply SystemStrap block styles, replace media, or remove sections that are not relevant to a particular demonstration site.', 'systemstrap' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->
	</div>
	<!-- /wp:group -->

	<!-- wp:separator {"align":"wide","className":"is-style-wide"} -->
	<hr class="wp-block-separator alignwide has-alpha-channel-opacity is-style-wide" />
	<!-- /wp:separator -->

	<!-- wp:group {"anchor":"typography","align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
	<div id="typography" class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--60)">
		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Typography and Writing', 'systemstrap' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'This section provides a complete writing sample with headings, paragraphs, inline formatting, lists, quotations, code, verse, and footnotes. It is the quickest place to judge whether a style variation can carry real editorial content.', 'systemstrap' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:columns {"align":"wide"} -->
		<div class="wp-block-columns alignwide">
			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":1} -->
				<h1 class="wp-block-heading"><?php esc_html_e( 'Heading One', 'systemstrap' ); ?></h1>
				<!-- /wp:heading -->
				<!-- wp:heading -->
				<h2 class="wp-block-heading"><?php esc_html_e( 'Heading Two', 'systemstrap' ); ?></h2>
				<!-- /wp:heading -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'Heading Three', 'systemstrap' ); ?></h3>
				<!-- /wp:heading -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":4} -->
				<h4 class="wp-block-heading"><?php esc_html_e( 'Heading Four', 'systemstrap' ); ?></h4>
				<!-- /wp:heading -->
				<!-- wp:heading {"level":5} -->
				<h5 class="wp-block-heading"><?php esc_html_e( 'Heading Five', 'systemstrap' ); ?></h5>
				<!-- /wp:heading -->
				<!-- wp:heading {"level":6} -->
				<h6 class="wp-block-heading"><?php esc_html_e( 'Heading Six', 'systemstrap' ); ?></h6>
				<!-- /wp:heading -->
			</div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->

		<!-- wp:heading {"level":3} -->
		<h3 class="wp-block-heading"><?php esc_html_e( 'A comfortable reading sample', 'systemstrap' ); ?></h3>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"dropCap":true} -->
		<p class="has-drop-cap"><?php esc_html_e( 'Good typography does not announce every decision. It gives the reader a clear entrance, a steady path through the page, and enough variation to understand where one idea ends and the next begins.', 'systemstrap' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'This paragraph contains', 'systemstrap' ); ?> <strong><?php esc_html_e( 'strong text', 'systemstrap' ); ?></strong>, <em><?php esc_html_e( 'emphasized text', 'systemstrap' ); ?></em>, <s><?php esc_html_e( 'deleted text', 'systemstrap' ); ?></s>, <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-warning-color"><?php esc_html_e( 'highlighted text', 'systemstrap' ); ?></mark>, <code>inline_code()</code><?php esc_html_e( ', and a', 'systemstrap' ); ?> <a href="#buttons"><?php esc_html_e( 'working anchor link', 'systemstrap' ); ?></a><?php esc_html_e( '. These details should remain readable without disturbing the paragraph rhythm.', 'systemstrap' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:columns {"align":"wide"} -->
		<div class="wp-block-columns alignwide">
			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":4} -->
				<h4 class="wp-block-heading"><?php esc_html_e( 'Unordered list', 'systemstrap' ); ?></h4>
				<!-- /wp:heading -->
				<!-- wp:list -->
				<ul class="wp-block-list">
					<!-- wp:list-item -->
					<li><?php esc_html_e( 'Clear hierarchy', 'systemstrap' ); ?></li><!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php esc_html_e( 'Comfortable line length', 'systemstrap' ); ?></li><!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php esc_html_e( 'Predictable spacing', 'systemstrap' ); ?>
						<!-- wp:list -->
						<ul class="wp-block-list">
							<!-- wp:list-item -->
							<li><?php esc_html_e( 'Nested items remain distinct', 'systemstrap' ); ?></li><!-- /wp:list-item -->
							<!-- wp:list-item -->
							<li><?php esc_html_e( 'Markers align consistently', 'systemstrap' ); ?></li><!-- /wp:list-item -->
						</ul>
						<!-- /wp:list -->
					</li><!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":4} -->
				<h4 class="wp-block-heading"><?php esc_html_e( 'Ordered list', 'systemstrap' ); ?></h4>
				<!-- /wp:heading -->
				<!-- wp:list {"ordered":true} -->
				<ol class="wp-block-list">
					<!-- wp:list-item -->
					<li><?php esc_html_e( 'Start with semantic content.', 'systemstrap' ); ?></li><!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php esc_html_e( 'Apply the smallest useful style.', 'systemstrap' ); ?></li><!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php esc_html_e( 'Test it at narrow and wide viewports.', 'systemstrap' ); ?></li><!-- /wp:list-item -->
				</ol>
				<!-- /wp:list -->
			</div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->

		<!-- wp:quote -->
		<blockquote class="wp-block-quote"><!-- wp:paragraph -->
			<p><?php esc_html_e( 'A theme should support the story without standing in front of it.', 'systemstrap' ); ?></p>
			<!-- /wp:paragraph --><cite><?php esc_html_e( 'SystemStrap design principle', 'systemstrap' ); ?></cite>
		</blockquote>
		<!-- /wp:quote -->

		<!-- wp:pullquote -->
		<figure class="wp-block-pullquote">
			<blockquote>
				<p><?php esc_html_e( 'Default blocks. Endless possibilities.', 'systemstrap' ); ?></p><cite><?php esc_html_e( 'SystemStrap', 'systemstrap' ); ?></cite>
			</blockquote>
		</figure>
		<!-- /wp:pullquote -->

		<!-- wp:columns {"align":"wide"} -->
		<div class="wp-block-columns alignwide">
			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":4} -->
				<h4 class="wp-block-heading"><?php esc_html_e( 'Preformatted', 'systemstrap' ); ?></h4>
				<!-- /wp:heading -->
				<!-- wp:preformatted -->
				<pre class="wp-block-preformatted">The editor preserves
    spacing and line breaks
        exactly as written.</pre>
				<!-- /wp:preformatted -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":4} -->
				<h4 class="wp-block-heading"><?php esc_html_e( 'Code', 'systemstrap' ); ?></h4>
				<!-- /wp:heading -->
				<!-- wp:code -->
				<pre class="wp-block-code"><code>add_action( 'after_setup_theme', 'systemstrap_setup' );</code></pre>
				<!-- /wp:code -->
			</div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->

		<!-- wp:verse -->
		<pre class="wp-block-verse">Build with the blocks that WordPress provides;
extend only where the project decides.</pre>
		<!-- /wp:verse -->

		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><?php esc_html_e( 'Small text is useful for captions, notes, legal copy, and metadata. It should remain readable and should not become an excuse to hide important information.', 'systemstrap' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:footnotes -->
		<ol class="wp-block-footnotes">
			<li id="footnote-1"><?php esc_html_e( 'Footnotes provide supporting context without interrupting the main reading flow.', 'systemstrap' ); ?> <a href="#overview"><?php esc_html_e( 'Return to overview', 'systemstrap' ); ?></a>.</li>
		</ol>
		<!-- /wp:footnotes -->
	</div>
	<!-- /wp:group -->

	<!-- wp:separator {"align":"wide","className":"is-style-wide"} -->
	<hr class="wp-block-separator alignwide has-alpha-channel-opacity is-style-wide" />
	<!-- /wp:separator -->

	<!-- wp:group {"anchor":"buttons","align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
	<div id="buttons" class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--60)">
		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Buttons and Navigation', 'systemstrap' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'The first row uses the semantic colors supplied by the active style variation. Duplicate the row to test SystemStrap button styles without rebuilding the content.', 'systemstrap' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"}} -->
		<div class="wp-block-buttons">
			<!-- wp:button {"backgroundColor":"primary","style":{"color":{"text":"var(--wp--preset--color--primary-text)"}}} -->
			<div class="wp-block-button"><a class="wp-block-button__link has-primary-background-color has-text-color has-background wp-element-button" href="#buttons" style="color:var(--wp--preset--color--primary-text)"><?php esc_html_e( 'Primary', 'systemstrap' ); ?></a></div>
			<!-- /wp:button -->
			<!-- wp:button {"backgroundColor":"secondary","style":{"color":{"text":"var(--wp--preset--color--secondary-text)"}}} -->
			<div class="wp-block-button"><a class="wp-block-button__link has-secondary-background-color has-text-color has-background wp-element-button" href="#buttons" style="color:var(--wp--preset--color--secondary-text)"><?php esc_html_e( 'Secondary', 'systemstrap' ); ?></a></div>
			<!-- /wp:button -->
			<!-- wp:button {"backgroundColor":"success","style":{"color":{"text":"var(--wp--preset--color--success-text)"}}} -->
			<div class="wp-block-button"><a class="wp-block-button__link has-success-background-color has-text-color has-background wp-element-button" href="#buttons" style="color:var(--wp--preset--color--success-text)"><?php esc_html_e( 'Success', 'systemstrap' ); ?></a></div>
			<!-- /wp:button -->
			<!-- wp:button {"backgroundColor":"info","style":{"color":{"text":"var(--wp--preset--color--info-text)"}}} -->
			<div class="wp-block-button"><a class="wp-block-button__link has-info-background-color has-text-color has-background wp-element-button" href="#buttons" style="color:var(--wp--preset--color--info-text)"><?php esc_html_e( 'Info', 'systemstrap' ); ?></a></div>
			<!-- /wp:button -->
			<!-- wp:button {"backgroundColor":"warning","style":{"color":{"text":"var(--wp--preset--color--warning-text)"}}} -->
			<div class="wp-block-button"><a class="wp-block-button__link has-warning-background-color has-text-color has-background wp-element-button" href="#buttons" style="color:var(--wp--preset--color--warning-text)"><?php esc_html_e( 'Warning', 'systemstrap' ); ?></a></div>
			<!-- /wp:button -->
			<!-- wp:button {"backgroundColor":"danger","style":{"color":{"text":"var(--wp--preset--color--danger-text)"}}} -->
			<div class="wp-block-button"><a class="wp-block-button__link has-danger-background-color has-text-color has-background wp-element-button" href="#buttons" style="color:var(--wp--preset--color--danger-text)"><?php esc_html_e( 'Danger', 'systemstrap' ); ?></a></div>
			<!-- /wp:button -->
			<!-- wp:button {"backgroundColor":"light","style":{"color":{"text":"var(--wp--preset--color--light-text)"}}} -->
			<div class="wp-block-button"><a class="wp-block-button__link has-light-background-color has-text-color has-background wp-element-button" href="#buttons" style="color:var(--wp--preset--color--light-text)"><?php esc_html_e( 'Light', 'systemstrap' ); ?></a></div>
			<!-- /wp:button -->
			<!-- wp:button {"backgroundColor":"dark","style":{"color":{"text":"var(--wp--preset--color--dark-text)"}}} -->
			<div class="wp-block-button"><a class="wp-block-button__link has-dark-background-color has-text-color has-background wp-element-button" href="#buttons" style="color:var(--wp--preset--color--dark-text)"><?php esc_html_e( 'Dark', 'systemstrap' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->

		<!-- wp:heading {"level":3} -->
		<h3 class="wp-block-heading"><?php esc_html_e( 'Navigation dropdown', 'systemstrap' ); ?></h3>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'This separate Navigation block contains one submenu so it can receive a button-style variation without changing the primary showcase navigation.', 'systemstrap' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","justifyContent":"left"}} -->
		<!-- wp:navigation-submenu {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Button Dropdown', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#buttons","kind":"custom"} -->
		<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Primary action', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#buttons","kind":"custom"} /-->
		<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Media examples', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#media","kind":"custom"} /-->
		<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Widget examples', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#widgets","kind":"custom"} /-->
		<!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Back to top', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#overview","kind":"custom"} /-->
		<!-- /wp:navigation-submenu -->
		<!-- /wp:navigation -->
	</div>
	<!-- /wp:group -->

	<!-- wp:separator {"align":"wide","className":"is-style-wide"} -->
	<hr class="wp-block-separator alignwide has-alpha-channel-opacity is-style-wide" />
	<!-- /wp:separator -->

	<!-- wp:group {"anchor":"media","align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
	<div id="media" class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--60)">
		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Media', 'systemstrap' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:image {"align":"wide","sizeSlug":"full","linkDestination":"none"} -->
		<figure class="wp-block-image alignwide size-full"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/media/hero-1280x720.webp" alt="<?php esc_attr_e( 'A wide demonstration image', 'systemstrap' ); ?>" />
			<figcaption class="wp-element-caption"><?php esc_html_e( 'Image block with a caption and no link.', 'systemstrap' ); ?></figcaption>
		</figure>
		<!-- /wp:image -->

		<!-- wp:gallery {"columns":3,"linkTo":"none","sizeSlug":"large"} -->
		<figure class="wp-block-gallery has-nested-images columns-3 is-cropped">
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
			<figure class="wp-block-image size-large"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/media/blog-1200x800.webp" alt="<?php esc_attr_e( 'Editorial demonstration image', 'systemstrap' ); ?>" /></figure>
			<!-- /wp:image -->
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
			<figure class="wp-block-image size-large"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/media/banner-1200x400.webp" alt="<?php esc_attr_e( 'Banner demonstration image', 'systemstrap' ); ?>" /></figure>
			<!-- /wp:image -->
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
			<figure class="wp-block-image size-large"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/media/thumbnail-300x300.webp" alt="<?php esc_attr_e( 'Square demonstration image', 'systemstrap' ); ?>" /></figure>
			<!-- /wp:image -->
		</figure>
		<!-- /wp:gallery -->

		<!-- wp:cover {"url":"<?php echo esc_url(get_template_directory_uri()); ?>/assets/media/background-2560x1400.webp","dimRatio":60,"overlayColor":"primary","minHeight":420,"align":"wide","layout":{"type":"constrained"}} -->
		<div class="wp-block-cover alignwide" style="min-height:420px"><span aria-hidden="true" class="wp-block-cover__background has-primary-background-color has-background-dim-60 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/media/background-2560x1400.webp" data-object-fit="cover" />
			<div class="wp-block-cover__inner-container">
				<!-- wp:heading {"textAlign":"center","level":3,"textColor":"base"} -->
				<h3 class="wp-block-heading has-text-align-center has-base-color has-text-color"><?php esc_html_e( 'Cover blocks combine media and content', 'systemstrap' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"align":"center","textColor":"base"} -->
				<p class="has-text-align-center has-base-color has-text-color"><?php esc_html_e( 'Use a complete message with a heading, supporting copy, and a clear action.', 'systemstrap' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
				<div class="wp-block-buttons">
					<!-- wp:button {"backgroundColor":"base","textColor":"contrast"} -->
					<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-base-background-color has-text-color has-background wp-element-button" href="#layout"><?php esc_html_e( 'Explore layout blocks', 'systemstrap' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
		</div>
		<!-- /wp:cover -->

		<!-- wp:media-text {"mediaPosition":"left","mediaType":"image","mediaUrl":"<?php echo esc_url(get_template_directory_uri()); ?>/assets/media/female-360x480.webp","mediaWidth":35,"verticalAlignment":"center"} -->
		<div class="wp-block-media-text is-stacked-on-mobile is-vertically-aligned-center" style="grid-template-columns:35% auto">
			<figure class="wp-block-media-text__media"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/media/female-360x480.webp" alt="<?php esc_attr_e( 'Portrait demonstration image', 'systemstrap' ); ?>" /></figure>
			<div class="wp-block-media-text__content">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'Media and text belong together', 'systemstrap' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'This block is useful for profiles, services, case studies, product introductions, and any story where an image needs a clear relationship to supporting content.', 'systemstrap' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:buttons -->
				<div class="wp-block-buttons"><!-- wp:button -->
					<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#widgets"><?php esc_html_e( 'Continue to widgets', 'systemstrap' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
		</div>
		<!-- /wp:media-text -->

		<!-- wp:columns {"align":"wide"} -->
		<div class="wp-block-columns alignwide">
			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'Audio', 'systemstrap' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:audio -->
				<figure class="wp-block-audio"><audio controls src=""></audio>
					<figcaption class="wp-element-caption"><?php esc_html_e( 'Select an audio file to test the player.', 'systemstrap' ); ?></figcaption>
				</figure>
				<!-- /wp:audio -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'Video', 'systemstrap' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:video -->
				<figure class="wp-block-video"><video controls poster="<?php echo esc_url(get_template_directory_uri()); ?>/assets/media/hero-1280x720.webp" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/media/pexels-digital-projection-of-abstract-geometrical-lines-3129671.mp4"></video>
					<figcaption class="wp-element-caption"><?php esc_html_e( 'Video block with a local theme asset.', 'systemstrap' ); ?></figcaption>
				</figure>
				<!-- /wp:video -->
			</div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->

		<!-- wp:file {"href":"<?php echo esc_url(get_template_directory_uri()); ?>/readme.txt","displayPreview":false} -->
		<div class="wp-block-file"><a id="wp-block-file--media-showcase" href="<?php echo esc_url(get_template_directory_uri()); ?>/readme.txt"><?php esc_html_e( 'SystemStrap readme.txt', 'systemstrap' ); ?></a><a href="<?php echo esc_url(get_template_directory_uri()); ?>/readme.txt" class="wp-block-file__button wp-element-button" download><?php esc_html_e( 'Download', 'systemstrap' ); ?></a></div>
		<!-- /wp:file -->

		<!-- wp:embed {"url":"https://www.youtube.com/watch?v=JHHEVn4tQbI","type":"video","providerNameSlug":"youtube","responsive":true} -->
		<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube">
			<div class="wp-block-embed__wrapper">
				<?php esc_html_e( 'https://www.youtube.com/watch?v=JHHEVn4tQbI', 'systemstrap' ); ?>
			</div>
		</figure>
		<!-- /wp:embed -->
	</div>
	<!-- /wp:group -->

	<!-- wp:separator {"align":"wide","className":"is-style-wide"} -->
	<hr class="wp-block-separator alignwide has-alpha-channel-opacity is-style-wide" />
	<!-- /wp:separator -->

	<!-- wp:group {"anchor":"layout","align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
	<div id="layout" class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--60)">
		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Layout and Design', 'systemstrap' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:group {"backgroundColor":"secondary-bg","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group has-secondary-bg-background-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php esc_html_e( 'A complete Group section', 'systemstrap' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Groups provide a dependable surface for related content. This one includes padding, a background, constrained inner content, and a button row.', 'systemstrap' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons"><!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#tables"><?php esc_html_e( 'View the table', 'systemstrap' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->

		<!-- wp:columns {"align":"wide"} -->
		<div class="wp-block-columns alignwide">
			<!-- wp:column {"width":"33.33%"} -->
			<div class="wp-block-column" style="flex-basis:33.33%">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'Column one', 'systemstrap' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'A balanced column for supporting information, features, services, or compact editorial content.', 'systemstrap' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:column -->
			<!-- wp:column {"width":"33.33%"} -->
			<div class="wp-block-column" style="flex-basis:33.33%">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'Column two', 'systemstrap' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'Columns should collapse predictably and preserve readable spacing at narrow viewports.', 'systemstrap' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:column -->
			<!-- wp:column {"width":"33.33%"} -->
			<div class="wp-block-column" style="flex-basis:33.33%">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'Column three', 'systemstrap' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'The content remains ordinary WordPress blocks, so editors can rearrange or replace each part.', 'systemstrap' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->

		<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph -->
			<p><?php echo wp_kses_post( __( '<strong>Row layout:</strong> items share one horizontal lane.', 'systemstrap' ) ); ?></p><!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p><a href="#overview"><?php esc_html_e( 'Back to overview', 'systemstrap' ); ?></a></p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:spacer {"height":"32px"} -->
		<div style="height:32px" aria-hidden="true" class="wp-block-spacer"></div>
		<!-- /wp:spacer -->

		<!-- wp:separator {"className":"is-style-dots"} -->
		<hr class="wp-block-separator has-alpha-channel-opacity is-style-dots" />
		<!-- /wp:separator -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"anchor":"tables","align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
	<div id="tables" class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--60)">
		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Tables', 'systemstrap' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:table {"hasFixedLayout":true} -->
		<figure class="wp-block-table">
			<table class="has-fixed-layout">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Block family', 'systemstrap' ); ?></th>
						<th><?php esc_html_e( 'Primary use', 'systemstrap' ); ?></th>
						<th><?php esc_html_e( 'Editor context', 'systemstrap' ); ?></th>
						<th><?php esc_html_e( 'Status', 'systemstrap' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td><?php esc_html_e( 'Text', 'systemstrap' ); ?></td>
						<td><?php esc_html_e( 'Writing and hierarchy', 'systemstrap' ); ?></td>
						<td><?php esc_html_e( 'Posts and pages', 'systemstrap' ); ?></td>
						<td><?php esc_html_e( 'Ready', 'systemstrap' ); ?></td>
					</tr>
					<tr>
						<td><?php esc_html_e( 'Media', 'systemstrap' ); ?></td>
						<td><?php esc_html_e( 'Images, audio, and video', 'systemstrap' ); ?></td>
						<td><?php esc_html_e( 'Posts, pages, templates', 'systemstrap' ); ?></td>
						<td><?php esc_html_e( 'Ready', 'systemstrap' ); ?></td>
					</tr>
					<tr>
						<td><?php esc_html_e( 'Design', 'systemstrap' ); ?></td>
						<td><?php esc_html_e( 'Layout and visual structure', 'systemstrap' ); ?></td>
						<td><?php esc_html_e( 'All editors', 'systemstrap' ); ?></td>
						<td><?php esc_html_e( 'Ready', 'systemstrap' ); ?></td>
					</tr>
					<tr>
						<td><?php esc_html_e( 'Theme', 'systemstrap' ); ?></td>
						<td><?php esc_html_e( 'Dynamic site content', 'systemstrap' ); ?></td>
						<td><?php esc_html_e( 'Site Editor and queries', 'systemstrap' ); ?></td>
						<td><?php esc_html_e( 'Contextual', 'systemstrap' ); ?></td>
					</tr>
				</tbody>
				<tfoot>
					<tr>
						<td colspan="4"><?php esc_html_e( 'Core blocks remain editable and portable across style variations.', 'systemstrap' ); ?></td>
					</tr>
				</tfoot>
			</table>
			<figcaption class="wp-element-caption"><?php esc_html_e( 'A complete table with header, body, footer, and caption.', 'systemstrap' ); ?></figcaption>
		</figure>
		<!-- /wp:table -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"anchor":"details","align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
	<div id="details" class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--60)">
		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Details and Accordion', 'systemstrap' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:details -->
		<details class="wp-block-details">
			<summary><?php esc_html_e( 'What makes a useful block showcase?', 'systemstrap' ); ?></summary><!-- wp:paragraph {<?php echo substr( serialize_block_attributes( array( 'placeholder' => __( 'Type / to add a hidden block', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
			<p><?php esc_html_e( 'A useful showcase uses realistic content, preserves complete component relationships, and gives editors enough material to judge typography, spacing, interaction, and responsive behavior.', 'systemstrap' ); ?></p>
			<!-- /wp:paragraph -->
		</details>
		<!-- /wp:details -->

		<!-- wp:accordion -->
		<div class="wp-block-accordion">
			<!-- wp:accordion-item -->
			<div class="wp-block-accordion-item">
				<!-- wp:accordion-heading -->
				<h3 class="wp-block-accordion-heading"><button class="wp-block-accordion-heading__toggle" aria-expanded="false"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'How should style variations be tested?', 'systemstrap' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
				<!-- /wp:accordion-heading -->
				<!-- wp:accordion-panel -->
				<div class="wp-block-accordion-panel"><!-- wp:paragraph -->
					<p><?php esc_html_e( 'Test the same content under every variation so color, type, border, and spacing differences can be compared without changing the underlying page.', 'systemstrap' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:accordion-panel -->
			</div>
			<!-- /wp:accordion-item -->
			<!-- wp:accordion-item -->
			<div class="wp-block-accordion-item">
				<!-- wp:accordion-heading -->
				<h3 class="wp-block-accordion-heading"><button class="wp-block-accordion-heading__toggle" aria-expanded="false"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'Why keep each unit complete?', 'systemstrap' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
				<!-- /wp:accordion-heading -->
				<!-- wp:accordion-panel -->
				<div class="wp-block-accordion-panel"><!-- wp:paragraph -->
					<p><?php esc_html_e( 'Parent and child blocks often share layout, context, and interaction behavior. Testing them together reveals problems that isolated child blocks cannot show.', 'systemstrap' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:accordion-panel -->
			</div>
			<!-- /wp:accordion-item -->
		</div>
		<!-- /wp:accordion -->
	</div>
	<!-- /wp:group -->

	<!-- wp:separator {"align":"wide","className":"is-style-wide"} -->
	<hr class="wp-block-separator alignwide has-alpha-channel-opacity is-style-wide" />
	<!-- /wp:separator -->

	<!-- wp:group {"anchor":"widgets","align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
	<div id="widgets" class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--60)">
		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Widgets', 'systemstrap' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:search {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Search this site', 'systemstrap' ) ) ), 1, -1 ); ?>,"showLabel":true,<?php echo substr( serialize_block_attributes( array( 'placeholder' => __( 'Search posts and pages…', 'systemstrap' ) ) ), 1, -1 ); ?>,<?php echo substr( serialize_block_attributes( array( 'buttonText' => __( 'Search', 'systemstrap' ) ) ), 1, -1 ); ?>,"buttonUseIcon":false} /-->

		<!-- wp:columns {"align":"wide"} -->
		<div class="wp-block-columns alignwide">
			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'Archives', 'systemstrap' ); ?></h3><!-- /wp:heading -->
				<!-- wp:archives {"showPostCounts":true} /-->
			</div>
			<!-- /wp:column -->
			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'Terms', 'systemstrap' ); ?></h3><!-- /wp:heading -->
				<!-- wp:categories {"showPostCounts":true,"showHierarchy":true} /-->
			</div>
			<!-- /wp:column -->
			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'Tag cloud', 'systemstrap' ); ?></h3><!-- /wp:heading -->
				<!-- wp:tag-cloud {"numberOfTags":15,"showTagCounts":true} /-->
			</div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->

		<!-- wp:columns {"align":"wide"} -->
		<div class="wp-block-columns alignwide">
			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'Latest posts', 'systemstrap' ); ?></h3><!-- /wp:heading -->
				<!-- wp:latest-posts {"postsToShow":5,"displayPostDate":true,"displayAuthor":true,"displayPostContent":true,"excerptLength":18} /-->
			</div>
			<!-- /wp:column -->
			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'Latest comments', 'systemstrap' ); ?></h3><!-- /wp:heading -->
				<!-- wp:latest-comments {"commentsToShow":5,"displayAvatar":true,"displayDate":true,"displayExcerpt":true} /-->
			</div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->

		<!-- wp:columns {"align":"wide"} -->
		<div class="wp-block-columns alignwide">
			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'Calendar', 'systemstrap' ); ?></h3><!-- /wp:heading -->
				<!-- wp:calendar /-->
			</div>
			<!-- /wp:column -->
			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'RSS feed', 'systemstrap' ); ?></h3><!-- /wp:heading -->
				<!-- wp:rss {"feedURL":"https://wordpress.org/news/feed/","itemsToShow":4,"displayExcerpt":true,"displayDate":true,"displayAuthor":false} /-->
			</div>
			<!-- /wp:column -->
			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'Account and social', 'systemstrap' ); ?></h3><!-- /wp:heading -->
				<!-- wp:loginout {"displayLoginAsForm":false} /-->
				<!-- wp:social-links {"showLabels":true,"className":"is-style-logos-only"} -->
				<ul class="wp-block-social-links has-visible-labels is-style-logos-only">
					<!-- wp:social-link {"url":"https://wordpress.org/","service":"wordpress"} /-->
					<!-- wp:social-link {"url":"https://github.com/","service":"github"} /-->
					<!-- wp:social-link {"url":"mailto:hello@example.com","service":"mail"} /-->
				</ul>
				<!-- /wp:social-links -->
			</div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->

		<!-- wp:shortcode -->
		<?php esc_html_e( '[example_shortcode]', 'systemstrap' ); ?>
		<!-- /wp:shortcode -->
	</div>
	<!-- /wp:group -->

	<!-- wp:separator {"align":"wide","className":"is-style-wide"} -->
	<hr class="wp-block-separator alignwide has-alpha-channel-opacity is-style-wide" />
	<!-- /wp:separator -->

	<!-- wp:group {"anchor":"queries","align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
	<div id="queries" class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--60)">
		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Query Loop', 'systemstrap' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'This unit renders live post data from the current site. Featured images, titles, dates, terms, excerpts, read-more links, empty results, and pagination remain in their proper Query Loop context.', 'systemstrap' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:query {"queryId":71,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide"} -->
		<div class="wp-block-query alignwide">
			<!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group">
				<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /-->
				<!-- wp:post-title {"isLink":true,"level":3} /-->
				<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"}} -->
				<div class="wp-block-group">
					<!-- wp:post-date /-->
					<!-- wp:post-terms {"term":"category"} /-->
				</div>
				<!-- /wp:group -->
				<!-- wp:post-excerpt {<?php echo substr( serialize_block_attributes( array( 'moreText' => __( 'Continue reading', 'systemstrap' ) ) ), 1, -1 ); ?>} /-->
				<!-- wp:read-more {<?php echo substr( serialize_block_attributes( array( 'content' => __( 'Read the full post', 'systemstrap' ) ) ), 1, -1 ); ?>} /-->
			</div>
			<!-- /wp:group -->
			<!-- /wp:post-template -->

			<!-- wp:query-no-results -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'No posts matched this query. Publish a post or adjust the Query Loop settings.', 'systemstrap' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- /wp:query-no-results -->

			<!-- wp:query-pagination {"className":"is-style-system-ui-pagination","layout":{"type":"flex","justifyContent":"space-between"}} -->
			<!-- wp:query-pagination-previous {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Previous', 'systemstrap' ) ) ), 1, -1 ); ?>} /-->
			<!-- wp:query-pagination-numbers /-->
			<!-- wp:query-pagination-next {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Next', 'systemstrap' ) ) ), 1, -1 ); ?>} /-->
			<!-- /wp:query-pagination -->
		</div>
		<!-- /wp:query -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"anchor":"comments","align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
	<div id="comments" class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--60)">
		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Comments', 'systemstrap' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'The Comments block is context-sensitive. On a post with comments enabled, this complete unit displays its title, comment template, pagination, and reply form together.', 'systemstrap' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:comments {"className":"comments use-form-control use-validation use-form-check use-form-label"} -->
		<div class="wp-block-comments comments use-form-control use-validation use-form-check use-form-label">
			<!-- wp:comments-title {"level":3} /-->
			<!-- wp:comment-template -->
			<!-- wp:group {"tagName":"article","metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'Comment Body', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"comment-body","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
			<article class="wp-block-group comment-body">
				<!-- wp:group {"className":"comment-stack","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical"}} -->
				<div class="wp-block-group comment-stack">
					<!-- wp:group {"tagName":"footer","className":"comment-meta","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
					<footer class="wp-block-group comment-meta">
						<!-- wp:avatar {"size":60} /-->
						<!-- wp:group {"className":"comment-author-info","style":{"spacing":{"blockGap":"var:preset|spacing|10"},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","orientation":"vertical"}} -->
						<div class="wp-block-group comment-author-info">
							<!-- wp:comment-author-name {"style":{"elements":{"link":{"color":{"text":"var:preset|color|current"}}}},"backgroundColor":"base"} /-->
							<!-- wp:comment-date {"style":{"elements":{"link":{"color":{"text":"var:preset|color|current"}}}}} /-->
						</div>
						<!-- /wp:group -->
					</footer>
					<!-- /wp:group -->
					<!-- wp:comment-content /-->
					<!-- wp:group {"className":"comment-actions","style":{"spacing":{"blockGap":"var:preset|spacing|20"},"margin":{"bottom":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center","justifyContent":"left"}} -->
					<div class="wp-block-group comment-actions" style="margin-bottom:var(--wp--preset--spacing--20)">
						<!-- wp:comment-edit-link /-->
						<!-- wp:comment-reply-link /-->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:group -->
			</article>
			<!-- /wp:group -->
			<!-- /wp:comment-template -->
			<!-- wp:comments-pagination {"paginationArrow":"chevron","layout":{"type":"flex","justifyContent":"space-between"}} -->
			<!-- wp:comments-pagination-previous /-->
			<!-- wp:comments-pagination-numbers /-->
			<!-- wp:comments-pagination-next /-->
			<!-- /wp:comments-pagination -->
			<!-- wp:post-comments-form /-->
		</div>
		<!-- /wp:comments -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"anchor":"more","align":"wide","backgroundColor":"tertiary-bg","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
	<div id="more" class="wp-block-group alignwide has-tertiary-bg-background-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
		<!-- wp:heading {"level":2} -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Continue building', 'systemstrap' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'This pattern intentionally stops at Core behavior. Duplicate any complete unit, apply SystemStrap styles, and use the result as a variation test bed or documentation page.', 'systemstrap' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#overview"><?php esc_html_e( 'Back to top', 'systemstrap' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->