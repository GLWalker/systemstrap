<?php

/**
 * Title: Widget Lab
 * Slug: systemstrap/lab-widgets
 * Categories: systemstrap, systemstrap-labs
 * Description: SystemStrap widget laboratory covering native utility blocks, list and Panel treatments, badges and tags, taxonomy discovery, calendar, search, social links, composed sidebars, plugin extension boundaries, selective Equal Heights, and dashboard-style widget surfaces.
 * Keywords: widgets, sidebar, archives, categories, latest posts, latest comments, calendar, tag cloud, rss, search, social links, systemstrap, pattern lab
 * Viewport Width: 1440
 * Inserter: yes
 */
?>

<!-- wp:group {"metadata":{"categories":["systemstrap-labs"],"patternName":"systemstrap/lab-widgets","name":"Widget Lab"},"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull">

    <!-- wp:heading {"level":1} -->
    <h1 class="wp-block-heading"><?php esc_html_e( 'Widget Lab', 'systemstrap' ); ?></h1><!-- /wp:heading -->
    <!-- wp:paragraph -->
    <p><?php esc_html_e( 'Native WordPress utility blocks exercised as real theme widgets: lists, Panels, badges, tags, taxonomy discovery, recent content, calendar, search, social links, plugin extensions, sidebars, dashboards, and dense application surfaces.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->

    <!-- wp:tabs {"className":"is-style-system-vertical"} -->
    <div class="wp-block-tabs is-style-system-vertical">
        <!-- wp:tab-list {"className":"is-style-default"} -->
        <div role="tablist" class="wp-block-tab-list is-style-default"><button type="button" role="tab"><?php esc_html_e( 'Widgets', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Lists', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Panels', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Discovery', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Utility', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Extensions', 'systemstrap' ); ?></button></div>
        <!-- /wp:tab-list -->
        <!-- wp:tab-panels {"className":"is-style-system-panel"} -->
        <div class="wp-block-tab-panels is-style-system-panel">
            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Widgets', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Small Blocks, Large Responsibility', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                <p><?php esc_html_e( 'Widget blocks repeat across sidebars, footers, archives, plugin shells, and application layouts. They deserve the same design-system discipline as larger components.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
            </section><!-- /wp:tab-panel -->
            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Lists', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'System List Is the Shared Language', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                <p><?php esc_html_e( 'Archives, Categories, Latest Posts, Latest Comments, Page List, and RSS can share System List and Flat List presentation while keeping native behavior.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
            </section><!-- /wp:tab-panel -->
            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Panels', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Some Widgets Own Their Own Surface', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                <p><?php esc_html_e( 'Latest Posts and Latest Comments support Panel treatments, while Calendar has its own System Panel treatment.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
            </section><!-- /wp:tab-panel -->
            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Discovery', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Taxonomy Is Navigation', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                <p><?php esc_html_e( 'Categories, Archives, Page List, Tag Cloud, and Terms Query help users discover content without changing destination semantics.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
            </section><!-- /wp:tab-panel -->
            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Utility', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Utility Blocks Belong in Real Layouts', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                <p><?php esc_html_e( 'Calendar, Search, Social Icons, and feeds often live beside content rather than inside it.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
            </section><!-- /wp:tab-panel -->
            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Extensions', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Plugins Extend the Widget Surface', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                <p><?php esc_html_e( 'BuddyPress widgets can adopt SystemStrap presentation while BuddyPress continues to own data, interaction, and markup.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
            </section><!-- /wp:tab-panel -->
        </div><!-- /wp:tab-panels -->
    </div><!-- /wp:tabs -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group">
        <!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Widget Anatomy', 'systemstrap' ); ?></h2><!-- /wp:heading -->
        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights">
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Source', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Core or plugin data decides what the widget knows.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Structure', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'The block owns its native HTML and behavior.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Treatment', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'List, Flat List, Panel, Flat Panel, Badge, Tags, and semantic color change presentation.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Composition', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Groups, Columns, Panels, Equal Heights, Headers, and Footers build complete widget regions.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->
        </div><!-- /wp:columns -->
    </div><!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group">
        <!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Structure First', 'systemstrap' ); ?></h2><!-- /wp:heading -->
        <!-- wp:columns -->
        <div class="wp-block-columns">
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                <h4 class="wp-block-heading"><?php esc_html_e( 'Archives', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:archives {"showPostCounts":true} /-->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                <h4 class="wp-block-heading"><?php esc_html_e( 'Categories', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:categories {"showPostCounts":true,"showHierarchy":true} /-->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                <h4 class="wp-block-heading"><?php esc_html_e( 'Latest Posts', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:latest-posts {"displayPostDate":true} /-->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                <h4 class="wp-block-heading"><?php esc_html_e( 'Latest Comments', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:latest-comments {"commentsToShow":4,"displayAvatar":true,"displayDate":true,"displayExcerpt":false} /-->
            </div><!-- /wp:column -->
        </div><!-- /wp:columns -->
    </div><!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group">
        <!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'System List Family', 'systemstrap' ); ?></h2><!-- /wp:heading -->
        <!-- wp:columns -->
        <div class="wp-block-columns">
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Archives / System List', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:archives {"showPostCounts":true,"className":"is-style-system-list"} /-->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Categories / Flat List', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:categories {"showPostCounts":true,"showHierarchy":true,"className":"is-style-system-flat-list"} /-->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Page List / System List', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:page-list {"className":"is-style-system-list"} /-->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'RSS / Flat List', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:rss {"feedURL":"https://wordpress.org/news/feed/","itemsToShow":4,"displayExcerpt":false,"displayAuthor":false,"displayDate":true,"className":"is-style-system-flat-list"} /-->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->
        </div><!-- /wp:columns -->
    </div><!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group">
        <!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Latest Content Surface Matrix', 'systemstrap' ); ?></h2><!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'Latest Posts and Latest Comments can move from list utility to self-contained surfaced widgets without changing their data source.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights">
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                <h4 class="wp-block-heading"><?php esc_html_e( 'Posts / List', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:latest-posts {"displayPostDate":true,"className":"is-style-system-list"} /-->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                <h4 class="wp-block-heading"><?php esc_html_e( 'Posts / Flat List', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:latest-posts {"displayPostDate":true,"className":"is-style-system-flat-list"} /-->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                <h4 class="wp-block-heading"><?php esc_html_e( 'Posts / Panel', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:latest-posts {"displayPostDate":true,"className":"is-style-system-panel"} /-->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                <h4 class="wp-block-heading"><?php esc_html_e( 'Posts / Flat Panel', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:latest-posts {"displayPostDate":true,"className":"is-style-system-flat-panel"} /-->
            </div><!-- /wp:column -->
        </div><!-- /wp:columns -->
        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights">
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                <h4 class="wp-block-heading"><?php esc_html_e( 'Comments / List', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:latest-comments {"commentsToShow":4,"displayAvatar":true,"displayDate":true,"displayExcerpt":false,"className":"is-style-system-list"} /-->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                <h4 class="wp-block-heading"><?php esc_html_e( 'Comments / Flat List', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:latest-comments {"commentsToShow":4,"displayAvatar":true,"displayDate":true,"displayExcerpt":false,"className":"is-style-system-flat-list"} /-->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                <h4 class="wp-block-heading"><?php esc_html_e( 'Comments / Panel', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:latest-comments {"commentsToShow":4,"displayAvatar":true,"displayDate":true,"displayExcerpt":false,"className":"is-style-system-panel"} /-->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                <h4 class="wp-block-heading"><?php esc_html_e( 'Comments / Flat Panel', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:latest-comments {"commentsToShow":4,"displayAvatar":true,"displayDate":true,"displayExcerpt":false,"className":"is-style-system-flat-panel"} /-->
            </div><!-- /wp:column -->
        </div><!-- /wp:columns -->
    </div><!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group">
        <!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Taxonomy and Discovery', 'systemstrap' ); ?></h2><!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'Discovery widgets should reveal their natural geometry first. Lists emphasize structure, badges emphasize compact categories, and tag treatments emphasize browsing without pretending every taxonomy widget is the same shape.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
        <!-- wp:columns -->
        <div class="wp-block-columns">
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Archive Badges', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:archives {"showPostCounts":true,"className":"is-style-system-badge"} /-->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Category Badges', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:categories {"showPostCounts":true,"className":"is-style-system-badge"} /-->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Tag Cloud / Badge', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:tag-cloud {"className":"is-style-system-badge"} /-->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Tag Cloud / Tags', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:tag-cloud {"className":"is-style-system-tags"} /-->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->
        </div><!-- /wp:columns -->
    </div><!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group">
        <!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Badge &amp; Tag Vocabulary', 'systemstrap' ); ?></h2><!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'The same discovery language can be presented at different visual weights. System Badge is compact and categorical; System Tags is looser and browse-oriented; System List remains the strongest choice when hierarchy and scanning matter most.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->

        <!-- wp:columns -->
        <div class="wp-block-columns">

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background">
                    <!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Archive Badges', 'systemstrap' ); ?></h4><!-- /wp:heading -->
                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Compact date discovery.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                    <!-- wp:archives {"showPostCounts":true,"className":"is-style-system-badge"} /-->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background">
                    <!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Category Badges', 'systemstrap' ); ?></h4><!-- /wp:heading -->
                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Compact categorical navigation.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                    <!-- wp:categories {"showPostCounts":true,"className":"is-style-system-badge"} /-->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background">
                    <!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Tag Cloud / Badge', 'systemstrap' ); ?></h4><!-- /wp:heading -->
                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Dense tag discovery with stronger token boundaries.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                    <!-- wp:tag-cloud {"className":"is-style-system-badge"} /-->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background">
                    <!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Tag Cloud / Tags', 'systemstrap' ); ?></h4><!-- /wp:heading -->
                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'A softer cluster for exploratory browsing.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                    <!-- wp:tag-cloud {"className":"is-style-system-tags"} /-->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->

        </div><!-- /wp:columns -->

        <!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
        <div class="wp-block-group is-style-system-panel has-base-background-color has-background">
            <!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Same Discovery, Different Weight', 'systemstrap' ); ?></h3><!-- /wp:heading -->
            <!-- wp:paragraph -->
            <p><?php esc_html_e( 'Badges are useful when the taxonomy itself is the interface. Tags work better when browsing should feel lighter. Lists remain the clearest treatment when counts, hierarchy, or long labels need room.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
            <!-- wp:columns -->
            <div class="wp-block-columns">
                <!-- wp:column -->
                <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'List', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:categories {"showPostCounts":true,"className":"is-style-system-flat-list"} /-->
                </div><!-- /wp:column -->
                <!-- wp:column -->
                <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Badges', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:categories {"showPostCounts":true,"className":"is-style-system-badge"} /-->
                </div><!-- /wp:column -->
                <!-- wp:column -->
                <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Tags', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:tag-cloud {"className":"is-style-system-tags"} /-->
                </div><!-- /wp:column -->
            </div><!-- /wp:columns -->
        </div><!-- /wp:group -->
    </div><!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group">
        <!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Calendar, Search, and Social Utility', 'systemstrap' ); ?></h2><!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'These widgets intentionally keep their natural dimensions. They are different tools, not cards that need to pretend they share the same height.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
        <!-- wp:columns -->
        <div class="wp-block-columns">
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                <h4 class="wp-block-heading"><?php esc_html_e( 'Calendar / System Panel', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:calendar {"className":"is-style-system-panel"} /-->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Search', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:search {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Search', 'systemstrap' ) ) ), 1, -1 ); ?>,"showLabel":false,<?php echo substr( serialize_block_attributes( array( 'placeholder' => __( 'Search this site…', 'systemstrap' ) ) ), 1, -1 ); ?>,<?php echo substr( serialize_block_attributes( array( 'buttonText' => __( 'Search', 'systemstrap' ) ) ), 1, -1 ); ?>,"buttonUseIcon":true} /-->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Social Links', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:social-links {"openInNewTab":true,"showLabels":true,"className":"is-style-logos-only"} -->
                    <ul class="wp-block-social-links has-visible-labels is-style-logos-only"><!-- wp:social-link {"url":"https://github.com/","service":"github",<?php echo substr( serialize_block_attributes( array( 'label' => __( 'GitHub', 'systemstrap' ) ) ), 1, -1 ); ?>} /--><!-- wp:social-link {"url":"https://wordpress.org/","service":"wordpress",<?php echo substr( serialize_block_attributes( array( 'label' => __( 'WordPress', 'systemstrap' ) ) ), 1, -1 ); ?>} /--><!-- wp:social-link {"url":"https://www.youtube.com/","service":"youtube",<?php echo substr( serialize_block_attributes( array( 'label' => __( 'YouTube', 'systemstrap' ) ) ), 1, -1 ); ?>} /--></ul><!-- /wp:social-links -->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->
        </div><!-- /wp:columns -->
    </div><!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group">
        <!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Sidebar Composition', 'systemstrap' ); ?></h2><!-- /wp:heading -->
        <!-- wp:columns -->
        <div class="wp-block-columns">
            <!-- wp:column {"width":"34%"} -->
            <div class="wp-block-column" style="flex-basis:34%">
                <!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background">
                    <!-- wp:group {"className":"is-style-system-panel-header","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-header has-secondary-bg-background-color has-background"><!-- wp:heading {"level":3} -->
                        <h3 class="wp-block-heading"><?php esc_html_e( 'Site Utility', 'systemstrap' ); ?></h3><!-- /wp:heading -->
                    </div><!-- /wp:group -->
                    <!-- wp:group {"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group"><!-- wp:search {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Search', 'systemstrap' ) ) ), 1, -1 ); ?>,"showLabel":false,<?php echo substr( serialize_block_attributes( array( 'placeholder' => __( 'Find something…', 'systemstrap' ) ) ), 1, -1 ); ?>,"buttonUseIcon":true} /--><!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'Recent Posts', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:latest-posts {"displayPostDate":true,"className":"is-style-system-flat-list"} /--><!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'Categories', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:categories {"showPostCounts":true,"className":"is-style-system-flat-list"} /--><!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'Topics', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:tag-cloud {"className":"is-style-system-tags"} /-->
                    </div><!-- /wp:group -->
                    <!-- wp:group {"className":"is-style-system-panel-footer","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer has-secondary-bg-background-color has-background"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php esc_html_e( 'Search · Browse · Discover', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                    </div><!-- /wp:group -->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-tertiary-bg-background-color has-background"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Content Surface', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'The sidebar stays independent from the primary content region. Widget styling should help scanning without making the utility rail compete with the page’s main purpose.', 'systemstrap' ); ?></p><!-- /wp:paragraph --><!-- wp:quote -->
                    <blockquote class="wp-block-quote"><!-- wp:paragraph -->
                        <p><?php esc_html_e( 'Widgets work best when each one has a job and the surrounding layout supplies the larger hierarchy.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                    </blockquote><!-- /wp:quote -->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->
        </div><!-- /wp:columns -->
    </div><!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group">
        <!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Equal Height Widget Dashboard', 'systemstrap' ); ?></h2><!-- /wp:heading -->
        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights">
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-header"><!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'Recent Activity', 'systemstrap' ); ?></h4><!-- /wp:heading -->
                    </div><!-- /wp:group --><!-- wp:latest-comments {"commentsToShow":3,"displayAvatar":true,"displayDate":true,"displayExcerpt":false,"className":"is-style-system-flat-list"} /--><!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php esc_html_e( 'Latest comments', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                    </div><!-- /wp:group -->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-header"><!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'Archive Index', 'systemstrap' ); ?></h4><!-- /wp:heading -->
                    </div><!-- /wp:group --><!-- wp:archives {"showPostCounts":true,"className":"is-style-system-flat-list"} /--><!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php esc_html_e( 'Browse by month', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                    </div><!-- /wp:group -->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->
            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-header"><!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'Topic Cloud', 'systemstrap' ); ?></h4><!-- /wp:heading -->
                    </div><!-- /wp:group --><!-- wp:tag-cloud {"className":"is-style-system-tags"} /--><!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php esc_html_e( 'Browse by tag', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                    </div><!-- /wp:group -->
                </div><!-- /wp:group -->
            </div><!-- /wp:column -->
        </div><!-- /wp:columns -->
    </div><!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group">
        <!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Plugin Widget Extension Boundary', 'systemstrap' ); ?></h2><!-- /wp:heading -->
        <!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"secondary-bg","layout":{"type":"constrained"}} -->
        <div class="wp-block-group is-style-system-flat-panel has-secondary-bg-background-color has-background">
            <!-- wp:paragraph -->
            <p><?php esc_html_e( 'SystemStrap supports plugin-owned widget surfaces without making plugins a requirement for the Core Widget Lab. BuddyPress is the clearest example: member, activity, login, navigation, and notice widgets keep BuddyPress data and behavior while adopting theme presentation where supported.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
            <!-- wp:list {"className":"is-style-system-list"} -->
            <ul class="wp-block-list is-style-system-list"><!-- wp:list-item -->
                <li><?php esc_html_e( 'Plugin owns data and interaction.', 'systemstrap' ); ?></li><!-- /wp:list-item --><!-- wp:list-item -->
                <li><?php esc_html_e( 'SystemStrap owns supported presentation adapters.', 'systemstrap' ); ?></li><!-- /wp:list-item --><!-- wp:list-item -->
                <li><?php esc_html_e( 'Core widget specimens remain useful when the plugin is inactive.', 'systemstrap' ); ?></li><!-- /wp:list-item -->
            </ul><!-- /wp:list -->
        </div><!-- /wp:group -->
    </div><!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group">
        <!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'SystemStrap Widget Operations Deck', 'systemstrap' ); ?></h2><!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'The final fixture treats classic theme widgets as one composable application surface: discovery, recent activity, calendar context, search, and external signals remain independent blocks inside a shared Panel system.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
        <div class="wp-block-group is-style-system-panel has-base-background-color has-background">
            <!-- wp:group {"className":"is-style-system-panel-header","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-header has-secondary-bg-background-color has-background">
                <!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
                <div class="wp-block-group"><!-- wp:group {"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>WIDGETS // OPERATIONS DECK</strong>', 'systemstrap' ) ); ?></p><!-- /wp:paragraph --><!-- wp:heading {"level":3} -->
                        <h3 class="wp-block-heading"><?php esc_html_e( 'Site Utility Console', 'systemstrap' ); ?></h3><!-- /wp:heading -->
                    </div><!-- /wp:group --><!-- wp:paragraph {"className":"is-style-system-badge"} -->
                    <p class="is-style-system-badge"><mark style="background-color:#009933" class="has-inline-color has-light-color"><?php esc_html_e( 'Online', 'systemstrap' ); ?></mark></p><!-- /wp:paragraph -->
                </div><!-- /wp:group -->
            </div><!-- /wp:group -->

            <!-- wp:columns {"className":"is-style-equal-heights"} -->
            <div class="wp-block-columns is-style-equal-heights">
                <!-- wp:column -->
                <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-flat-panel has-tertiary-bg-background-color has-background"><!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'Find', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:search {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Search', 'systemstrap' ) ) ), 1, -1 ); ?>,"showLabel":false,<?php echo substr( serialize_block_attributes( array( 'placeholder' => __( 'Search the site…', 'systemstrap' ) ) ), 1, -1 ); ?>,"buttonUseIcon":true} /--><!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'Quick Filters', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:categories {"showPostCounts":true,"className":"is-style-system-badge"} /--><!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'Category Index', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:categories {"showPostCounts":true,"className":"is-style-system-flat-list"} /-->
                    </div><!-- /wp:group -->
                </div><!-- /wp:column -->
                <!-- wp:column -->
                <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-flat-panel has-tertiary-bg-background-color has-background"><!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'Recent', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:latest-posts {"displayPostDate":true,"className":"is-style-system-flat-list"} /--><!-- wp:latest-comments {"commentsToShow":3,"displayAvatar":false,"displayDate":true,"displayExcerpt":false,"className":"is-style-system-flat-list"} /-->
                    </div><!-- /wp:group -->
                </div><!-- /wp:column -->
                <!-- wp:column -->
                <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-flat-panel has-tertiary-bg-background-color has-background"><!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'Browse', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:archives {"showPostCounts":true,"className":"is-style-system-flat-list"} /--><!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'Topics', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:tag-cloud {"className":"is-style-system-tags"} /--><!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'Hot Tags', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:tag-cloud {"className":"is-style-system-badge"} /-->
                    </div><!-- /wp:group -->
                </div><!-- /wp:column -->
            </div><!-- /wp:columns -->

            <!-- wp:columns {"className":"is-style-equal-heights"} -->
            <div class="wp-block-columns is-style-equal-heights">
                <!-- wp:column -->
                <div class="wp-block-column">
                    <!-- wp:calendar {"className":"is-style-system-panel"} /-->
                </div><!-- /wp:column -->
                <!-- wp:column -->
                <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
                        <div class="wp-block-group"><!-- wp:heading {"level":4} -->
                            <h4 class="wp-block-heading"><?php esc_html_e( 'External Signal', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:paragraph {"className":"is-style-system-badge"} -->
                            <p class="is-style-system-badge"><mark style="background-color:#0693e3" class="has-inline-color has-light-color"><?php esc_html_e( 'Feed', 'systemstrap' ); ?></mark></p><!-- /wp:paragraph -->
                        </div><!-- /wp:group --><!-- wp:rss {"feedURL":"https://wordpress.org/news/feed/","itemsToShow":3,"displayExcerpt":false,"displayAuthor":false,"displayDate":true,"className":"is-style-system-flat-list"} /-->
                    </div><!-- /wp:group -->
                </div><!-- /wp:column -->
                <!-- wp:column -->
                <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
                        <div class="wp-block-group"><!-- wp:heading {"level":4} -->
                            <h4 class="wp-block-heading"><?php esc_html_e( 'Connect', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:paragraph {"className":"is-style-system-badge"} -->
                            <p class="is-style-system-badge"><mark style="background-color:#009933" class="has-inline-color has-light-color"><?php esc_html_e( 'Community', 'systemstrap' ); ?></mark></p><!-- /wp:paragraph -->
                        </div><!-- /wp:group --><!-- wp:social-links {"openInNewTab":true,"showLabels":true,"className":"is-style-logos-only"} -->
                        <ul class="wp-block-social-links has-visible-labels is-style-logos-only"><!-- wp:social-link {"url":"https://github.com/","service":"github",<?php echo substr( serialize_block_attributes( array( 'label' => __( 'GitHub', 'systemstrap' ) ) ), 1, -1 ); ?>} /--><!-- wp:social-link {"url":"https://wordpress.org/","service":"wordpress",<?php echo substr( serialize_block_attributes( array( 'label' => __( 'WordPress', 'systemstrap' ) ) ), 1, -1 ); ?>} /--><!-- wp:social-link {"url":"https://www.youtube.com/","service":"youtube",<?php echo substr( serialize_block_attributes( array( 'label' => __( 'YouTube', 'systemstrap' ) ) ), 1, -1 ); ?>} /--></ul><!-- /wp:social-links -->
                    </div><!-- /wp:group -->
                </div><!-- /wp:column -->
            </div><!-- /wp:columns -->

            <!-- wp:group {"className":"is-style-system-panel-footer","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-footer has-secondary-bg-background-color has-background"><!-- wp:paragraph {"fontSize":"small"} -->
                <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>Native widgets. Shared presentation. Portable composition.</strong>', 'systemstrap' ) ); ?></p><!-- /wp:paragraph -->
            </div><!-- /wp:group -->
        </div><!-- /wp:group -->
    </div><!-- /wp:group -->

</div><!-- /wp:group -->