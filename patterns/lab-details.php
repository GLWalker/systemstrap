<?php

/**
 * Title: Details Lab
 * Slug: systemstrap/lab-details
 * Categories: systemstrap, systemstrap-labs
 * Description: A comprehensive SystemStrap Details and Accordion laboratory demonstrating native Details blocks, System and Flat styles, joined accordion geometry, Panel composition, nested content, Equal Heights, semantic states, and application-style disclosure interfaces.
 * Keywords: details, accordion, disclosure, faq, panel, equal heights, nested content, systemstrap, pattern lab
 * Viewport Width: 1200
 * Inserter: yes
 */

?>
<!-- wp:group {"metadata":{"categories":["systemstrap-labs"],"patternName":"systemstrap/lab-details","name":"Details Lab"},"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull"><!-- wp:heading {"level":1} -->
    <h1 class="wp-block-heading"><?php esc_html_e( 'Details / Accordion Lab', 'systemstrap' ); ?></h1>
    <!-- /wp:heading -->

    <!-- wp:paragraph -->
    <p><?php esc_html_e( 'Native WordPress Details blocks pushed through SystemStrap structure, joining, semantic paint, nested content, and real interface composition.', 'systemstrap' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:tabs {"className":"is-style-system-vertical"} -->
    <div class="wp-block-tabs is-style-system-vertical"><!-- wp:tab-list {"className":"is-style-default"} -->
        <div role="tablist" class="wp-block-tab-list is-style-default"><button type="button" role="tab"><?php esc_html_e( 'Details', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Styles', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Joining', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Panels', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Content', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Behavior', 'systemstrap' ); ?></button></div>
        <!-- /wp:tab-list -->

        <!-- wp:tab-panels {"className":"is-style-system-panel"} -->
        <div class="wp-block-tab-panels is-style-system-panel"><!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Details', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Native Disclosure First', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'Core owns disclosure behavior and open state. SystemStrap owns presentation, geometry, joins, color, and composition.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Styles', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'System and Flat Details', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'System Details carries the stronger surfaced treatment. System Flat Details keeps the same structural contract with quieter paint.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Joining', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Joined Accordion Geometry', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'Direct sibling Details can join as one accordion. Nested or indirect Details must retain their own shell and must not be falsely joined through editor wrappers.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Panels', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Panel Ownership', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'A Panel can own a disclosure stack, and Details can reveal nested Panels. Direct ownership decides borders, radii, and joins.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Content', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Native Content Inside', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'Lists, Buttons, Groups, Panels, and other native blocks remain ordinary content inside the revealed region.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Behavior', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Open, Closed, and Nested States', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'Test authored-open state, long summaries, multiple open items, nested Details, focus states, and responsive stacking without replacing native behavior.', 'systemstrap' ); ?></p>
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

        <!-- wp:details -->
        <details class="wp-block-details">
            <summary><?php esc_html_e( 'What does SystemStrap change here?', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
            <p><?php esc_html_e( 'Presentation only. Native Details behavior stays native.', 'systemstrap' ); ?></p>
            <!-- /wp:paragraph -->
        </details>
        <!-- /wp:details -->

        <!-- wp:details {"showContent":true} -->
        <details class="wp-block-details" open>
            <summary><?php esc_html_e( 'This one starts open', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
            <p><?php esc_html_e( 'Authored open state should survive editor reloads, frontend render, and theme variation changes.', 'systemstrap' ); ?></p>
            <!-- /wp:paragraph -->
        </details>
        <!-- /wp:details -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'The Basic Pair', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:columns {"className":"is-style-default"} -->
        <div class="wp-block-columns is-style-default"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-panel-header"><!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'System Details', 'systemstrap' ); ?></h4>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:details {"className":"is-style-system-details"} -->
                    <details class="wp-block-details is-style-system-details">
                        <summary><?php esc_html_e( 'Stronger surfaced treatment', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
                        <p><?php esc_html_e( 'Use this when disclosure should read as a substantial interface element.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </details>
                    <!-- /wp:details -->

                    <!-- wp:details {"showContent":true,"className":"is-style-system-details"} -->
                    <details class="wp-block-details is-style-system-details" open>
                        <summary><?php esc_html_e( 'Open state', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
                        <p><?php esc_html_e( 'The revealed content remains part of the same owned shell.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </details>
                    <!-- /wp:details -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-panel-header"><!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'System Flat Details', 'systemstrap' ); ?></h4>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:details {"className":"is-style-system-flat-details"} -->
                    <details class="wp-block-details is-style-system-flat-details">
                        <summary><?php esc_html_e( 'Quieter disclosure treatment', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
                        <p><?php esc_html_e( 'Useful for documentation, settings, and content-heavy interfaces.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </details>
                    <!-- /wp:details -->

                    <!-- wp:details {"showContent":true,"className":"is-style-system-flat-details"} -->
                    <details class="wp-block-details is-style-system-flat-details" open>
                        <summary><?php esc_html_e( 'Open state', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
                        <p><?php esc_html_e( 'Same disclosure contract, flatter presentation.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </details>
                    <!-- /wp:details -->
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'Joined Accordion Stack', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'Direct sibling Details should read as one joined accordion with only the outer corners exposed.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"default"}} -->
        <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:details {"className":"is-style-system-details"} -->
            <details class="wp-block-details is-style-system-details">
                <summary><?php esc_html_e( 'Account profile', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
                <p><?php esc_html_e( 'Name, avatar, biography, contact details, and public profile settings.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </details>
            <!-- /wp:details -->

            <!-- wp:details {"showContent":true,"className":"is-style-system-details"} -->
            <details class="wp-block-details is-style-system-details" open>
                <summary><?php esc_html_e( 'Notification preferences', 'systemstrap' ); ?></summary><!-- wp:list {"style":{"spacing":{"margin":{"right":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
                <ul style="margin-right:var(--wp--preset--spacing--40);margin-left:var(--wp--preset--spacing--40)" class="wp-block-list"><!-- wp:list-item -->
                    <li><?php esc_html_e( 'Account activity', 'systemstrap' ); ?></li>
                    <!-- /wp:list-item -->

                    <!-- wp:list-item -->
                    <li><?php esc_html_e( 'Replies and mentions', 'systemstrap' ); ?></li>
                    <!-- /wp:list-item -->

                    <!-- wp:list-item -->
                    <li><?php esc_html_e( 'Project updates', 'systemstrap' ); ?></li>
                    <!-- /wp:list-item -->
                </ul>
                <!-- /wp:list -->
            </details>
            <!-- /wp:details -->

            <!-- wp:details {"className":"is-style-system-details"} -->
            <details class="wp-block-details is-style-system-details">
                <summary><?php esc_html_e( 'Privacy and visibility', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
                <p><?php esc_html_e( 'Control discovery, activity visibility, and contact permissions.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </details>
            <!-- /wp:details -->

            <!-- wp:details {"className":"is-style-system-details"} -->
            <details class="wp-block-details is-style-system-details">
                <summary><?php esc_html_e( 'Advanced settings', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
                <p><?php esc_html_e( 'Export data, disconnect integrations, and manage destructive actions.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </details>
            <!-- /wp:details -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Direct vs Nested Geometry', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'This is the permanent regression fixture for editor-wrapper false joins. Only true direct children should participate in the direct Panel-to-Details geometry contract.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:details {"className":"is-style-system-flat-details"} -->
                    <details class="wp-block-details is-style-system-flat-details">
                        <summary><?php esc_html_e( 'Direct child', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
                        <p><?php esc_html_e( 'This may participate in direct Panel-to-Details joining.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </details>
                    <!-- /wp:details -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:group {"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group"><!-- wp:details {"className":"is-style-system-flat-details"} -->
                        <details class="wp-block-details is-style-system-flat-details">
                            <summary><?php esc_html_e( 'Nested through Group', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
                            <p><?php esc_html_e( 'This must retain its own border and radius.', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </details>
                        <!-- /wp:details -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:columns -->
                    <div class="wp-block-columns"><!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:details {"className":"is-style-system-flat-details"} -->
                            <details class="wp-block-details is-style-system-flat-details">
                                <summary><?php esc_html_e( 'Nested through Column', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
                                <p><?php esc_html_e( 'This is the exact geometry that previously exposed editor-only false joining.', 'systemstrap' ); ?></p>
                                <!-- /wp:paragraph -->
                            </details>
                            <!-- /wp:details -->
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
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Semantic Disclosure', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:details {"showContent":true,"className":"is-style-system-details","backgroundColor":"success"} -->
                <details class="wp-block-details is-style-system-details has-success-background-color has-background" open>
                    <summary><?php esc_html_e( 'Success — deployment complete', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'The release is live and all checks passed.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </details>
                <!-- /wp:details -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:details {"showContent":true,"className":"is-style-system-details","backgroundColor":"info"} -->
                <details class="wp-block-details is-style-system-details has-info-background-color has-background" open>
                    <summary><?php esc_html_e( 'Info — review available', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'New diagnostic information is ready.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </details>
                <!-- /wp:details -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:details {"showContent":true,"className":"is-style-system-details","backgroundColor":"warning"} -->
                <details class="wp-block-details is-style-system-details has-warning-background-color has-background" open>
                    <summary><?php esc_html_e( 'Warning — attention needed', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'One dependency should be reviewed.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </details>
                <!-- /wp:details -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:details {"showContent":true,"className":"is-style-system-details","backgroundColor":"danger"} -->
                <details class="wp-block-details is-style-system-details has-danger-background-color has-background" open>
                    <summary><?php esc_html_e( 'Danger — destructive action', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
                    <p><?php esc_html_e( 'This disclosure contains permanent actions.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </details>
                <!-- /wp:details -->
            </div>
            <!-- /wp:column -->
        </div>
        <!-- /wp:columns -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Long Summary Stress', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:details {"showContent":true,"className":"is-style-system-flat-details"} -->
        <details class="wp-block-details is-style-system-flat-details" open>
            <summary><?php esc_html_e( 'This is an intentionally long disclosure summary intended to test wrapping, indicator alignment, multiple lines, responsive widths, and the relationship between summary text and the revealed region beneath it', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
            <p><?php esc_html_e( 'Long labels are normal in documentation, legal text, settings, and workflow interfaces.', 'systemstrap' ); ?></p>
            <!-- /wp:paragraph -->
        </details>
        <!-- /wp:details -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Details Containing Panels', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:details {"showContent":true,"className":"is-style-system-details"} -->
        <details class="wp-block-details is-style-system-details" open>
            <summary><?php esc_html_e( 'Project deployment summary', 'systemstrap' ); ?></summary><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
            <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel-header has-secondary-bg-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Release candidate 1.0.58', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->
                </div>
                <!-- /wp:group -->

                <!-- wp:list {"className":"is-style-system-list"} -->
                <ul class="wp-block-list is-style-system-list"><!-- wp:list-item -->
                    <li><?php esc_html_e( 'Theme files packaged', 'systemstrap' ); ?></li>
                    <!-- /wp:list-item -->

                    <!-- wp:list-item -->
                    <li><?php esc_html_e( 'Pattern registry verified', 'systemstrap' ); ?></li>
                    <!-- /wp:list-item -->

                    <!-- wp:list-item -->
                    <li><?php esc_html_e( 'Variation contrast checked', 'systemstrap' ); ?></li>
                    <!-- /wp:list-item -->
                </ul>
                <!-- /wp:list -->

                <!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel-footer"><!-- wp:buttons -->
                    <div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"success"} -->
                        <div class="wp-block-button"><a class="wp-block-button__link has-success-background-color has-background wp-element-button"><?php esc_html_e( 'Deploy', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"className":"is-style-outline"} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Review Files', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </details>
        <!-- /wp:details -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Panels Containing Details', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
        <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-header"><!-- wp:heading {"level":4} -->
                <h4 class="wp-block-heading"><?php esc_html_e( 'Knowledge Base', 'systemstrap' ); ?></h4>
                <!-- /wp:heading -->
            </div>
            <!-- /wp:group -->

            <!-- wp:details {"className":"is-style-system-flat-details"} -->
            <details class="wp-block-details is-style-system-flat-details">
                <summary><?php esc_html_e( 'Getting started', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
                <p><?php esc_html_e( 'Installation, configuration, and first-run guidance.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </details>
            <!-- /wp:details -->

            <!-- wp:details {"className":"is-style-system-flat-details"} -->
            <details class="wp-block-details is-style-system-flat-details">
                <summary><?php esc_html_e( 'Theme variations', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
                <p><?php esc_html_e( 'How palette changes affect authored surfaces and component contracts.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </details>
            <!-- /wp:details -->

            <!-- wp:details {"className":"is-style-system-flat-details"} -->
            <details class="wp-block-details is-style-system-flat-details">
                <summary><?php esc_html_e( 'Plugin integration', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
                <p><?php esc_html_e( 'BuddyPress and WooCommerce keep behavior while SystemStrap owns presentation integration.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </details>
            <!-- /wp:details -->

            <!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-footer"><!-- wp:paragraph {"fontSize":"small"} -->
                <p class="has-small-font-size"><?php esc_html_e( 'Three documentation sections', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Nested Details', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:details {"showContent":true,"className":"is-style-system-details"} -->
        <details class="wp-block-details is-style-system-details" open>
            <summary><?php esc_html_e( 'Advanced configuration', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
            <p><?php esc_html_e( 'These settings reveal a second disclosure layer.', 'systemstrap' ); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:details {"className":"is-style-system-flat-details"} -->
            <details class="wp-block-details is-style-system-flat-details">
                <summary><?php esc_html_e( 'Performance options', 'systemstrap' ); ?></summary><!-- wp:list -->
                <ul class="wp-block-list"><!-- wp:list-item -->
                    <li><?php esc_html_e( 'Asset loading', 'systemstrap' ); ?></li>
                    <!-- /wp:list-item -->

                    <!-- wp:list-item -->
                    <li><?php esc_html_e( 'Cache behavior', 'systemstrap' ); ?></li>
                    <!-- /wp:list-item -->

                    <!-- wp:list-item -->
                    <li><?php esc_html_e( 'Responsive boundaries', 'systemstrap' ); ?></li>
                    <!-- /wp:list-item -->
                </ul>
                <!-- /wp:list -->
            </details>
            <!-- /wp:details -->

            <!-- wp:details {"className":"is-style-system-flat-details"} -->
            <details class="wp-block-details is-style-system-flat-details">
                <summary><?php esc_html_e( 'Developer options', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
                <p><?php esc_html_e( 'Extension points, helper classes, and documented contracts.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </details>
            <!-- /wp:details -->
        </details>
        <!-- /wp:details -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Equal Height Disclosure Cards', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Starter FAQ', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:details {"className":"is-style-system-flat-details"} -->
                    <details class="wp-block-details is-style-system-flat-details">
                        <summary><?php esc_html_e( 'Is setup required?', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
                        <p><?php esc_html_e( 'Only normal theme activation and content composition.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </details>
                    <!-- /wp:details -->

                    <!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php esc_html_e( '1 answer', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Developer FAQ', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:details {"className":"is-style-system-flat-details"} -->
                    <details class="wp-block-details is-style-system-flat-details">
                        <summary><?php esc_html_e( 'Can nested components keep their own geometry?', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
                        <p><?php esc_html_e( 'Yes. Nested surfaces own their shell when they are outside a documented direct-child join.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </details>
                    <!-- /wp:details -->

                    <!-- wp:details {"className":"is-style-system-flat-details"} -->
                    <details class="wp-block-details is-style-system-flat-details">
                        <summary><?php esc_html_e( 'Does editor wrapping change ownership?', 'systemstrap' ); ?></summary><!-- wp:paragraph -->
                        <p><?php esc_html_e( 'No. Transparent editor wrappers should not create false direct-child classification.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </details>
                    <!-- /wp:details -->

                    <!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php esc_html_e( '2 answers', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Operations FAQ', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:details {"className":"is-style-system-flat-details"} -->
                    <details class="wp-block-details is-style-system-flat-details">
                        <summary><?php esc_html_e( 'What should be tested before release?', 'systemstrap' ); ?></summary><!-- wp:list -->
                        <ul class="wp-block-list"><!-- wp:list-item -->
                            <li><?php esc_html_e( 'Theme variations', 'systemstrap' ); ?></li>
                            <!-- /wp:list-item -->

                            <!-- wp:list-item -->
                            <li><?php esc_html_e( 'Editor/frontend parity', 'systemstrap' ); ?></li>
                            <!-- /wp:list-item -->

                            <!-- wp:list-item -->
                            <li><?php esc_html_e( 'Responsive geometry', 'systemstrap' ); ?></li>
                            <!-- /wp:list-item -->
                        </ul>
                        <!-- /wp:list -->
                    </details>
                    <!-- /wp:details -->

                    <!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php esc_html_e( 'Release checklist', 'systemstrap' ); ?></p>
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'SystemStrap Control Room Accordion', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'The final stress composition treats Details as a real application primitive: operational state, runbooks, alerts, controls, and nested surfaces remain native disclosures.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
        <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-header"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
                <div class="wp-block-group"><!-- wp:group {"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>OPERATIONS // CONTROL ROOM</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"level":3} -->
                        <h3 class="wp-block-heading"><?php esc_html_e( 'Live System Runbook', 'systemstrap' ); ?></h3>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:paragraph {"className":"is-style-system-badge"} -->
                    <p class="is-style-system-badge"><strong><mark style="background-color:#009933" class="has-inline-color"><?php esc_html_e( 'Healthy', 'systemstrap' ); ?></mark></strong></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->

            <!-- wp:details {"showContent":true,"className":"is-style-system-badge is-style-system-details","style":{"typography":{"letterSpacing":"2px"}}} -->
            <details class="wp-block-details is-style-system-badge is-style-system-details" style="letter-spacing:2px" open>
                <summary><mark style="background-color:#0085BA" class="has-inline-color">01</mark><?php esc_html_e( '&nbsp; Runtime Status', 'systemstrap' ); ?></summary><!-- wp:group {"style":{"background":{"gradient":"var:preset|gradient|pattern-160"},"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"textColor":"contrast","layout":{"type":"constrained"}} -->
                <div class="wp-block-group has-contrast-color has-text-color has-link-color"><!-- wp:columns {"className":"is-style-equal-heights"} -->
                    <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"shadow":"var:preset|shadow|inset"},"backgroundColor":"base","layout":{"type":"constrained"}} -->
                            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background" style="box-shadow:var(--wp--preset--shadow--inset)"><!-- wp:paragraph {"fontSize":"small"} -->
                                <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>AVAILABILITY</strong>', 'systemstrap' ) ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:heading {"level":3} -->
                                <h3 class="wp-block-heading">99.98%</h3>
                                <!-- /wp:heading -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:column -->

                        <!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"shadow":"var:preset|shadow|inset","css":"box-shadow:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dshadow\u002d\u002dinset);"},"backgroundColor":"base","layout":{"type":"constrained"}} -->
                            <div class="wp-block-group is-style-system-flat-panel has-custom-css has-base-background-color has-background" style="box-shadow:var(--wp--preset--shadow--inset)"><!-- wp:paragraph {"fontSize":"small"} -->
                                <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>ACTIVE JOBS</strong>', 'systemstrap' ) ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:heading {"level":3} -->
                                <h3 class="wp-block-heading">12</h3>
                                <!-- /wp:heading -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:column -->

                        <!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"shadow":"var:preset|shadow|inset"},"backgroundColor":"base","layout":{"type":"constrained"}} -->
                            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background" style="box-shadow:var(--wp--preset--shadow--inset)"><!-- wp:paragraph {"fontSize":"small"} -->
                                <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>ALERTS</strong>', 'systemstrap' ) ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:heading {"level":3} -->
                                <h3 class="wp-block-heading">0</h3>
                                <!-- /wp:heading -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:column -->
                    </div>
                    <!-- /wp:columns -->
                </div>
                <!-- /wp:group -->
            </details>
            <!-- /wp:details -->

            <!-- wp:details {"className":"is-style-system-details is-style-system-badge","style":{"typography":{"letterSpacing":"2px"}}} -->
            <details class="wp-block-details is-style-system-details is-style-system-badge" style="letter-spacing:2px">
                <summary><mark style="background-color:#0085BA" class="has-inline-color">02</mark><?php esc_html_e( '&nbsp; Deployment runbook', 'systemstrap' ); ?></summary><!-- wp:group {"style":{"background":{"gradient":"var:preset|gradient|pattern-160"},"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"textColor":"contrast","layout":{"type":"constrained"}} -->
                <div class="wp-block-group has-contrast-color has-text-color has-link-color"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"shadow":"var:preset|shadow|inset"},"backgroundColor":"base","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background" style="box-shadow:var(--wp--preset--shadow--inset)"><!-- wp:list {"className":"is-style-system-list-flush"} -->
                        <ul class="wp-block-list is-style-system-list-flush"><!-- wp:list-item -->
                            <li><?php esc_html_e( 'Verify package checksum', 'systemstrap' ); ?></li>
                            <!-- /wp:list-item -->

                            <!-- wp:list-item -->
                            <li><?php esc_html_e( 'Confirm maintenance window', 'systemstrap' ); ?></li>
                            <!-- /wp:list-item -->

                            <!-- wp:list-item -->
                            <li><?php esc_html_e( 'Deploy candidate', 'systemstrap' ); ?></li>
                            <!-- /wp:list-item -->

                            <!-- wp:list-item -->
                            <li><?php esc_html_e( 'Run smoke tests', 'systemstrap' ); ?></li>
                            <!-- /wp:list-item -->
                        </ul>
                        <!-- /wp:list -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </details>
            <!-- /wp:details -->

            <!-- wp:details {"className":"is-style-system-details is-style-system-badge","style":{"typography":{"letterSpacing":"2px"}}} -->
            <details class="wp-block-details is-style-system-details is-style-system-badge" style="letter-spacing:2px">
                <summary><mark style="background-color:#0085BA" class="has-inline-color">03</mark><?php esc_html_e( '&nbsp; Incident controls', 'systemstrap' ); ?></summary><!-- wp:group {"style":{"background":{"gradient":"var:preset|gradient|pattern-160"},"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"textColor":"contrast","layout":{"type":"constrained"}} -->
                <div class="wp-block-group has-contrast-color has-text-color has-link-color"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"shadow":"var:preset|shadow|inset"},"backgroundColor":"base","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background" style="box-shadow:var(--wp--preset--shadow--inset)"><!-- wp:paragraph -->
                        <p><?php esc_html_e( 'Escalate only when the current issue requires operational intervention.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"}} -->
                        <div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"warning","textColor":"dark","style":{"elements":{"link":{"color":{"text":"var:preset|color|dark"}}}}} -->
                            <div class="wp-block-button"><a class="wp-block-button__link has-dark-color has-warning-background-color has-text-color has-background has-link-color wp-element-button"><?php esc_html_e( 'Maintenance Mode', 'systemstrap' ); ?></a></div>
                            <!-- /wp:button -->

                            <!-- wp:button {"backgroundColor":"danger","textColor":"light","style":{"elements":{"link":{"color":{"text":"var:preset|color|light"}}}}} -->
                            <div class="wp-block-button"><a class="wp-block-button__link has-light-color has-danger-background-color has-text-color has-background has-link-color wp-element-button"><?php esc_html_e( 'Rollback', 'systemstrap' ); ?></a></div>
                            <!-- /wp:button -->

                            <!-- wp:button {"className":"is-style-outline"} -->
                            <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Open Logs', 'systemstrap' ); ?></a></div>
                            <!-- /wp:button -->
                        </div>
                        <!-- /wp:buttons -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </details>
            <!-- /wp:details -->

            <!-- wp:details {"className":"is-style-system-details is-style-system-badge","style":{"typography":{"letterSpacing":"2px"}}} -->
            <details class="wp-block-details is-style-system-details is-style-system-badge" style="letter-spacing:2px">
                <summary><mark style="background-color:#0085BA" class="has-inline-color">04</mark><?php esc_html_e( '&nbsp; Post-release review', 'systemstrap' ); ?></summary><!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}},"background":{"gradient":"var:preset|gradient|pattern-160"}},"textColor":"contrast","layout":{"type":"constrained"}} -->
                <div class="wp-block-group has-contrast-color has-text-color has-link-color"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"shadow":"var:preset|shadow|inset"},"backgroundColor":"base","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background" style="box-shadow:var(--wp--preset--shadow--inset)"><!-- wp:paragraph -->
                        <p><?php esc_html_e( 'Capture regressions, confirm variation behavior, and promote proven compositions into reusable patterns.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </details>
            <!-- /wp:details -->

            <!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-footer"><!-- wp:paragraph {"fontSize":"small"} -->
                <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>Native behavior. SystemStrap presentation. Author-owned content.</strong>', 'systemstrap' ) ); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->