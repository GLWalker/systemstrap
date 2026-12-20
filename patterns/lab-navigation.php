<?php

/**
 * Title: Navigation Lab
 * Slug: systemstrap/lab-navigation
 * Categories: systemstrap, systemstrap-labs
 * Description: SystemStrap Navigation laboratory covering native navigation, System Nav Button, System Nav Gen, horizontal and vertical layouts, submenus, responsive overlays, semantic surfaces, and application navigation shells.
 * Keywords: navigation, menu, submenu, dropdown, vertical navigation, horizontal navigation, systemstrap, pattern lab
 * Viewport Width: 1440
 * Inserter: yes
 */
?>

<!-- wp:group {"metadata":{"categories":["systemstrap-labs"],"patternName":"systemstrap/lab-navigation","name":"Navigation Lab"},"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull"><!-- wp:heading {"level":1} -->
    <h1 class="wp-block-heading"><?php esc_html_e( 'Navigation Lab', 'systemstrap' ); ?></h1>
    <!-- /wp:heading -->

    <!-- wp:paragraph -->
    <p><?php esc_html_e( 'Native WordPress Navigation pushed through SystemStrap horizontal and vertical treatments, dropdowns, semantic surfaces, Panels, responsive behavior, and application-style navigation architecture.', 'systemstrap' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:tabs {"className":"is-style-system-vertical"} -->
    <div class="wp-block-tabs is-style-system-vertical"><!-- wp:tab-list {"className":"is-style-default"} -->
        <div role="tablist" class="wp-block-tab-list is-style-default"><button type="button" role="tab"><?php esc_html_e( 'Navigation', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Styles', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Horizontal', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Vertical', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Dropdowns', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Responsive', 'systemstrap' ); ?></button></div>
        <!-- /wp:tab-list -->

        <!-- wp:tab-panels {"className":"is-style-system-panel"} -->
        <div class="wp-block-tab-panels is-style-system-panel"><!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Navigation', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Core Owns Navigation Behavior', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'WordPress owns links, submenus, responsive containers, and overlay behavior. SystemStrap styles those native structures without replacing the Navigation block.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Styles', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Two System Treatments', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'System Nav Button behaves like grouped controls. System Nav Gen behaves like joined navigation chrome with zero-gap structure and dedicated submenu presentation.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Horizontal', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Primary and Context Navigation', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'Horizontal Navigation fits site headers, local section navigation, compact control rows, and contextual navigation.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Vertical', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Sidebars and Workspaces', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'Both System treatments can run vertically for settings, dashboards, documentation sidebars, and workspace rails.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Dropdowns', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Submenus Stay Native', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'Navigation Submenu remains a Core child. SystemStrap coordinates the toggle, dropdown surface, item geometry, and focus treatment around it.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Responsive', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Desktop and Overlay Are One Navigation', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'The same Navigation block can wrap, stack, or enter its responsive overlay according to native block settings.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->
        </div>
        <!-- /wp:tab-panels -->
    </div>
    <!-- /wp:tabs -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Structure First', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'Plain Core Navigation establishes the baseline before SystemStrap styles are applied.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"left"}} -->
        <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Home', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#home","kind":"custom"} /-->

        <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Patterns', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#patterns","kind":"custom"} /-->

        <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Components', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#components","kind":"custom"} /-->

        <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Docs', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#docs","kind":"custom"} /-->
        <!-- /wp:navigation -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Horizontal Style Pair', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'System Nav Button', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:navigation {"ref":6701,"overlayMenu":"never","className":"is-style-system-nav-button","layout":{"type":"flex","orientation":"horizontal","flexWrap":"wrap","justifyContent":"center"}} /-->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'System Nav Gen', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0"}}},"backgroundColor":"tertiary-bg","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
                    <div class="wp-block-group has-tertiary-bg-background-color has-background" style="padding-top:var(--wp--preset--spacing--0);padding-bottom:var(--wp--preset--spacing--0)"><!-- wp:navigation {"overlayMenu":"never","className":"is-style-system-nav-gen","layout":{"type":"flex","orientation":"horizontal","flexWrap":"wrap","justifyContent":"center"}} -->
                        <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Overview', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#overview","kind":"custom"} /-->

                        <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Features', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#features","kind":"custom"} /-->

                        <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Pricing', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#pricing","kind":"custom"} /-->

                        <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Support', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#support","kind":"custom"} /-->
                        <!-- /wp:navigation -->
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'Semantic Horizontal Navigation', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'Authored backgrounds can establish semantic context without changing the Navigation treatment.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:navigation {"backgroundColor":"success","overlayMenu":"never","className":"is-style-system-nav-button","layout":{"type":"flex","justifyContent":"left","flexWrap":"wrap"}} -->
                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Deploy', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#deploy","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Checks', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#checks","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'History', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#history","kind":"custom"} /-->
                <!-- /wp:navigation -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:navigation {"backgroundColor":"info","overlayMenu":"never","className":"is-style-system-nav-gen","layout":{"type":"flex","justifyContent":"left","flexWrap":"wrap"}} -->
                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Overview', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#overview","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Docs', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#docs","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Examples', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#examples","kind":"custom"} /-->
                <!-- /wp:navigation -->
            </div>
            <!-- /wp:column -->
        </div>
        <!-- /wp:columns -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Dropdown Lab', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Button Dropdown', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:navigation {"overlayMenu":"never","className":"is-style-system-nav-button","layout":{"type":"flex","justifyContent":"left"}} -->
                    <!-- wp:navigation-submenu {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Workspace', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#workspace","kind":"custom"} -->
                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Dashboard', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#dashboard","kind":"custom"} /-->

                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Projects', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#projects","kind":"custom"} /-->

                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Members', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#members","kind":"custom"} /-->

                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Settings', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#settings","kind":"custom"} /-->
                    <!-- /wp:navigation-submenu -->

                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Activity', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#activity","kind":"custom"} /-->
                    <!-- /wp:navigation -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Nav Gen Dropdown', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:navigation {"overlayMenu":"never","className":"is-style-system-nav-gen","layout":{"type":"flex","justifyContent":"left"}} -->
                    <!-- wp:navigation-submenu {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Resources', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#resources","kind":"custom"} -->
                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Documentation', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#documentation","kind":"custom"} /-->

                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Examples', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#examples","kind":"custom"} /-->

                    <!-- wp:navigation-submenu {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Reference', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#reference","kind":"custom"} -->
                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Tokens', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#tokens","kind":"custom"} /-->

                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Contracts', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#contracts","kind":"custom"} /-->
                    <!-- /wp:navigation-submenu -->
                    <!-- /wp:navigation-submenu -->

                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Support', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#support","kind":"custom"} /-->
                    <!-- /wp:navigation -->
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'Vertical Workspace Rails', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column {"width":"32%"} -->
            <div class="wp-block-column" style="flex-basis:32%"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Button Workspace', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:navigation {"overlayMenu":"never","className":"is-style-system-nav-button","layout":{"type":"flex","orientation":"vertical","justifyContent":"left"}} -->
                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Overview', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#overview","kind":"custom"} /-->

                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Activity', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#activity","kind":"custom"} /-->

                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Members', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#members","kind":"custom"} /-->

                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Files', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#files","kind":"custom"} /-->

                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Settings', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#settings","kind":"custom"} /-->
                    <!-- /wp:navigation -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"secondary-bg","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-secondary-bg-background-color has-background"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Workspace Content', 'systemstrap' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph -->
                    <p><?php esc_html_e( 'A vertical control rail can sit beside any ordinary block composition. Navigation owns destinations; the neighboring Panel owns content.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:list {"className":"is-style-system-list"} -->
                    <ul class="wp-block-list is-style-system-list"><!-- wp:list-item -->
                        <li><?php esc_html_e( 'Independent navigation surface', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Normal responsive Columns behavior', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'No special application markup required', 'systemstrap' ); ?></li>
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'Vertical Nav Gen Documentation', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column {"width":"32%"} -->
            <div class="wp-block-column" style="flex-basis:32%"><!-- wp:navigation {"overlayMenu":"never","className":"is-style-system-nav-gen","layout":{"type":"flex","orientation":"vertical","justifyContent":"left"}} -->
                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Start Here', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#start","kind":"custom"} /-->

                <!-- wp:navigation-submenu {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Concepts', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#concepts","kind":"custom"} -->
                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Surface Ownership', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#surface-ownership","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Contrast', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#contrast","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Geometry', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#geometry","kind":"custom"} /-->
                <!-- /wp:navigation-submenu -->

                <!-- wp:navigation-submenu {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Components', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#components","kind":"custom"} -->
                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Panels', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#panels","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Lists', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#lists","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Tabs', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#tabs","kind":"custom"} /-->
                <!-- /wp:navigation-submenu -->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Troubleshooting', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#troubleshooting","kind":"custom"} /-->
                <!-- /wp:navigation -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Documentation Surface', 'systemstrap' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Joined vertical navigation reads more like a documentation tree or settings rail than a stack of independent buttons.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'Responsive Overlay', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'These examples deliberately allow the native responsive menu. Resize the viewport to exercise the same Navigation block in desktop and overlay modes.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Nav Button Overlay', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:navigation {"className":"is-style-system-nav-button","layout":{"type":"flex","justifyContent":"left"}} -->
                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Home', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#home","kind":"custom"} /-->

                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Patterns', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#patterns","kind":"custom"} /-->

                    <!-- wp:navigation-submenu {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'More', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#more","kind":"custom"} -->
                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Components', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#components","kind":"custom"} /-->

                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Docs', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#docs","kind":"custom"} /-->
                    <!-- /wp:navigation-submenu -->
                    <!-- /wp:navigation -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Nav Gen Overlay', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:navigation {"className":"is-style-system-nav-gen","layout":{"type":"flex","justifyContent":"left"}} -->
                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Home', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#home","kind":"custom"} /-->

                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Patterns', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#patterns","kind":"custom"} /-->

                    <!-- wp:navigation-submenu {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'More', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#more","kind":"custom"} -->
                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Components', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#components","kind":"custom"} /-->

                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Docs', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#docs","kind":"custom"} /-->
                    <!-- /wp:navigation-submenu -->
                    <!-- /wp:navigation -->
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'SystemStrap Navigation Command Center', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'The final fixture combines primary navigation, a vertical workspace rail, nested destinations, semantic actions, and a content Panel while keeping every destination inside native Navigation blocks.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
        <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-header has-secondary-bg-background-color has-background"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
                <div class="wp-block-group"><!-- wp:group {"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>NAVIGATION // COMMAND CENTER</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"level":3} -->
                        <h3 class="wp-block-heading"><?php esc_html_e( 'Application Shell', 'systemstrap' ); ?></h3>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:paragraph {"className":"is-style-system-badge"} -->
                    <p class="is-style-system-badge"><mark style="background-color:#009933" class="has-inline-color has-light-color"><?php esc_html_e( 'Online', 'systemstrap' ); ?></mark></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->

                <!-- wp:navigation {"className":"is-style-system-nav-gen","layout":{"type":"flex","justifyContent":"left","flexWrap":"wrap"}} -->
                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Dashboard', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#dashboard","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Projects', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#projects","kind":"custom"} /-->

                <!-- wp:navigation-submenu {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Operations', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#operations","kind":"custom"} -->
                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Deployments', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#deployments","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Monitoring', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#monitoring","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Incidents', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#incidents","kind":"custom"} /-->
                <!-- /wp:navigation-submenu -->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Docs', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#docs","kind":"custom"} /-->
                <!-- /wp:navigation -->
            </div>
            <!-- /wp:group -->

            <!-- wp:columns {"className":"is-style-equal-heights"} -->
            <div class="wp-block-columns is-style-equal-heights"><!-- wp:column {"width":"28%"} -->
                <div class="wp-block-column" style="flex-basis:28%"><!-- wp:navigation {"backgroundColor":"secondary","overlayMenu":"never","className":"is-style-system-nav-button","layout":{"type":"flex","orientation":"vertical","justifyContent":"left"}} -->
                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Overview', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#overview","kind":"custom"} /-->

                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Activity', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#activity","kind":"custom"} /-->

                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Members', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#members","kind":"custom"} /-->

                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Integrations', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#integrations","kind":"custom"} /-->

                    <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Settings', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#settings","kind":"custom"} /-->
                    <!-- /wp:navigation -->
                </div>
                <!-- /wp:column -->

                <!-- wp:column -->
                <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-flat-panel has-tertiary-bg-background-color has-background"><!-- wp:heading {"level":3} -->
                        <h3 class="wp-block-heading"><?php esc_html_e( 'Workspace Overview', 'systemstrap' ); ?></h3>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph -->
                        <p><?php esc_html_e( 'The top rail handles global destinations. The left rail handles local workspace destinations. The content surface remains independent from both navigation systems.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:columns {"className":"is-style-equal-heights"} -->
                        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
                            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                                    <h4 class="wp-block-heading"><?php esc_html_e( 'Primary', 'systemstrap' ); ?></h4>
                                    <!-- /wp:heading -->

                                    <!-- wp:paragraph -->
                                    <p><?php esc_html_e( 'Global application navigation.', 'systemstrap' ); ?></p>
                                    <!-- /wp:paragraph -->
                                </div>
                                <!-- /wp:group -->
                            </div>
                            <!-- /wp:column -->

                            <!-- wp:column -->
                            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                                    <h4 class="wp-block-heading"><?php esc_html_e( 'Context', 'systemstrap' ); ?></h4>
                                    <!-- /wp:heading -->

                                    <!-- wp:paragraph -->
                                    <p><?php esc_html_e( 'Workspace-specific navigation.', 'systemstrap' ); ?></p>
                                    <!-- /wp:paragraph -->
                                </div>
                                <!-- /wp:group -->
                            </div>
                            <!-- /wp:column -->

                            <!-- wp:column -->
                            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                                    <h4 class="wp-block-heading"><?php esc_html_e( 'Content', 'systemstrap' ); ?></h4>
                                    <!-- /wp:heading -->

                                    <!-- wp:paragraph -->
                                    <p><?php esc_html_e( 'Independent application surface.', 'systemstrap' ); ?></p>
                                    <!-- /wp:paragraph -->
                                </div>
                                <!-- /wp:group -->
                            </div>
                            <!-- /wp:column -->
                        </div>
                        <!-- /wp:columns -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:column -->
            </div>
            <!-- /wp:columns -->

            <!-- wp:group {"className":"is-style-system-panel-footer","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-footer has-secondary-bg-background-color has-background"><!-- wp:paragraph {"fontSize":"small"} -->
                <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>Native links. Native submenus. SystemStrap presentation.</strong>', 'systemstrap' ) ); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->