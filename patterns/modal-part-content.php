<?php
/**
 * Title: Modal Part Content
 * Slug: systemstrap/modal-part-content
 * Categories: systemstrap
 */
?>
<!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Modal', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-panel is-style-system-modal","backgroundColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-system-panel is-style-system-modal has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-system-panel-header"><!-- wp:heading {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'Modal Heading', 'systemstrap' ) ) ), 1, -1 ); ?>},"style":{"typography":{"textAlign":"left"}}} -->
<h2 class="wp-block-heading has-text-align-left"><?php esc_html_e( 'Build Your Modal', 'systemstrap' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( 'Create or duplicate a template part in the Site Editor. Start its slug with <code>modal-</code> for a centered dialog or <code>offcanvas-</code> for a sliding panel. Add any blocks or insert a pattern, then select the part from Dialog Action on a Button or Icon block.', 'systemstrap' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-system-panel-footer"><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right"}} -->
<div class="wp-block-buttons"><!-- wp:button {"tagName":"button","className":"-close"} -->
<div class="wp-block-button -close"><button type="button" class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Got it', 'systemstrap' ); ?></button></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
