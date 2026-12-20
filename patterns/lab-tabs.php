<?php

/**
 * Title: Tabs Lab
 * Slug: systemstrap/lab-tabs
 * Description: A curated laboratory of native WordPress Tabs compositions using SystemStrap styles, including Classic, Vertical, System List, navigation treatments, panel surfaces, and realistic content examples.
 * Categories: systemstrap, systemstrap-labs
 * Keywords: tabs, lab, components, navigation, panels, vertical, list
 * Viewport Width: 1200
 * Inserter: yes
 */
?>

<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group">
    <!-- wp:heading {"level":1} -->
    <h1 class="wp-block-heading"><?php esc_html_e( 'Tabs Lab', 'systemstrap' ); ?></h1><!-- /wp:heading -->
    <!-- wp:paragraph -->
    <p><?php esc_html_e( 'Native WordPress Tabs composed with SystemStrap styles. Each example sits inside a plain Group so it can be selected, copied, remixed, and reused.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group">
        <!-- wp:heading {"level":2} -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Classic Documentation Tabs', 'systemstrap' ); ?></h2><!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'A familiar horizontal interface for documentation, product details, onboarding, and compact reference content.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
        <!-- wp:tabs {"activeTabIndex":0,"className":"is-style-system-classic"} -->
        <div class="wp-block-tabs is-style-system-classic">
            <!-- wp:tab-list -->
            <div role="tablist" class="wp-block-tab-list"><button type="button" role="tab"><?php esc_html_e( 'Overview', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Installation', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Configuration', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Resources', 'systemstrap' ); ?></button></div>
            <!-- /wp:tab-list -->
            <!-- wp:tab-panels {"className":"is-style-system-panel"} -->
            <div class="wp-block-tab-panels is-style-system-panel">
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Overview', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel">
                    <!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Build with the blocks you already know.', 'systemstrap' ); ?></h3><!-- /wp:heading -->
                    <!-- wp:paragraph -->
                    <p><?php esc_html_e( 'SystemStrap extends native WordPress blocks with coordinated styles, surfaces, spacing, and interaction states. Tabs remain Core blocks while the theme provides presentation choices that fit the rest of the system.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                    <!-- wp:list -->
                    <ul class="wp-block-list">
                        <li><?php esc_html_e( 'Native WordPress behavior', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Composable SystemStrap styles', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Editor-authored colors, borders, and radius', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Responsive layouts without custom runtime behavior', 'systemstrap' ); ?></li>
                    </ul><!-- /wp:list -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Installation', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel">
                    <!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Start with a normal Tabs block.', 'systemstrap' ); ?></h3><!-- /wp:heading -->
                    <!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Insert Core Tabs, add the labels you need, and write ordinary block content inside each panel. SystemStrap styles stay optional, so the content remains portable.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                    <!-- wp:list {"ordered":true} -->
                    <ol class="wp-block-list">
                        <li><?php esc_html_e( 'Insert Tabs.', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Add or remove tabs.', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Select a parent composition.', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Optionally style the Tab List and Tab Panels.', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Author the content normally.', 'systemstrap' ); ?></li>
                    </ol><!-- /wp:list -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Configuration', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel">
                    <!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Compose the presentation.', 'systemstrap' ); ?></h3><!-- /wp:heading -->
                    <!-- wp:paragraph -->
                    <p><?php esc_html_e( 'The parent Tabs block controls composition. The Tab List can adopt System Nav Button or System Nav Gen where supported, while Tab Panels can independently use System Panel or System Flat Panel.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                    <!-- wp:quote -->
                    <blockquote class="wp-block-quote"><!-- wp:paragraph -->
                        <p><?php esc_html_e( 'Core owns behavior. SystemStrap owns presentation. The editor owns author intent.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                    </blockquote><!-- /wp:quote -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Resources', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel">
                    <!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Keep useful content close.', 'systemstrap' ); ?></h3><!-- /wp:heading -->
                    <!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Tabs work well for reference material that belongs together but does not need to occupy the page at the same time.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                    <!-- wp:buttons -->
                    <div class="wp-block-buttons"><!-- wp:button -->
                        <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Open the Site Editor', 'systemstrap' ); ?></a></div><!-- /wp:button --><!-- wp:button {"className":"is-style-outline"} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Browse Components', 'systemstrap' ); ?></a></div><!-- /wp:button -->
                    </div><!-- /wp:buttons -->
                </section><!-- /wp:tab-panel -->
            </div><!-- /wp:tab-panels -->
        </div><!-- /wp:tabs -->
    </div><!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group">
        <!-- wp:heading {"level":2} -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Classic Button Navigation', 'systemstrap' ); ?></h2><!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'A compact control rail paired with an independent pane for feature switchers, compact dashboards, and product views.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
        <!-- wp:tabs {"activeTabIndex":1,"className":"is-style-system-classic"} -->
        <div class="wp-block-tabs is-style-system-classic">
            <!-- wp:tab-list {"className":"is-style-system-nav-button"} -->
            <div role="tablist" class="wp-block-tab-list is-style-system-nav-button"><button type="button" role="tab"><?php esc_html_e( 'Summary', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Features', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Workflow', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Next Steps', 'systemstrap' ); ?></button></div><!-- /wp:tab-list -->
            <!-- wp:tab-panels {"className":"is-style-system-flat-panel"} -->
            <div class="wp-block-tab-panels is-style-system-flat-panel">
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Summary', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'One component, several presentations.', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'The same Core content can move between Default, Classic, Vertical, and List compositions without changing the underlying behavior.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Features', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:columns -->
                    <div class="wp-block-columns"><!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                            <h4 class="wp-block-heading"><?php esc_html_e( 'Presentation', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:list -->
                            <ul class="wp-block-list">
                                <li><?php esc_html_e( 'Button navigation', 'systemstrap' ); ?></li>
                                <li><?php esc_html_e( 'Context navigation', 'systemstrap' ); ?></li>
                                <li><?php esc_html_e( 'Panel surfaces', 'systemstrap' ); ?></li>
                                <li><?php esc_html_e( 'Theme-aware states', 'systemstrap' ); ?></li>
                            </ul><!-- /wp:list -->
                        </div><!-- /wp:column --><!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                            <h4 class="wp-block-heading"><?php esc_html_e( 'Author control', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:list -->
                            <ul class="wp-block-list">
                                <li><?php esc_html_e( 'Text and background colors', 'systemstrap' ); ?></li>
                                <li><?php esc_html_e( 'Border color and width', 'systemstrap' ); ?></li>
                                <li><?php esc_html_e( 'Radius', 'systemstrap' ); ?></li>
                                <li><?php esc_html_e( 'Nested native blocks', 'systemstrap' ); ?></li>
                            </ul><!-- /wp:list -->
                        </div><!-- /wp:column -->
                    </div><!-- /wp:columns -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Workflow', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Choose the parent composition first, add a navigation personality only when it helps, then decide whether the pane needs a surface. Each layer has one clear job.', 'systemstrap' ); ?></p><!-- /wp:paragraph --><!-- wp:separator -->
                    <hr class="wp-block-separator has-alpha-channel-opacity" /><!-- /wp:separator --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'This avoids all-or-nothing presets and keeps the component useful across editorial pages, documentation, interfaces, and application-style layouts.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Next Steps', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Copy this Group, replace the labels, and drop your own blocks into each pane.', 'systemstrap' ); ?></p><!-- /wp:paragraph --><!-- wp:buttons -->
                    <div class="wp-block-buttons"><!-- wp:button -->
                        <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Start Building', 'systemstrap' ); ?></a></div><!-- /wp:button -->
                    </div><!-- /wp:buttons -->
                </section><!-- /wp:tab-panel -->
            </div><!-- /wp:tab-panels -->
        </div><!-- /wp:tabs -->
    </div><!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group">
        <!-- wp:heading {"level":2} -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Vertical Account Settings', 'systemstrap' ); ?></h2><!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'A joined vertical interface for settings, account management, documentation sections, or workflows with substantial content.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
        <!-- wp:tabs {"activeTabIndex":0,"className":"is-style-system-vertical"} -->
        <div class="wp-block-tabs is-style-system-vertical">
            <!-- wp:tab-list -->
            <div role="tablist" class="wp-block-tab-list"><button type="button" role="tab"><?php esc_html_e( 'Profile', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Notifications', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Privacy', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Integrations', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Advanced Settings', 'systemstrap' ); ?></button></div><!-- /wp:tab-list -->
            <!-- wp:tab-panels {"className":"is-style-system-panel"} -->
            <div class="wp-block-tab-panels is-style-system-panel">
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Profile', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Profile settings', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Keep the information people see about you up to date. This pane uses normal blocks to stand in for controls that a real plugin or application could place here.', 'systemstrap' ); ?></p><!-- /wp:paragraph --><!-- wp:list -->
                    <ul class="wp-block-list">
                        <li><?php esc_html_e( 'Display name and biography', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Profile visibility', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Public links and contact details', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Avatar and presentation preferences', 'systemstrap' ); ?></li>
                    </ul><!-- /wp:list --><!-- wp:buttons -->
                    <div class="wp-block-buttons"><!-- wp:button -->
                        <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Save Profile', 'systemstrap' ); ?></a></div><!-- /wp:button -->
                    </div><!-- /wp:buttons -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Notifications', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Notification preferences', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Group related controls together without forcing the entire settings experience into one long page.', 'systemstrap' ); ?></p><!-- /wp:paragraph --><!-- wp:list -->
                    <ul class="wp-block-list">
                        <li><?php esc_html_e( 'Account activity', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Replies and mentions', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Project updates', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Weekly summaries', 'systemstrap' ); ?></li>
                    </ul><!-- /wp:list -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Privacy', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Privacy and visibility', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Substantial pane content grows naturally while the navigation remains compact. That makes Vertical useful for real settings and documentation instead of tiny demo copy.', 'systemstrap' ); ?></p><!-- /wp:paragraph --><!-- wp:quote -->
                    <blockquote class="wp-block-quote"><!-- wp:paragraph -->
                        <p><?php esc_html_e( 'Good settings screens make choices understandable before they make them configurable.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                    </blockquote><!-- /wp:quote -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Integrations', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Connected services', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:columns -->
                    <div class="wp-block-columns"><!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                            <h4 class="wp-block-heading"><?php esc_html_e( 'Publishing', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:paragraph -->
                            <p><?php esc_html_e( 'Connect tools that extend the publishing workflow.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                        </div><!-- /wp:column --><!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                            <h4 class="wp-block-heading"><?php esc_html_e( 'Analytics', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:paragraph -->
                            <p><?php esc_html_e( 'Keep reporting and measurement tools organized in the same interface.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                        </div><!-- /wp:column -->
                    </div><!-- /wp:columns -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Advanced Settings', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Advanced settings', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Reserve advanced controls for experienced users while keeping them in the same component. Long labels wrap naturally and the layout stacks when horizontal space becomes limited.', 'systemstrap' ); ?></p><!-- /wp:paragraph --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'The pane remains an ordinary block container, so documentation, warnings, helper content, lists, buttons, and plugin-provided blocks can live here without a special template.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                </section><!-- /wp:tab-panel -->
            </div><!-- /wp:tab-panels -->
        </div><!-- /wp:tabs -->
    </div><!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group">
        <!-- wp:heading {"level":2} -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Project Dashboard List', 'systemstrap' ); ?></h2><!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'System List turns Tabs into dashboard-style navigation beside an independent content pane.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
        <!-- wp:tabs {"activeTabIndex":0,"className":"is-style-system-list"} -->
        <div class="wp-block-tabs is-style-system-list">
            <!-- wp:tab-list -->
            <div role="tablist" class="wp-block-tab-list"><button type="button" role="tab"><?php esc_html_e( 'Overview', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Activity', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Tasks', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Files', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Settings', 'systemstrap' ); ?></button></div><!-- /wp:tab-list -->
            <!-- wp:tab-panels {"className":"is-style-system-panel"} -->
            <div class="wp-block-tab-panels is-style-system-panel">
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Overview', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Project Phoenix', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'A compact dashboard can keep related project information in one place without turning every view into a separate page.', 'systemstrap' ); ?></p><!-- /wp:paragraph --><!-- wp:columns -->
                    <div class="wp-block-columns"><!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                            <h4 class="wp-block-heading"><?php esc_html_e( 'Status', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:paragraph -->
                            <p><?php esc_html_e( 'On track', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                        </div><!-- /wp:column --><!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                            <h4 class="wp-block-heading"><?php esc_html_e( 'Milestone', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:paragraph -->
                            <p><?php esc_html_e( 'Interface review', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                        </div><!-- /wp:column --><!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                            <h4 class="wp-block-heading"><?php esc_html_e( 'Owner', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:paragraph -->
                            <p><?php esc_html_e( 'Design Systems', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                        </div><!-- /wp:column -->
                    </div><!-- /wp:columns -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Activity', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Recent activity', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:list -->
                    <ul class="wp-block-list">
                        <li><?php esc_html_e( 'Navigation review completed.', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Responsive state tests approved.', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Documentation updated.', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Accessibility checks queued.', 'systemstrap' ); ?></li>
                    </ul><!-- /wp:list -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Tasks', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Open tasks', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:list -->
                    <ul class="wp-block-list">
                        <li><?php esc_html_e( 'Finalize content examples.', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Review mobile layouts.', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Prepare release screenshots.', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Package the final build.', 'systemstrap' ); ?></li>
                    </ul><!-- /wp:list -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Files', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Project files', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Use ordinary WordPress blocks, media, downloads, or plugin-provided file interfaces inside the pane.', 'systemstrap' ); ?></p><!-- /wp:paragraph --><!-- wp:buttons -->
                    <div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'View Files', 'systemstrap' ); ?></a></div><!-- /wp:button -->
                    </div><!-- /wp:buttons -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Settings', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Project settings', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'The List composition stays visually independent from the pane, making it useful for management screens and application-style layouts.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                </section><!-- /wp:tab-panel -->
            </div><!-- /wp:tab-panels -->
        </div><!-- /wp:tabs -->
    </div><!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group">
        <!-- wp:heading {"level":2} -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Flat Resource Library', 'systemstrap' ); ?></h2><!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'The same dashboard geometry with flatter surfaces for layouts that need less visual elevation.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
        <!-- wp:tabs {"activeTabIndex":1,"className":"is-style-system-flat-list"} -->
        <div class="wp-block-tabs is-style-system-flat-list">
            <!-- wp:tab-list -->
            <div role="tablist" class="wp-block-tab-list"><button type="button" role="tab"><?php esc_html_e( 'Guides', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Examples', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Reference', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Downloads', 'systemstrap' ); ?></button></div><!-- /wp:tab-list -->
            <!-- wp:tab-panels {"className":"is-style-system-flat-panel"} -->
            <div class="wp-block-tab-panels is-style-system-flat-panel">
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Guides', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Guides', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Use this area for tutorials, onboarding material, or grouped documentation.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Examples', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Examples that start useful.', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'A Lab should not stop at proving that a style exists. It should show enough real content that someone can immediately imagine using the component.', 'systemstrap' ); ?></p><!-- /wp:paragraph --><!-- wp:quote -->
                    <blockquote class="wp-block-quote"><!-- wp:paragraph -->
                        <p><?php esc_html_e( 'Insert it, inspect it, remix it, or copy the part you need.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                    </blockquote><!-- /wp:quote --><!-- wp:buttons -->
                    <div class="wp-block-buttons"><!-- wp:button -->
                        <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Explore Examples', 'systemstrap' ); ?></a></div><!-- /wp:button -->
                    </div><!-- /wp:buttons -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Reference', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Reference material', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:list -->
                    <ul class="wp-block-list">
                        <li><?php esc_html_e( 'Style ownership', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Responsive behavior', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Authored color support', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Accessibility and keyboard behavior', 'systemstrap' ); ?></li>
                    </ul><!-- /wp:list -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Downloads', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Downloads', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Place downloadable resources, package links, or other native blocks here as the project requires.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                </section><!-- /wp:tab-panel -->
            </div><!-- /wp:tab-panels -->
        </div><!-- /wp:tabs -->
    </div><!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group">
        <!-- wp:heading {"level":2} -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'System Panel Showcase', 'systemstrap' ); ?></h2><!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'An outer System Panel can hold the entire Tabs composition while the navigation and pane retain independent presentation choices.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
        <!-- wp:tabs {"activeTabIndex":2,"className":"is-style-system-panel"} -->
        <div class="wp-block-tabs is-style-system-panel">
            <!-- wp:tab-list {"className":"is-style-system-nav-button"} -->
            <div role="tablist" class="wp-block-tab-list is-style-system-nav-button"><button type="button" role="tab"><?php esc_html_e( 'Design', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Build', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Review', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Ship', 'systemstrap' ); ?></button></div><!-- /wp:tab-list -->
            <!-- wp:tab-panels {"className":"is-style-system-flat-panel"} -->
            <div class="wp-block-tab-panels is-style-system-flat-panel">
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Design', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Design with system primitives.', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Start with layout, typography, color, spacing, and reusable component styles instead of rebuilding the visual language for every page.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Build', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Build with native blocks.', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:columns -->
                    <div class="wp-block-columns"><!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:paragraph -->
                            <p><?php echo wp_kses_post( __( '<strong>Compose.</strong> Combine familiar blocks into useful interfaces.', 'systemstrap' ) ); ?></p><!-- /wp:paragraph -->
                        </div><!-- /wp:column --><!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:paragraph -->
                            <p><?php echo wp_kses_post( __( '<strong>Style.</strong> Apply SystemStrap variations only where they improve the presentation.', 'systemstrap' ) ); ?></p><!-- /wp:paragraph -->
                        </div><!-- /wp:column -->
                    </div><!-- /wp:columns -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Review', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Review the composition, not just the component.', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Stress the layout with real labels, long content, nested blocks, responsive widths, authored colors, and alternate theme variations.', 'systemstrap' ); ?></p><!-- /wp:paragraph --><!-- wp:list -->
                    <ul class="wp-block-list">
                        <li><?php esc_html_e( 'Check hover and selected states.', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Check responsive wrapping.', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Check pane ownership.', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Check authored values.', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Check dark and alternate color variations.', 'systemstrap' ); ?></li>
                    </ul><!-- /wp:list -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Ship', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Ship the system.', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Once the component survives the Lab, the same blocks can move into real patterns and pages with confidence.', 'systemstrap' ); ?></p><!-- /wp:paragraph --><!-- wp:buttons -->
                    <div class="wp-block-buttons"><!-- wp:button -->
                        <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Build Something', 'systemstrap' ); ?></a></div><!-- /wp:button -->
                    </div><!-- /wp:buttons -->
                </section><!-- /wp:tab-panel -->
            </div><!-- /wp:tab-panels -->
        </div><!-- /wp:tabs -->
    </div><!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group">
        <!-- wp:heading {"level":2} -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Classic Context Navigation', 'systemstrap' ); ?></h2><!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'A lighter horizontal treatment for related content that should feel more like local navigation than a row of controls.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->

        <!-- wp:tabs {"activeTabIndex":1,"className":"is-style-system-classic"} -->
        <div class="wp-block-tabs is-style-system-classic">
            <!-- wp:tab-list {"className":"is-style-system-nav-gen"} -->
            <div role="tablist" class="wp-block-tab-list is-style-system-nav-gen"><button type="button" role="tab"><?php esc_html_e( 'Overview', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Highlights', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Roadmap', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Release Notes', 'systemstrap' ); ?></button></div><!-- /wp:tab-list -->
            <!-- wp:tab-panels {"className":"is-style-system-flat-panel"} -->
            <div class="wp-block-tab-panels is-style-system-flat-panel">
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Overview', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'A compact secondary navigation.', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'System Nav Gen keeps the tab list visually quiet while still giving hover and selected states enough weight to orient the reader.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Highlights', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Highlights', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:list -->
                    <ul class="wp-block-list">
                        <li><?php esc_html_e( 'Compact local navigation', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Flat contextual states', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Independent pane surface', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Responsive wrapping', 'systemstrap' ); ?></li>
                    </ul><!-- /wp:list -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Roadmap', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Roadmap', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Use this format for product areas, documentation subsections, project phases, or other content where the navigation should stay compact.', 'systemstrap' ); ?></p><!-- /wp:paragraph --><!-- wp:buttons -->
                    <div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'View Roadmap', 'systemstrap' ); ?></a></div><!-- /wp:button -->
                    </div><!-- /wp:buttons -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Release Notes', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Release notes', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Keep recent changes grouped with the feature they describe instead of sending the reader to a separate page for every update.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                </section><!-- /wp:tab-panel -->
            </div><!-- /wp:tab-panels -->
        </div><!-- /wp:tabs -->
    </div><!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group">
        <!-- wp:heading {"level":2} -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Vertical Button Workspace', 'systemstrap' ); ?></h2><!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'A stronger vertical control rail for workflows where the navigation should feel actionable while the pane remains an independent surface.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->

        <!-- wp:tabs {"activeTabIndex":0,"className":"is-style-system-vertical"} -->
        <div class="wp-block-tabs is-style-system-vertical">
            <!-- wp:tab-list {"className":"is-style-system-nav-button"} -->
            <div role="tablist" class="wp-block-tab-list is-style-system-nav-button"><button type="button" role="tab"><?php esc_html_e( 'Workspace', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Content', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Appearance', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Publishing', 'systemstrap' ); ?></button></div><!-- /wp:tab-list -->
            <!-- wp:tab-panels {"className":"is-style-system-panel"} -->
            <div class="wp-block-tab-panels is-style-system-panel">
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Workspace', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Workspace overview', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Use a Button Nav rail when each section represents a clear mode or task. The rail stays compact while the content pane can grow as large as necessary.', 'systemstrap' ); ?></p><!-- /wp:paragraph --><!-- wp:columns -->
                    <div class="wp-block-columns"><!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                            <h4 class="wp-block-heading"><?php esc_html_e( 'Current mode', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:paragraph -->
                            <p><?php esc_html_e( 'Editorial workspace', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                        </div><!-- /wp:column --><!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                            <h4 class="wp-block-heading"><?php esc_html_e( 'Status', 'systemstrap' ); ?></h4><!-- /wp:heading --><!-- wp:paragraph -->
                            <p><?php esc_html_e( 'Ready to publish', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                        </div><!-- /wp:column -->
                    </div><!-- /wp:columns -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Content', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Content controls', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:list -->
                    <ul class="wp-block-list">
                        <li><?php esc_html_e( 'Editorial structure', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Reusable sections', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Content visibility', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Review workflow', 'systemstrap' ); ?></li>
                    </ul><!-- /wp:list -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Appearance', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Appearance', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Theme styles, authored colors, borders, and radius can all remain normal editor choices while the Tabs composition stays intact.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Publishing', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Publishing', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Finish the workflow with ordinary native controls and supporting content.', 'systemstrap' ); ?></p><!-- /wp:paragraph --><!-- wp:buttons -->
                    <div class="wp-block-buttons"><!-- wp:button -->
                        <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Review and Publish', 'systemstrap' ); ?></a></div><!-- /wp:button -->
                    </div><!-- /wp:buttons -->
                </section><!-- /wp:tab-panel -->
            </div><!-- /wp:tab-panels -->
        </div><!-- /wp:tabs -->
    </div><!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group">
        <!-- wp:heading {"level":2} -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Flat Panel Knowledge Base', 'systemstrap' ); ?></h2><!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'An outer flat shell with contextual navigation and an enhanced inner pane demonstrates that the Tabs container and Tab Panels can carry different surface roles.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->

        <!-- wp:tabs {"activeTabIndex":2,"className":"is-style-system-flat-panel"} -->
        <div class="wp-block-tabs is-style-system-flat-panel">
            <!-- wp:tab-list {"className":"is-style-system-nav-gen"} -->
            <div role="tablist" class="wp-block-tab-list is-style-system-nav-gen"><button type="button" role="tab"><?php esc_html_e( 'Start Here', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Concepts', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Recipes', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Troubleshooting', 'systemstrap' ); ?></button></div><!-- /wp:tab-list -->
            <!-- wp:tab-panels {"className":"is-style-system-panel"} -->
            <div class="wp-block-tab-panels is-style-system-panel">
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Start Here', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Start with the system, not the workaround.', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Use the native block first, then add SystemStrap styles only where they clarify hierarchy or interaction.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Concepts', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Core concepts', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:list -->
                    <ul class="wp-block-list">
                        <li><?php esc_html_e( 'Composition belongs to the parent.', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Navigation personality belongs to the Tab List.', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Pane surface belongs to Tab Panels.', 'systemstrap' ); ?></li>
                        <li><?php esc_html_e( 'Behavior remains native to WordPress.', 'systemstrap' ); ?></li>
                    </ul><!-- /wp:list -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Recipes', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Useful recipes', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Combine the same blocks differently for documentation, account screens, project dashboards, reference libraries, feature explorers, and compact application interfaces.', 'systemstrap' ); ?></p><!-- /wp:paragraph --><!-- wp:quote -->
                    <blockquote class="wp-block-quote"><!-- wp:paragraph -->
                        <p><?php esc_html_e( 'The goal is not more presets. The goal is more useful combinations.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                    </blockquote><!-- /wp:quote -->
                </section><!-- /wp:tab-panel -->
                <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Troubleshooting', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Troubleshooting', 'systemstrap' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'When a composition feels wrong, inspect ownership first: parent layout, Tab List presentation, pane surface, then authored block values.', 'systemstrap' ); ?></p><!-- /wp:paragraph -->
                </section><!-- /wp:tab-panel -->
            </div><!-- /wp:tab-panels -->
        </div><!-- /wp:tabs -->
    </div><!-- /wp:group -->

</div><!-- /wp:group -->