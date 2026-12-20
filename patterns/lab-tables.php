<?php

/**
 * Title: Table Lab
 * Slug: systemstrap/lab-tables
 * Categories: systemstrap, systemstrap-labs
 * Description: A comprehensive SystemStrap Table laboratory demonstrating native WordPress tables, registered Table styles, semantic color, Panel composition, comparison matrices, document-style treatments, and responsive data stress.
 * Keywords: table, tables, data, comparison, stripes, semantic, panel, responsive, systemstrap, pattern lab
 * Viewport Width: 1200
 * Inserter: yes
 */

?>

<!-- wp:group {"metadata":{"categories":["systemstrap-labs"],"patternName":"systemstrap/lab-tables","name":"Table Lab"},"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull"><!-- wp:heading {"level":1} -->
    <h1 class="wp-block-heading"><?php esc_html_e( 'Table Lab', 'systemstrap' ); ?></h1>
    <!-- /wp:heading -->

    <!-- wp:paragraph -->
    <p><?php esc_html_e( 'Native WordPress Tables pushed through SystemStrap structure, semantic state, Panel composition, comparison, and responsive stress.', 'systemstrap' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:tabs {"className":"is-style-system-vertical"} -->
    <div class="wp-block-tabs is-style-system-vertical"><!-- wp:tab-list {"className":"is-style-default"} -->
        <div role="tablist" class="wp-block-tab-list is-style-default"><button type="button" role="tab"><?php esc_html_e( 'Tables', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Styles', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Density', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Color', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Panels', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Responsive', 'systemstrap' ); ?></button></div>
        <!-- /wp:tab-list -->

        <!-- wp:tab-panels {"className":"is-style-system-panel"} -->
        <div class="wp-block-tab-panels is-style-system-panel"><!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Tables', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Native Table Foundation', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'Core owns table markup and editing. SystemStrap coordinates borders, surfaces, density, color, and composition.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Styles', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'System and Flat Treatments', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'Use stronger surfaced treatments for application data and flatter treatments for documentation and reference tables.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Density', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Compact to Roomy', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'Operational and editorial tables need different rhythm while preserving scanability and hierarchy.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Color', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Semantic Cells and Status', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'Semantic paint, inline status marks, and links can live inside cells without changing the native Table contract.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Panels', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Panel Composition', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'A Panel can own the application shell while the Table owns rows, headers, footers, and data.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Responsive', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Wide Data Must Survive Narrow Space', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'Long labels, many columns, numeric data, links, and actions should remain usable when the viewport narrows.', 'systemstrap' ); ?></p>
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

        <!-- wp:table {"hasFixedLayout":false} -->
        <figure class="wp-block-table">
            <table>
                <thead>
                    <tr>
                        <th><?php esc_html_e( 'Component', 'systemstrap' ); ?></th>
                        <th><?php esc_html_e( 'Owner', 'systemstrap' ); ?></th>
                        <th><?php esc_html_e( 'Status', 'systemstrap' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php esc_html_e( 'Table markup', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'WordPress Core', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Native', 'systemstrap' ); ?></td>
                    </tr>
                    <tr>
                        <td><?php esc_html_e( 'Presentation', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'SystemStrap', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Theme-owned', 'systemstrap' ); ?></td>
                    </tr>
                    <tr>
                        <td><?php esc_html_e( 'Content', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Author', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Portable', 'systemstrap' ); ?></td>
                    </tr>
                </tbody>
            </table>
        </figure>
        <!-- /wp:table -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Basic Table Pair', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'System Panel Table', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:table {"hasFixedLayout":false,"className":"is-style-system-panel"} -->
                    <figure class="wp-block-table is-style-system-panel">
                        <table>
                            <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Metric', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'Value', 'systemstrap' ); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php esc_html_e( 'Availability', 'systemstrap' ); ?></td>
                                    <td>99.98%</td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Active jobs', 'systemstrap' ); ?></td>
                                    <td>12</td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Alerts', 'systemstrap' ); ?></td>
                                    <td>0</td>
                                </tr>
                            </tbody>
                        </table>
                    </figure>
                    <!-- /wp:table -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'System Flat Panel Table', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:table {"hasFixedLayout":false,"className":"is-style-system-flat-panel"} -->
                    <figure class="wp-block-table is-style-system-flat-panel">
                        <table>
                            <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Metric', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'Value', 'systemstrap' ); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php esc_html_e( 'Availability', 'systemstrap' ); ?></td>
                                    <td>99.98%</td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Active jobs', 'systemstrap' ); ?></td>
                                    <td>12</td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Alerts', 'systemstrap' ); ?></td>
                                    <td>0</td>
                                </tr>
                            </tbody>
                        </table>
                    </figure>
                    <!-- /wp:table -->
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'Semantic Status Table', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:table {"hasFixedLayout":false,"className":"is-style-system-panel"} -->
        <figure class="wp-block-table is-style-system-panel">
            <table>
                <thead>
                    <tr>
                        <th><?php esc_html_e( 'Check', 'systemstrap' ); ?></th>
                        <th><?php esc_html_e( 'Owner', 'systemstrap' ); ?></th>
                        <th><?php esc_html_e( 'Status', 'systemstrap' ); ?></th>
                        <th><?php esc_html_e( 'Next action', 'systemstrap' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php esc_html_e( 'Responsive review', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Design Systems', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Passed', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'None', 'systemstrap' ); ?></td>
                    </tr>
                    <tr>
                        <td><?php esc_html_e( 'Plugin compatibility', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Integration', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Review', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Verify staging', 'systemstrap' ); ?></td>
                    </tr>
                    <tr>
                        <td><?php esc_html_e( 'Release package', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Operations', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Ready', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Tag build', 'systemstrap' ); ?></td>
                    </tr>
                    <tr>
                        <td><?php esc_html_e( 'Deprecated fixture', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Docs', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Remove', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Archive', 'systemstrap' ); ?></td>
                    </tr>
                </tbody>
            </table>
        </figure>
        <!-- /wp:table -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Panel-Owned Data Surface', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
        <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-header has-secondary-bg-background-color has-background"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Environment Readiness', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->
            </div>
            <!-- /wp:group -->

            <!-- wp:table {"hasFixedLayout":false,"className":"is-style-system-panel"} -->
            <figure class="wp-block-table is-style-system-panel">
                <table>
                    <thead>
                        <tr>
                            <th><?php esc_html_e( 'Environment', 'systemstrap' ); ?></th>
                            <th><?php esc_html_e( 'Theme', 'systemstrap' ); ?></th>
                            <th><?php esc_html_e( 'Patterns', 'systemstrap' ); ?></th>
                            <th><?php esc_html_e( 'Plugins', 'systemstrap' ); ?></th>
                            <th><?php esc_html_e( 'Status', 'systemstrap' ); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php esc_html_e( 'Production', 'systemstrap' ); ?></td>
                            <td>1.0.58</td>
                            <td>52</td>
                            <td><?php esc_html_e( 'Healthy', 'systemstrap' ); ?></td>
                            <td><?php esc_html_e( 'Ready', 'systemstrap' ); ?></td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e( 'Staging', 'systemstrap' ); ?></td>
                            <td>1.0.58</td>
                            <td>52</td>
                            <td><?php esc_html_e( 'Healthy', 'systemstrap' ); ?></td>
                            <td><?php esc_html_e( 'Ready', 'systemstrap' ); ?></td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e( 'Clean install', 'systemstrap' ); ?></td>
                            <td>1.0.58</td>
                            <td>52</td>
                            <td><?php esc_html_e( 'Healthy', 'systemstrap' ); ?></td>
                            <td><?php esc_html_e( 'Ready', 'systemstrap' ); ?></td>
                        </tr>
                    </tbody>
                </table>
            </figure>
            <!-- /wp:table -->

            <!-- wp:group {"className":"is-style-system-panel-footer","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-footer has-secondary-bg-background-color has-background"><!-- wp:buttons -->
                <div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
                    <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'View Matrix', 'systemstrap' ); ?></a></div>
                    <!-- /wp:button -->

                    <!-- wp:button {"backgroundColor":"success"} -->
                    <div class="wp-block-button"><a class="wp-block-button__link has-success-background-color has-background wp-element-button"><?php esc_html_e( 'Promote Release', 'systemstrap' ); ?></a></div>
                    <!-- /wp:button -->
                </div>
                <!-- /wp:buttons -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Comparison Matrix', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:table {"hasFixedLayout":false,"className":"is-style-system-flat-panel"} -->
        <figure class="wp-block-table is-style-system-flat-panel">
            <table>
                <thead>
                    <tr>
                        <th><?php esc_html_e( 'Capability', 'systemstrap' ); ?></th>
                        <th><?php esc_html_e( 'Starter', 'systemstrap' ); ?></th>
                        <th><?php esc_html_e( 'Professional', 'systemstrap' ); ?></th>
                        <th><?php esc_html_e( 'Enterprise', 'systemstrap' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php esc_html_e( 'Projects', 'systemstrap' ); ?></td>
                        <td>3</td>
                        <td><?php esc_html_e( 'Unlimited', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Unlimited', 'systemstrap' ); ?></td>
                    </tr>
                    <tr>
                        <td><?php esc_html_e( 'Pattern Labs', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Core set', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Full library', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Full library', 'systemstrap' ); ?></td>
                    </tr>
                    <tr>
                        <td><?php esc_html_e( 'Support', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Community', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Priority', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Dedicated', 'systemstrap' ); ?></td>
                    </tr>
                    <tr>
                        <td><?php esc_html_e( 'Deployment tooling', 'systemstrap' ); ?></td>
                        <td>—</td>
                        <td><?php esc_html_e( 'Included', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Included', 'systemstrap' ); ?></td>
                    </tr>
                    <tr>
                        <td><?php esc_html_e( 'Custom integration', 'systemstrap' ); ?></td>
                        <td>—</td>
                        <td>—</td>
                        <td><?php esc_html_e( 'Included', 'systemstrap' ); ?></td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td><?php esc_html_e( 'Action', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Start Free', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Choose Pro', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Contact Sales', 'systemstrap' ); ?></td>
                    </tr>
                </tfoot>
            </table>
        </figure>
        <!-- /wp:table -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Wide Data Stress', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'This table intentionally carries too many columns and long labels to expose wrapping, overflow, and narrow-viewport failures.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:table {"hasFixedLayout":false,"className":"is-style-system-panel"} -->
        <figure class="wp-block-table is-style-system-panel">
            <table>
                <thead>
                    <tr>
                        <th><?php esc_html_e( 'Service', 'systemstrap' ); ?></th>
                        <th><?php esc_html_e( 'Region', 'systemstrap' ); ?></th>
                        <th><?php esc_html_e( 'Environment', 'systemstrap' ); ?></th>
                        <th><?php esc_html_e( 'Version', 'systemstrap' ); ?></th>
                        <th><?php esc_html_e( 'Requests', 'systemstrap' ); ?></th>
                        <th><?php esc_html_e( 'p50', 'systemstrap' ); ?></th>
                        <th><?php esc_html_e( 'p95', 'systemstrap' ); ?></th>
                        <th><?php esc_html_e( 'Error rate', 'systemstrap' ); ?></th>
                        <th><?php esc_html_e( 'Owner', 'systemstrap' ); ?></th>
                        <th><?php esc_html_e( 'Last deploy', 'systemstrap' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php esc_html_e( 'Public web application', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'US Central', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Production', 'systemstrap' ); ?></td>
                        <td>1.0.58</td>
                        <td>128,442</td>
                        <td><?php esc_html_e( '92 ms', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( '184 ms', 'systemstrap' ); ?></td>
                        <td>0.03%</td>
                        <td><?php esc_html_e( 'Platform Engineering', 'systemstrap' ); ?></td>
                        <td>2026-10-28 18:40</td>
                    </tr>
                    <tr>
                        <td><?php esc_html_e( 'Community integration layer', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'US East', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Production', 'systemstrap' ); ?></td>
                        <td>14.5.2</td>
                        <td>84,210</td>
                        <td><?php esc_html_e( '108 ms', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( '212 ms', 'systemstrap' ); ?></td>
                        <td>0.05%</td>
                        <td><?php esc_html_e( 'Integration Systems', 'systemstrap' ); ?></td>
                        <td>2026-10-28 18:32</td>
                    </tr>
                    <tr>
                        <td><?php esc_html_e( 'Commerce presentation layer', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'US Central', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Staging', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Current', 'systemstrap' ); ?></td>
                        <td>63,005</td>
                        <td><?php esc_html_e( '101 ms', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( '198 ms', 'systemstrap' ); ?></td>
                        <td>0.02%</td>
                        <td><?php esc_html_e( 'Commerce Systems', 'systemstrap' ); ?></td>
                        <td>2026-10-28 17:55</td>
                    </tr>
                </tbody>
            </table>
        </figure>
        <!-- /wp:table -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'SystemStrap Operations Matrix', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'The final stress fixture combines application framing, numeric data, links, and operational state in one native Table composition.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
        <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-header has-secondary-bg-background-color has-background"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Release Control Grid', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->
            </div>
            <!-- /wp:group -->

            <!-- wp:table {"hasFixedLayout":false,"className":"is-style-system-panel"} -->
            <figure class="wp-block-table is-style-system-panel">
                <table>
                    <thead>
                        <tr>
                            <th><?php esc_html_e( 'Subsystem', 'systemstrap' ); ?></th>
                            <th><?php esc_html_e( 'Signal', 'systemstrap' ); ?></th>
                            <th><?php esc_html_e( 'Current', 'systemstrap' ); ?></th>
                            <th><?php esc_html_e( 'Threshold', 'systemstrap' ); ?></th>
                            <th><?php esc_html_e( 'Trend', 'systemstrap' ); ?></th>
                            <th><?php esc_html_e( 'Status', 'systemstrap' ); ?></th>
                            <th><?php esc_html_e( 'Runbook', 'systemstrap' ); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php esc_html_e( 'Frontend availability', 'systemstrap' ); ?></td>
                            <td><?php esc_html_e( 'Availability', 'systemstrap' ); ?></td>
                            <td>99.98%</td>
                            <td>≥ 99.90%</td>
                            <td><?php esc_html_e( 'Stable', 'systemstrap' ); ?></td>
                            <td><?php esc_html_e( 'Healthy', 'systemstrap' ); ?></td>
                            <td><a href="#"><?php esc_html_e( 'Open', 'systemstrap' ); ?></a></td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e( 'Build pipeline', 'systemstrap' ); ?></td>
                            <td><?php esc_html_e( 'Passing checks', 'systemstrap' ); ?></td>
                            <td>48 / 48</td>
                            <td>48 / 48</td>
                            <td><?php esc_html_e( 'Stable', 'systemstrap' ); ?></td>
                            <td><?php esc_html_e( 'Healthy', 'systemstrap' ); ?></td>
                            <td><a href="#"><?php esc_html_e( 'Open', 'systemstrap' ); ?></a></td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e( 'Pattern registry', 'systemstrap' ); ?></td>
                            <td><?php esc_html_e( 'Valid patterns', 'systemstrap' ); ?></td>
                            <td>52</td>
                            <td>52</td>
                            <td><?php esc_html_e( 'Stable', 'systemstrap' ); ?></td>
                            <td><?php esc_html_e( 'Healthy', 'systemstrap' ); ?></td>
                            <td><a href="#"><?php esc_html_e( 'Open', 'systemstrap' ); ?></a></td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e( 'Plugin integration', 'systemstrap' ); ?></td>
                            <td><?php esc_html_e( 'Known regressions', 'systemstrap' ); ?></td>
                            <td>0</td>
                            <td>0</td>
                            <td><?php esc_html_e( 'Stable', 'systemstrap' ); ?></td>
                            <td><?php esc_html_e( 'Healthy', 'systemstrap' ); ?></td>
                            <td><a href="#"><?php esc_html_e( 'Open', 'systemstrap' ); ?></a></td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e( 'Clean-install portability', 'systemstrap' ); ?></td>
                            <td><?php esc_html_e( 'Portable fixtures', 'systemstrap' ); ?></td>
                            <td><?php esc_html_e( 'Review', 'systemstrap' ); ?></td>
                            <td><?php esc_html_e( 'Pass', 'systemstrap' ); ?></td>
                            <td><?php esc_html_e( 'Improving', 'systemstrap' ); ?></td>
                            <td><?php esc_html_e( 'Attention', 'systemstrap' ); ?></td>
                            <td><a href="#"><?php esc_html_e( 'Open', 'systemstrap' ); ?></a></td>
                        </tr>
                    </tbody>
                </table>
            </figure>
            <!-- /wp:table -->

            <!-- wp:group {"className":"is-style-system-panel-footer","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-footer has-secondary-bg-background-color has-background"><!-- wp:paragraph {"fontSize":"small"} -->
                <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>Native data. SystemStrap presentation. Author-owned decisions.</strong>', 'systemstrap' ) ); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Table Style Registry', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'WordPress supplies the native Regular and Stripes treatments. SystemStrap adds System Panel and System Flat Panel without replacing the Core Table block.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Regular', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:table {"hasFixedLayout":false,"className":"is-style-regular"} -->
                    <figure class="wp-block-table is-style-regular">
                        <table>
                            <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Quarter', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'Revenue', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'Change', 'systemstrap' ); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php esc_html_e( 'Q1', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '$84k', 'systemstrap' ); ?></td>
                                    <td>+6%</td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Q2', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '$91k', 'systemstrap' ); ?></td>
                                    <td>+8%</td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Q3', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '$97k', 'systemstrap' ); ?></td>
                                    <td>+7%</td>
                                </tr>
                            </tbody>
                        </table>
                    </figure>
                    <!-- /wp:table -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Stripes', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:table {"hasFixedLayout":false,"className":"is-style-stripes"} -->
                    <figure class="wp-block-table is-style-stripes">
                        <table>
                            <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Quarter', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'Revenue', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'Change', 'systemstrap' ); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php esc_html_e( 'Q1', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '$84k', 'systemstrap' ); ?></td>
                                    <td>+6%</td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Q2', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '$91k', 'systemstrap' ); ?></td>
                                    <td>+8%</td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Q3', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '$97k', 'systemstrap' ); ?></td>
                                    <td>+7%</td>
                                </tr>
                            </tbody>
                        </table>
                    </figure>
                    <!-- /wp:table -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'System Panel', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:table {"hasFixedLayout":false,"className":"is-style-system-panel"} -->
                    <figure class="wp-block-table is-style-system-panel">
                        <table>
                            <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Quarter', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'Revenue', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'Change', 'systemstrap' ); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php esc_html_e( 'Q1', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '$84k', 'systemstrap' ); ?></td>
                                    <td>+6%</td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Q2', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '$91k', 'systemstrap' ); ?></td>
                                    <td>+8%</td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Q3', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '$97k', 'systemstrap' ); ?></td>
                                    <td>+7%</td>
                                </tr>
                            </tbody>
                        </table>
                    </figure>
                    <!-- /wp:table -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'System Flat Panel', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:table {"hasFixedLayout":false,"className":"is-style-system-flat-panel"} -->
                    <figure class="wp-block-table is-style-system-flat-panel">
                        <table>
                            <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Quarter', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'Revenue', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'Change', 'systemstrap' ); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php esc_html_e( 'Q1', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '$84k', 'systemstrap' ); ?></td>
                                    <td>+6%</td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Q2', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '$91k', 'systemstrap' ); ?></td>
                                    <td>+8%</td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Q3', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '$97k', 'systemstrap' ); ?></td>
                                    <td>+7%</td>
                                </tr>
                            </tbody>
                        </table>
                    </figure>
                    <!-- /wp:table -->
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'Word-Style Banded Tables', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'Think document editor rather than dashboard: strong heading hierarchy, banded rows, captions, totals, and a restrained outer surface.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"secondary-bg","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-secondary-bg-background-color has-background"><!-- wp:table {"className":"is-style-stripes"} -->
                    <figure class="wp-block-table is-style-stripes">
                        <table class="has-fixed-layout">
                            <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Department', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'Budget', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'Actual', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'Variance', 'systemstrap' ); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php esc_html_e( 'Engineering', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '$120k', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '$116k', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '-$4k', 'systemstrap' ); ?></td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Operations', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '$82k', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '$79k', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '-$3k', 'systemstrap' ); ?></td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Marketing', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '$64k', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '$68k', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '+$4k', 'systemstrap' ); ?></td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Support', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '$48k', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '$46k', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '-$2k', 'systemstrap' ); ?></td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td><?php esc_html_e( 'Total', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '$314k', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '$309k', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( '-$5k', 'systemstrap' ); ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </figure>
                    <!-- /wp:table -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-panel has-tertiary-bg-background-color has-background"><!-- wp:table {"className":"is-style-system-flat-panel"} -->
                    <figure class="wp-block-table is-style-system-flat-panel">
                        <table class="has-fixed-layout">
                            <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Check', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'Owner', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'Result', 'systemstrap' ); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php esc_html_e( 'Accessibility', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Design Systems', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Pass', 'systemstrap' ); ?></td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Responsive', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Frontend', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Pass', 'systemstrap' ); ?></td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Plugin integration', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Integration', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Review', 'systemstrap' ); ?></td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Clean install', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Release', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Pass', 'systemstrap' ); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </figure>
                    <!-- /wp:table -->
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'Surface Color Context', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'The Table owns its authored background or foreground directly through normal block color controls. SystemStrap’s Table styles preserve that author intent while coordinating borders, headers, footers, contrast, and surface treatment across theme variations.', 'systemstrap' ); ?></p>

        <!-- /wp:paragraph -->

        <!-- wp:paragraph {"fontSize":"small"} -->
        <p class="has-small-font-size"><?php esc_html_e( 'The first row gives each Table an authored semantic surface. The second keeps a Base surface and applies semantic foreground color instead. Together they demonstrate full-surface emphasis and restrained semantic ink without changing the underlying Table block.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"layout":{"type":"constrained"}} -->
                <div class="wp-block-group"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Success Context', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:table {"hasFixedLayout":false,"className":"is-style-system-flat-panel","backgroundColor":"success","fontSize":"small"} -->
                    <figure class="wp-block-table is-style-system-flat-panel has-small-font-size">
                        <table class="has-success-background-color has-background">
                            <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Service', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'Status', 'systemstrap' ); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php esc_html_e( 'Frontend', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Healthy', 'systemstrap' ); ?></td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'API', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Healthy', 'systemstrap' ); ?></td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Database', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Healthy', 'systemstrap' ); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </figure>
                    <!-- /wp:table -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"layout":{"type":"constrained"}} -->
                <div class="wp-block-group"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Info Context', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:table {"hasFixedLayout":false,"className":"is-style-system-flat-panel","backgroundColor":"info","fontSize":"small"} -->
                    <figure class="wp-block-table is-style-system-flat-panel has-small-font-size">
                        <table class="has-info-background-color has-background">
                            <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Item', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'State', 'systemstrap' ); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php esc_html_e( 'Documents', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Updated', 'systemstrap' ); ?></td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Patterns', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Approved', 'systemstrap' ); ?></td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Examples', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Current', 'systemstrap' ); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </figure>
                    <!-- /wp:table -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"layout":{"type":"constrained"}} -->
                <div class="wp-block-group"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Warning Context', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:table {"hasFixedLayout":false,"className":"is-style-system-flat-panel","backgroundColor":"warning","fontSize":"small"} -->
                    <figure class="wp-block-table is-style-system-flat-panel has-small-font-size">
                        <table class="has-warning-background-color has-background">
                            <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Dependency', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'Action', 'systemstrap' ); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php esc_html_e( 'Cache', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Review', 'systemstrap' ); ?></td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Migration', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Verify', 'systemstrap' ); ?></td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Release', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Hold', 'systemstrap' ); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </figure>
                    <!-- /wp:table -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"layout":{"type":"constrained"}} -->
                <div class="wp-block-group"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Danger Context', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:table {"hasFixedLayout":false,"className":"is-style-system-flat-panel","backgroundColor":"danger","fontSize":"small"} -->
                    <figure class="wp-block-table is-style-system-flat-panel has-small-font-size">
                        <table class="has-danger-background-color has-background">
                            <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Issue', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'State', 'systemstrap' ); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php esc_html_e( 'Regression', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Open', 'systemstrap' ); ?></td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Build', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Blocked', 'systemstrap' ); ?></td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Deploy', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Stopped', 'systemstrap' ); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </figure>
                    <!-- /wp:table -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->
        </div>
        <!-- /wp:columns -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"layout":{"type":"constrained"}} -->
                <div class="wp-block-group"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Success Text', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:table {"hasFixedLayout":false,"className":"is-style-system-flat-panel","style":{"elements":{"link":{"color":{"text":"var:preset|color|success"}}}},"backgroundColor":"base","textColor":"success","fontSize":"small"} -->
                    <figure class="wp-block-table is-style-system-flat-panel has-small-font-size">
                        <table class="has-success-color has-base-background-color has-text-color has-background has-link-color">
                            <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Service', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'Status', 'systemstrap' ); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php esc_html_e( 'Frontend', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Healthy', 'systemstrap' ); ?></td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'API', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Healthy', 'systemstrap' ); ?></td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Database', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Healthy', 'systemstrap' ); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </figure>
                    <!-- /wp:table -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"layout":{"type":"constrained"}} -->
                <div class="wp-block-group"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Info Text', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:table {"hasFixedLayout":false,"className":"is-style-system-flat-panel","style":{"elements":{"link":{"color":{"text":"var:preset|color|info"}}}},"backgroundColor":"base","textColor":"info","fontSize":"small"} -->
                    <figure class="wp-block-table is-style-system-flat-panel has-small-font-size">
                        <table class="has-info-color has-base-background-color has-text-color has-background has-link-color">
                            <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Item', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'State', 'systemstrap' ); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php esc_html_e( 'Documents', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Updated', 'systemstrap' ); ?></td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Patterns', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Approved', 'systemstrap' ); ?></td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Examples', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Current', 'systemstrap' ); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </figure>
                    <!-- /wp:table -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"layout":{"type":"constrained"}} -->
                <div class="wp-block-group"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Warning Text', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:table {"hasFixedLayout":false,"className":"is-style-system-flat-panel","style":{"elements":{"link":{"color":{"text":"var:preset|color|warning"}}}},"backgroundColor":"base","textColor":"warning","fontSize":"small"} -->
                    <figure class="wp-block-table is-style-system-flat-panel has-small-font-size">
                        <table class="has-warning-color has-base-background-color has-text-color has-background has-link-color">
                            <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Dependency', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'Action', 'systemstrap' ); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php esc_html_e( 'Cache', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Review', 'systemstrap' ); ?></td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Migration', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Verify', 'systemstrap' ); ?></td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Release', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Hold', 'systemstrap' ); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </figure>
                    <!-- /wp:table -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"layout":{"type":"constrained"}} -->
                <div class="wp-block-group"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Danger Text', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:table {"hasFixedLayout":false,"className":"is-style-system-flat-panel","style":{"elements":{"link":{"color":{"text":"var:preset|color|danger"}}}},"backgroundColor":"base","textColor":"danger","fontSize":"small"} -->
                    <figure class="wp-block-table is-style-system-flat-panel has-small-font-size">
                        <table class="has-danger-color has-base-background-color has-text-color has-background has-link-color">
                            <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Issue', 'systemstrap' ); ?></th>
                                    <th><?php esc_html_e( 'State', 'systemstrap' ); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php esc_html_e( 'Regression', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Open', 'systemstrap' ); ?></td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Build', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Blocked', 'systemstrap' ); ?></td>
                                </tr>
                                <tr>
                                    <td><?php esc_html_e( 'Deploy', 'systemstrap' ); ?></td>
                                    <td><?php esc_html_e( 'Stopped', 'systemstrap' ); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </figure>
                    <!-- /wp:table -->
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'Semantic Status Language', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'Until Table gets a documented row-action helper, keep row semantics portable: the row label says what happened, while inline status marks reinforce state without changing native Table serialization.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:table {"hasFixedLayout":false,"className":"is-style-system-panel is-style-system-badge"} -->
        <figure class="wp-block-table is-style-system-panel is-style-system-badge">
            <table>
                <thead>
                    <tr>
                        <th><?php esc_html_e( 'Operation', 'systemstrap' ); ?></th>
                        <th><?php esc_html_e( 'Owner', 'systemstrap' ); ?></th>
                        <th><?php esc_html_e( 'Status', 'systemstrap' ); ?></th>
                        <th><?php esc_html_e( 'Meaning', 'systemstrap' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php esc_html_e( 'Deploy production', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Release', 'systemstrap' ); ?></td>
                        <td><mark style="background-color:#009933" class="has-inline-color has-light-color"><?php esc_html_e( 'Success', 'systemstrap' ); ?></mark></td>
                        <td><?php esc_html_e( 'Completed normally', 'systemstrap' ); ?></td>
                    </tr>
                    <tr>
                        <td><?php esc_html_e( 'Inspect telemetry', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Operations', 'systemstrap' ); ?></td>
                        <td><mark style="background-color:#0693e3" class="has-inline-color has-light-color"><?php esc_html_e( 'Info', 'systemstrap' ); ?></mark></td>
                        <td><?php esc_html_e( 'Additional context available', 'systemstrap' ); ?></td>
                    </tr>
                    <tr>
                        <td><?php esc_html_e( 'Review dependency', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Integration', 'systemstrap' ); ?></td>
                        <td><mark style="background-color:#fcb900" class="has-inline-color has-dark-color"><?php esc_html_e( 'Warning', 'systemstrap' ); ?></mark></td>
                        <td><?php esc_html_e( 'Attention required', 'systemstrap' ); ?></td>
                    </tr>
                    <tr>
                        <td><?php esc_html_e( 'Rollback release', 'systemstrap' ); ?></td>
                        <td><?php esc_html_e( 'Release', 'systemstrap' ); ?></td>
                        <td><mark style="background-color:#C1403B" class="has-inline-color has-light-color"><?php esc_html_e( 'Danger', 'systemstrap' ); ?></mark></td>
                        <td><?php esc_html_e( 'Destructive recovery path', 'systemstrap' ); ?></td>
                    </tr>
                </tbody>
            </table>
        </figure>
        <!-- /wp:table -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Document Table with Header Band', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'A familiar report-table treatment: strong header hierarchy, neutral body rows, a distinct total row, and optional surrounding color context. The Table remains native while Groups, Panels, and structural wrappers can establish the larger document surface around it.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"secondary-bg","layout":{"type":"constrained"}} -->
        <div class="wp-block-group is-style-system-flat-panel has-secondary-bg-background-color has-background"><!-- wp:table {"className":"is-style-system-flat-panel"} -->
            <figure class="wp-block-table is-style-system-flat-panel">
                <table class="has-fixed-layout">
                    <thead>
                        <tr>
                            <th><?php esc_html_e( 'Workstream', 'systemstrap' ); ?></th>
                            <th><?php esc_html_e( 'Owner', 'systemstrap' ); ?></th>
                            <th><?php esc_html_e( 'Budget', 'systemstrap' ); ?></th>
                            <th><?php esc_html_e( 'Actual', 'systemstrap' ); ?></th>
                            <th><?php esc_html_e( 'Variance', 'systemstrap' ); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php esc_html_e( 'Design system', 'systemstrap' ); ?></td>
                            <td><?php esc_html_e( 'Design Systems', 'systemstrap' ); ?></td>
                            <td>$48,000</td>
                            <td>$46,500</td>
                            <td>-$1,500</td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e( 'Frontend integration', 'systemstrap' ); ?></td>
                            <td><?php esc_html_e( 'Platform', 'systemstrap' ); ?></td>
                            <td>$72,000</td>
                            <td>$70,800</td>
                            <td>-$1,200</td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e( 'Plugin compatibility', 'systemstrap' ); ?></td>
                            <td><?php esc_html_e( 'Integration', 'systemstrap' ); ?></td>
                            <td>$36,000</td>
                            <td>$38,400</td>
                            <td>+$2,400</td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e( 'Documentation', 'systemstrap' ); ?></td>
                            <td><?php esc_html_e( 'Docs', 'systemstrap' ); ?></td>
                            <td>$24,000</td>
                            <td>$22,900</td>
                            <td>-$1,100</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td><?php echo wp_kses_post( __( '<strong>Total</strong>', 'systemstrap' ) ); ?></td>
                            <td><?php echo wp_kses_post( __( '<strong>Program</strong>', 'systemstrap' ) ); ?></td>
                            <td><strong>$180,000</strong></td>
                            <td><strong>$178,600</strong></td>
                            <td><strong>-$1,400</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </figure>
            <!-- /wp:table -->
        </div>
        <!-- /wp:group -->

        <!-- wp:paragraph {"fontSize":"small"} -->
        <p class="has-small-font-size"><?php esc_html_e( 'The first example places a native Table inside a surfaced Flat Panel. The second reverses the ownership test: an Info-colored Panel Wrapper establishes the surrounding surface while the nested System Flat Panel Table retains its own table presentation.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-panel-wrapper has-info-background-color","layout":{"type":"constrained"}} -->
        <div class="wp-block-group is-panel-wrapper has-info-background-color"><!-- wp:table {"hasFixedLayout":false,"className":"is-style-system-flat-panel"} -->
            <figure class="wp-block-table is-style-system-flat-panel">
                <table>
                    <thead>
                        <tr>
                            <th><?php esc_html_e( 'Department', 'systemstrap' ); ?></th>
                            <th><?php esc_html_e( 'Target', 'systemstrap' ); ?></th>
                            <th><?php esc_html_e( 'Actual', 'systemstrap' ); ?></th>
                            <th><?php esc_html_e( 'Status', 'systemstrap' ); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php esc_html_e( 'Engineering', 'systemstrap' ); ?></td>
                            <td>48</td>
                            <td>48</td>
                            <td><?php esc_html_e( 'Complete', 'systemstrap' ); ?></td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e( 'Operations', 'systemstrap' ); ?></td>
                            <td>12</td>
                            <td>11</td>
                            <td><?php esc_html_e( 'Review', 'systemstrap' ); ?></td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e( 'Documentation', 'systemstrap' ); ?></td>
                            <td>24</td>
                            <td>24</td>
                            <td><?php esc_html_e( 'Complete', 'systemstrap' ); ?></td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e( 'Integration', 'systemstrap' ); ?></td>
                            <td>16</td>
                            <td>15</td>
                            <td><?php esc_html_e( 'Review', 'systemstrap' ); ?></td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td><?php echo wp_kses_post( __( '<strong>Total</strong>', 'systemstrap' ) ); ?></td>
                            <td><strong>100</strong></td>
                            <td><strong>98</strong></td>
                            <td><strong>98%</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </figure>
            <!-- /wp:table -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->