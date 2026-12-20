<?php

/**
 * Title: List Lab
 * Slug: systemstrap/lab-lists
 * Categories: systemstrap, systemstrap-labs
 * Description: A comprehensive SystemStrap List laboratory demonstrating native lists, System List and Flat List styles, action hover behavior, badges, nested lists, Panel ownership, Equal Heights, and application-style list compositions.
 * Keywords: list, system list, flat list, action list, badge, nested list, panel, equal heights, systemstrap, pattern lab
 * Viewport Width: 1200
 * Inserter: yes
 */

?>

<!-- wp:group {"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull"><!-- wp:heading {"level":1} -->
    <h1 class="wp-block-heading"><?php esc_html_e( 'List Lab', 'systemstrap' ); ?></h1>
    <!-- /wp:heading -->

    <!-- wp:tabs {"className":"is-style-system-vertical"} -->
    <div class="wp-block-tabs is-style-system-vertical"><!-- wp:tab-list {"className":"is-style-default"} -->
        <div role="tablist" class="wp-block-tab-list is-style-default"><button type="button" role="tab"><?php esc_html_e( 'Lists', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Styles', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Action', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Badges', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Height', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Panels', 'systemstrap' ); ?></button></div>
        <!-- /wp:tab-list -->

        <!-- wp:tab-panels {"className":"is-style-system-panel"} -->
        <div class="wp-block-tab-panels is-style-system-panel"><!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Lists', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Native Lists First', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'SystemStrap starts with the native WordPress List block. Content remains ordinary list markup while System List and System Flat List add coordinated row geometry, borders, spacing, and Panel-aware joins without replacing Core behavior.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Styles', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'System List and Flat List', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php echo wp_kses_post( __( '<strong>System List</strong> is the stronger surfaced treatment. <strong>System Flat List</strong> keeps the same structural language with quieter paint. Both remain native Lists and can participate directly inside System Panel and System Flat Panel compositions.', 'systemstrap' ) ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Action', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Action Hover', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php echo wp_kses_post( __( 'Add the hidden developer helper class <code>is-action</code> to System List or System Flat List when rows should behave like interactive list-group items. It adds the canonical hover/action treatment without creating another visible block style.', 'systemstrap' ) ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Badges', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Badges on List Items', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php echo wp_kses_post( __( 'A List Item can use <strong>System Badge</strong>. Apply a WordPress Highlight color to the text that should become the badge; only the highlighted <code>&lt;mark&gt;</code> receives badge treatment, so ordinary row text remains ordinary content.', 'systemstrap' ) ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Height', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Equal Heights Around Lists', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php echo wp_kses_post( __( 'Equal Heights belongs to the parent Columns or horizontal Group, not to the List itself. Use it when sibling Panels containing Lists should align. The layout returns to natural height when stacked, and an individual Panel can opt out with <code>is-not-equal-height</code>.', 'systemstrap' ) ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Panels', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Panel Ownership', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'Lists can sit directly inside System Panel and System Flat Panel surfaces. The Panel owns the outer surface and joins; the List owns rows, separators, nesting, hover behavior, and currentColor relationships.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->
        </div>
        <!-- /wp:tab-panels -->
    </div>
    <!-- /wp:tabs -->

    <!-- wp:paragraph -->
    <p><?php esc_html_e( 'Every example below uses native WordPress Lists and List Items. Copy the composition, change the content, and let the SystemStrap list contract travel with it.', 'systemstrap' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Structure First', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'The baseline is still a normal WordPress List. Use native hierarchy first; add SystemStrap treatment when the content needs a stronger interface surface.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:list -->
        <ul class="wp-block-list"><!-- wp:list-item -->
            <li><?php esc_html_e( 'Start with meaningful list content.', 'systemstrap' ); ?></li>
            <!-- /wp:list-item -->

            <!-- wp:list-item -->
            <li><?php esc_html_e( 'Keep hierarchy and nesting native.', 'systemstrap' ); ?></li>
            <!-- /wp:list-item -->

            <!-- wp:list-item -->
            <li><?php esc_html_e( 'Add a System list style when presentation is earned by context.', 'systemstrap' ); ?></li>
            <!-- /wp:list-item -->

            <!-- wp:list-item -->
            <li><?php esc_html_e( 'Keep links, badges, and nested content authored normally.', 'systemstrap' ); ?></li>
            <!-- /wp:list-item -->
        </ul>
        <!-- /wp:list -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'The Basic Pair', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'The same content in the two canonical treatments. Equal Heights is applied to the Columns parent so both list Panels align while their content remains independent.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-header"><!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'System List', 'systemstrap' ); ?></h4>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:list {"className":"is-style-system-list"} -->
                    <ul class="wp-block-list is-style-system-list"><!-- wp:list-item -->
                        <li><?php esc_html_e( 'Account profile', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Notification preferences', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Privacy controls', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Connected services', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->
                    </ul>
                    <!-- /wp:list -->

                    <!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php esc_html_e( 'Stronger row treatment.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-header"><!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'System Flat List', 'systemstrap' ); ?></h4>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:list {"className":"is-style-system-flat-list"} -->
                    <ul class="wp-block-list is-style-system-flat-list"><!-- wp:list-item -->
                        <li><?php esc_html_e( 'Account profile', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Notification preferences', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Privacy controls', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Connected services', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->
                    </ul>
                    <!-- /wp:list -->

                    <!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php esc_html_e( 'Same structure, quieter paint.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->
        </div>
        <!-- /wp:columns -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Action Rows', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php echo wp_kses_post( __( 'The hidden <code>is-action</code> helper can be added to either List treatment. Hover the rows: the style communicates that the row is actionable without turning the List into a proprietary navigation component.', 'systemstrap' ) ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Project Queue', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:list {"className":"is-style-system-list is-action"} -->
                    <ul class="wp-block-list is-style-system-list is-action"><!-- wp:list-item -->
                        <li><a href="#"><?php esc_html_e( 'Review homepage composition', 'systemstrap' ); ?></a></li>
                        <!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><a href="#"><?php esc_html_e( 'Inspect mobile navigation', 'systemstrap' ); ?></a></li>
                        <!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><a href="#"><?php esc_html_e( 'Verify variation contrast', 'systemstrap' ); ?></a></li>
                        <!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><a href="#"><?php esc_html_e( 'Prepare release notes', 'systemstrap' ); ?></a></li>
                        <!-- /wp:list-item -->
                    </ul>
                    <!-- /wp:list -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Reference Menu', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:list {"className":"is-style-system-flat-list is-action"} -->
                    <ul class="wp-block-list is-style-system-flat-list is-action"><!-- wp:list-item -->
                        <li><a href="#"><?php esc_html_e( 'Architecture', 'systemstrap' ); ?></a></li>
                        <!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><a href="#"><?php esc_html_e( 'Design tokens', 'systemstrap' ); ?></a></li>
                        <!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><a href="#"><?php esc_html_e( 'Patterns', 'systemstrap' ); ?></a></li>
                        <!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><a href="#"><?php esc_html_e( 'Integration notes', 'systemstrap' ); ?></a></li>
                        <!-- /wp:list-item -->
                    </ul>
                    <!-- /wp:list -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->
        </div>
        <!-- /wp:columns -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Badges in the Row', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'List Item can carry the System Badge style while the parent remains a normal System List. Only highlighted text becomes the badge.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
        <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:list {"className":"is-style-system-list"} -->
            <ul class="wp-block-list is-style-system-list"><!-- wp:list-item {"className":"is-style-system-badge"} -->
                <li class="is-style-system-badge"><?php esc_html_e( 'Responsive review', 'systemstrap' ); ?> <strong><mark style="background-color:#009933" class="has-inline-color"><?php esc_html_e( 'Passed', 'systemstrap' ); ?></mark></strong></li>
                <!-- /wp:list-item -->
                <!-- wp:list-item {"className":"is-style-system-badge"} -->
                <li class="is-style-system-badge"><?php esc_html_e( 'Content freeze', 'systemstrap' ); ?> <strong><mark style="background-color:#3155A6" class="has-inline-color"><?php esc_html_e( 'Ready', 'systemstrap' ); ?></mark></strong></li>
                <!-- /wp:list-item -->
                <!-- wp:list-item {"className":"is-style-system-badge"} -->
                <li class="is-style-system-badge"><?php esc_html_e( 'Plugin compatibility', 'systemstrap' ); ?> <strong><mark style="background-color:#DD823B" class="has-inline-color"><?php esc_html_e( 'Review', 'systemstrap' ); ?></mark></strong></li>
                <!-- /wp:list-item -->
                <!-- wp:list-item {"className":"is-style-system-badge"} -->
                <li class="is-style-system-badge"><?php esc_html_e( 'Release package', 'systemstrap' ); ?> <strong><mark style="background-color:#009933" class="has-inline-color"><?php esc_html_e( 'Current', 'systemstrap' ); ?></mark></strong></li>
                <!-- /wp:list-item -->
            </ul>
            <!-- /wp:list -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Nested Information Architecture', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'Nested Lists remain native hierarchy. The root System List owns the primary rows while nested Lists retain their own indentation and structure.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"default"}} -->
        <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:list {"className":"is-style-system-list"} -->
            <ul class="wp-block-list is-style-system-list"><!-- wp:list-item -->
                <li><?php esc_html_e( 'Design System', 'systemstrap' ); ?>
                    <!-- wp:list -->
                    <ul class="wp-block-list"><!-- wp:list-item -->
                        <li><?php esc_html_e( 'Color and contrast', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Typography', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Spacing and geometry', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                    </ul>
                    <!-- /wp:list -->
                </li>
                <!-- /wp:list-item -->

                <!-- wp:list-item -->
                <li><?php esc_html_e( 'Components', 'systemstrap' ); ?>
                    <!-- wp:list -->
                    <ul class="wp-block-list"><!-- wp:list-item -->
                        <li><?php esc_html_e( 'Panels', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Lists', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Tabs', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                    </ul>
                    <!-- /wp:list -->
                </li>
                <!-- /wp:list-item -->

                <!-- wp:list-item -->
                <li><?php esc_html_e( 'Integrations', 'systemstrap' ); ?>
                    <!-- wp:list -->
                    <ul class="wp-block-list"><!-- wp:list-item -->
                        <li><?php esc_html_e( 'BuddyPress', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'WooCommerce', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                    </ul>
                    <!-- /wp:list -->
                </li>
                <!-- /wp:list-item -->
            </ul>
            <!-- /wp:list -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Equal Height Work Queues', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php echo wp_kses_post( __( 'Equal Heights belongs to the Columns parent. Each sibling Panel owns its List and Footer. The third Panel deliberately uses <code>is-not-equal-height</code> to demonstrate the developer escape hatch.', 'systemstrap' ) ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Now', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->
                    <!-- wp:list {"className":"is-style-system-list is-action"} -->
                    <ul class="wp-block-list is-style-system-list is-action"><!-- wp:list-item -->
                        <li><?php esc_html_e( 'Resolve launch blockers', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Review accessibility states', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Confirm mobile layouts', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                    </ul>
                    <!-- /wp:list -->
                    <!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>3 active items</strong>', 'systemstrap' ) ); ?></p><!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Next', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->
                    <!-- wp:list {"className":"is-style-system-flat-list is-action"} -->
                    <ul class="wp-block-list is-style-system-flat-list is-action"><!-- wp:list-item -->
                        <li><?php esc_html_e( 'Package registered patterns', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Write component docs', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Prepare release archive', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Tag candidate build', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                    </ul>
                    <!-- /wp:list -->
                    <!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>4 queued items</strong>', 'systemstrap' ) ); ?></p><!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel is-not-equal-height","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-flat-panel is-not-equal-height has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Later', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->
                    <!-- wp:list {"className":"is-style-system-flat-list"} -->
                    <ul class="wp-block-list is-style-system-flat-list"><!-- wp:list-item -->
                        <li><?php esc_html_e( 'Explore post-release ideas', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Review deferred experiments', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                    </ul>
                    <!-- /wp:list -->
                    <!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php esc_html_e( 'Opted out of equalization.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->
        </div>
        <!-- /wp:columns -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Panel-Contained Lists', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'Direct ownership matters. The Panel owns the outer shell; the List owns the row system. These use direct child Lists so joins, borders, and editor parity stay predictable.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-header has-secondary-bg-background-color has-background"><!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'System Panel + System List', 'systemstrap' ); ?></h4><!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->
                    <!-- wp:list {"className":"is-style-system-list"} -->
                    <ul class="wp-block-list is-style-system-list"><!-- wp:list-item -->
                        <li><?php esc_html_e( 'Panel owns atmosphere and outer geometry', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'List owns rows and separators', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Nested content remains native', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                    </ul>
                    <!-- /wp:list -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-header has-secondary-bg-background-color has-background"><!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'Flat Panel + Flat List', 'systemstrap' ); ?></h4><!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->
                    <!-- wp:list {"className":"is-style-system-flat-list"} -->
                    <ul class="wp-block-list is-style-system-flat-list"><!-- wp:list-item -->
                        <li><?php esc_html_e( 'Same structural ownership', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'No System Panel atmosphere', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Quieter presentation for documentation', 'systemstrap' ); ?></li><!-- /wp:list-item -->
                    </ul>
                    <!-- /wp:list -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->
        </div>
        <!-- /wp:columns -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Release Queue', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'A larger application-style composition combines Header, action rows, List Item badges, a direct System List, and a Panel Footer without introducing custom application markup.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
        <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-header has-secondary-bg-background-color has-background"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
                <div class="wp-block-group"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Candidate Work', 'systemstrap' ); ?></h3>
                    <!-- /wp:heading -->
                    <!-- wp:paragraph {"className":"is-style-system-badge"} -->
                    <p class="is-style-system-badge"><strong><mark style="background-color:#009933" class="has-inline-color"><?php esc_html_e( '4 Items', 'systemstrap' ); ?></mark></strong></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->

            <!-- wp:list {"className":"is-style-system-list is-action"} -->
            <ul class="wp-block-list is-style-system-list is-action"><!-- wp:list-item {"className":"is-style-system-badge"} -->
                <li class="is-style-system-badge"><a href="#"><strong><?php esc_html_e( 'Group Lab', 'systemstrap' ); ?></strong> <?php esc_html_e( '— package registered pattern', 'systemstrap' ); ?></a> <strong><mark style="background-color:#009933" class="has-inline-color"><?php esc_html_e( 'Ready', 'systemstrap' ); ?></mark></strong></li>
                <!-- /wp:list-item -->
                <!-- wp:list-item {"className":"is-style-system-badge"} -->
                <li class="is-style-system-badge"><a href="#"><strong><?php esc_html_e( 'Tabs Lab', 'systemstrap' ); ?></strong> <?php esc_html_e( '— preserve frozen component contract', 'systemstrap' ); ?></a> <strong><mark style="background-color:#009933" class="has-inline-color"><?php esc_html_e( 'Frozen', 'systemstrap' ); ?></mark></strong></li>
                <!-- /wp:list-item -->
                <!-- wp:list-item {"className":"is-style-system-badge"} -->
                <li class="is-style-system-badge"><a href="#"><strong><?php esc_html_e( 'List Lab', 'systemstrap' ); ?></strong> <?php esc_html_e( '— verify variations and editor parity', 'systemstrap' ); ?></a> <strong><mark style="background-color:#DD823B" class="has-inline-color"><?php esc_html_e( 'Review', 'systemstrap' ); ?></mark></strong></li>
                <!-- /wp:list-item -->
                <!-- wp:list-item {"className":"is-style-system-badge"} -->
                <li class="is-style-system-badge"><a href="#"><strong><?php esc_html_e( 'Release archive', 'systemstrap' ); ?></strong> <?php esc_html_e( '— assemble distribution', 'systemstrap' ); ?></a> <strong><mark style="background-color:#3155A6" class="has-inline-color"><?php esc_html_e( 'Next', 'systemstrap' ); ?></mark></strong></li>
                <!-- /wp:list-item -->
            </ul>
            <!-- /wp:list -->

            <!-- wp:group {"className":"is-style-system-panel-footer","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-footer has-secondary-bg-background-color has-background"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
                <div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>Hover rows to inspect the action treatment.</strong>', 'systemstrap' ) ); ?></p>
                    <!-- /wp:paragraph -->
                    <!-- wp:buttons -->
                    <div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'View Archive', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->
                        <!-- wp:button -->
                        <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Open Queue', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->