<?php

/**
 * Title: Offcanvas Part Content
 * Slug: systemstrap/offcanvas-part-content
 * Categories: systemstrap
 */
?>
<!-- wp:site-title {"level":0,"isLink":false,"style":{"spacing":{"margin":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0"}}}} /-->
<!-- wp:search {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Search', 'systemstrap' ) ) ), 1, -1 ); ?>,"showLabel":false,"width":100,"widthUnit":"%",<?php echo substr( serialize_block_attributes( array( 'buttonText' => __( 'Search', 'systemstrap' ) ) ), 1, -1 ); ?>,"buttonPosition":"button-inside","buttonUseIcon":true,"align":"center","className":"is-style-system-search-minimal"} /-->

<!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-panel","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-system-panel">

    <!-- wp:group {"className":"is-style-system-panel-header","gradient":"absolute-04","layout":{"type":"constrained","justifyContent":"center"}} -->
    <div class="wp-block-group is-style-system-panel-header has-absolute-04-gradient-background has-background">
        <!-- wp:heading {"level":5,"style":{"typography":{"textAlign":"left"}}} -->
        <h5 class="wp-block-heading has-text-align-left"><?php esc_html_e( 'Categories', 'systemstrap' ); ?></h5>
        <!-- /wp:heading -->
    </div>
    <!-- /wp:group -->

    <!-- wp:categories {"showPostCounts":true,"showOnlyTopLevel":true,"showEmpty":true,"className":"is-style-system-list"} /-->
</div>
<!-- /wp:group -->

<!-- wp:tag-cloud {"className":"is-style-system-tags"} /-->