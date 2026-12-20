<?php

/**
 * Title: Button Lab
 * Slug: systemstrap/lab-buttons
 * Categories: systemstrap, systemstrap-labs
 * Description: A comprehensive SystemStrap Button laboratory demonstrating native WordPress Buttons, fills, outlines, pills, semantic accents, gradients, typography scales, widths, alignment, grouped controls, Equal Heights, and application-style action surfaces.
 * Keywords: button, buttons, outline, pill, semantic, gradient, alignment, width, equal heights, systemstrap, pattern lab
 * Viewport Width: 1200
 * Inserter: yes
 */

?>
<!-- wp:group {"metadata":{"categories":["systemstrap-labs"],"patternName":"systemstrap/lab-buttons","name":"Button Lab"},"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull"><!-- wp:heading {"level":1} -->
    <h1 class="wp-block-heading"><?php esc_html_e( 'Button Lab', 'systemstrap' ); ?></h1>
    <!-- /wp:heading -->

    <!-- wp:paragraph -->
    <p><?php esc_html_e( 'Native WordPress Buttons pushed through the SystemStrap design language: shape, hierarchy, semantic color, gradients, sizing, alignment, grouped controls, and real interface composition.', 'systemstrap' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:tabs {"className":"is-style-system-vertical"} -->
    <div class="wp-block-tabs is-style-system-vertical"><!-- wp:tab-list {"className":"is-style-default"} -->
        <div role="tablist" class="wp-block-tab-list is-style-default"><button type="button" role="tab"><?php esc_html_e( 'Buttons', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Color', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Size', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Align', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Width', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Groups', 'systemstrap' ); ?></button></div>
        <!-- /wp:tab-list -->

        <!-- wp:tab-panels {"className":"is-style-system-panel"} -->
        <div class="wp-block-tab-panels is-style-system-panel"><!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Buttons', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Native Button Foundation', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'SystemStrap starts with native Button and Buttons blocks. Labels, links, widths, typography, colors, borders, gradients, and alignment remain normal editor choices; the theme coordinates presentation rather than replacing Core.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Color', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Color and Intent', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'Buttons can own explicit semantic backgrounds, foregrounds, borders, and gradients. Color can reinforce meaning, but labels still carry the actual action. Stress every authored combination across light and dark variations.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Size', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Typography Is Part of the Control', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'Font-size controls can move a Button from tiny utility action to oversized call to action without creating a new component. The control should remain stable at every scale.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Align', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'The Parent Owns Arrangement', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'The Buttons parent owns wrapping, justification, and orientation. Individual Buttons own their style, paint, label, and width. Keep container layout separate from child presentation.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Width', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Content Width to Full Width', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'Native width controls work for card footers, mobile actions, pricing controls, toolbars, and stacked interfaces. Width is an authored layout decision, not another Button style.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Groups', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Compose Controls', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'Buttons become command bars, decision rows, card footers, vertical rails, pricing actions, and workspace controls through ordinary Groups, Columns, Panels, and Equal Heights.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->
        </div>
        <!-- /wp:tab-panels -->
    </div>
    <!-- /wp:tabs -->

    <!-- wp:paragraph -->
    <p><?php esc_html_e( 'Everything below is native block content. The examples intentionally range from boring to ridiculous so the Button system gets tested as both interface primitive and expressive design material.', 'systemstrap' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Structure First', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'The baseline: one Buttons container, ordinary Button children, no proprietary markup.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:buttons -->
        <div class="wp-block-buttons"><!-- wp:button -->
            <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Primary Action', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"className":"is-style-outline"} -->
            <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Secondary Action', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"className":"is-style-button-pill"} -->
            <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Pill Action', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"},"anchor":"buttons"} -->
    <div id="buttons" class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Style Variations', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'The first row uses the semantic colors supplied by the active style variation. Duplicate the row to test SystemStrap button styles without rebuilding the content.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:heading {"level":5} -->
        <h5 class="wp-block-heading"><?php esc_html_e( 'Fill', 'systemstrap' ); ?></h5>
        <!-- /wp:heading -->

        <!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"}} -->
        <div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"primary"} -->
            <div class="wp-block-button"><a class="wp-block-button__link has-primary-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Primary', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"secondary"} -->
            <div class="wp-block-button"><a class="wp-block-button__link has-secondary-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Secondary', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"success"} -->
            <div class="wp-block-button"><a class="wp-block-button__link has-success-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Success', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"info"} -->
            <div class="wp-block-button"><a class="wp-block-button__link has-info-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Info', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"warning"} -->
            <div class="wp-block-button"><a class="wp-block-button__link has-warning-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Warning', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"danger"} -->
            <div class="wp-block-button"><a class="wp-block-button__link has-danger-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Danger', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"light"} -->
            <div class="wp-block-button"><a class="wp-block-button__link has-light-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Light', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"dark"} -->
            <div class="wp-block-button"><a class="wp-block-button__link has-dark-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Dark', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->

        <!-- wp:heading {"level":5} -->
        <h5 class="wp-block-heading"><?php esc_html_e( 'Outline', 'systemstrap' ); ?></h5>
        <!-- /wp:heading -->

        <!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"}} -->
        <div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"primary","className":"is-style-outline"} -->
            <div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-primary-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Primary', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"secondary","className":"is-style-outline"} -->
            <div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-secondary-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Secondary', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"success","className":"is-style-outline"} -->
            <div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-success-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Success', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"info","className":"is-style-outline"} -->
            <div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-info-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Info', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"warning","className":"is-style-outline"} -->
            <div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-warning-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Warning', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"danger","className":"is-style-outline"} -->
            <div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-danger-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Danger', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"light","className":"is-style-outline"} -->
            <div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-light-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Light', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"dark","className":"is-style-outline"} -->
            <div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-dark-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Dark', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->

        <!-- wp:heading {"level":5} -->
        <h5 class="wp-block-heading"><?php esc_html_e( 'Pill', 'systemstrap' ); ?></h5>
        <!-- /wp:heading -->

        <!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"}} -->
        <div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"primary","className":"is-style-button-pill"} -->
            <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link has-primary-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Primary', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"secondary","className":"is-style-button-pill"} -->
            <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link has-secondary-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Secondary', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"success","className":"is-style-button-pill"} -->
            <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link has-success-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Success', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"info","className":"is-style-button-pill"} -->
            <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link has-info-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Info', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"warning","className":"is-style-button-pill"} -->
            <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link has-warning-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Warning', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"danger","className":"is-style-button-pill"} -->
            <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link has-danger-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Danger', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"light","className":"is-style-button-pill"} -->
            <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link has-light-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Light', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"dark","className":"is-style-button-pill"} -->
            <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link has-dark-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Dark', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->

        <!-- wp:heading {"level":5} -->
        <h5 class="wp-block-heading"><?php esc_html_e( 'Pill Outline', 'systemstrap' ); ?></h5>
        <!-- /wp:heading -->

        <!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"}} -->
        <div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"primary","className":"is-style-button-pill-outline"} -->
            <div class="wp-block-button is-style-button-pill-outline"><a class="wp-block-button__link has-primary-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Primary', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"secondary","className":"is-style-button-pill-outline"} -->
            <div class="wp-block-button is-style-button-pill-outline"><a class="wp-block-button__link has-secondary-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Secondary', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"success","className":"is-style-button-pill-outline"} -->
            <div class="wp-block-button is-style-button-pill-outline"><a class="wp-block-button__link has-success-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Success', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"info","className":"is-style-button-pill-outline"} -->
            <div class="wp-block-button is-style-button-pill-outline"><a class="wp-block-button__link has-info-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Info', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"warning","className":"is-style-button-pill-outline"} -->
            <div class="wp-block-button is-style-button-pill-outline"><a class="wp-block-button__link has-warning-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Warning', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"danger","className":"is-style-button-pill-outline"} -->
            <div class="wp-block-button is-style-button-pill-outline"><a class="wp-block-button__link has-danger-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Danger', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"light","className":"is-style-button-pill-outline"} -->
            <div class="wp-block-button is-style-button-pill-outline"><a class="wp-block-button__link has-light-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Light', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"dark","className":"is-style-button-pill-outline"} -->
            <div class="wp-block-button is-style-button-pill-outline"><a class="wp-block-button__link has-dark-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Dark', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->

        <!-- wp:heading {"level":5} -->
        <h5 class="wp-block-heading"><?php esc_html_e( 'Square', 'systemstrap' ); ?></h5>
        <!-- /wp:heading -->

        <!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"}} -->
        <div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"primary","className":"is-style-button-square"} -->
            <div class="wp-block-button is-style-button-square"><a class="wp-block-button__link has-primary-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Primary', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"secondary","className":"is-style-button-square"} -->
            <div class="wp-block-button is-style-button-square"><a class="wp-block-button__link has-secondary-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Secondary', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"success","className":"is-style-button-square"} -->
            <div class="wp-block-button is-style-button-square"><a class="wp-block-button__link has-success-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Success', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"info","className":"is-style-button-square"} -->
            <div class="wp-block-button is-style-button-square"><a class="wp-block-button__link has-info-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Info', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"warning","className":"is-style-button-square"} -->
            <div class="wp-block-button is-style-button-square"><a class="wp-block-button__link has-warning-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Warning', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"danger","className":"is-style-button-square"} -->
            <div class="wp-block-button is-style-button-square"><a class="wp-block-button__link has-danger-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Danger', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"light","className":"is-style-button-square"} -->
            <div class="wp-block-button is-style-button-square"><a class="wp-block-button__link has-light-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Light', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"dark","className":"is-style-button-square"} -->
            <div class="wp-block-button is-style-button-square"><a class="wp-block-button__link has-dark-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Dark', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->

        <!-- wp:heading {"level":5} -->
        <h5 class="wp-block-heading"><?php esc_html_e( 'Square Outline', 'systemstrap' ); ?></h5>
        <!-- /wp:heading -->

        <!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"}} -->
        <div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"primary","className":"is-style-button-square-outline"} -->
            <div class="wp-block-button is-style-button-square-outline"><a class="wp-block-button__link has-primary-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Primary', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"secondary","className":"is-style-button-square-outline"} -->
            <div class="wp-block-button is-style-button-square-outline"><a class="wp-block-button__link has-secondary-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Secondary', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"success","className":"is-style-button-square-outline"} -->
            <div class="wp-block-button is-style-button-square-outline"><a class="wp-block-button__link has-success-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Success', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"info","className":"is-style-button-square-outline"} -->
            <div class="wp-block-button is-style-button-square-outline"><a class="wp-block-button__link has-info-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Info', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"warning","className":"is-style-button-square-outline"} -->
            <div class="wp-block-button is-style-button-square-outline"><a class="wp-block-button__link has-warning-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Warning', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"danger","className":"is-style-button-square-outline"} -->
            <div class="wp-block-button is-style-button-square-outline"><a class="wp-block-button__link has-danger-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Danger', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"light","className":"is-style-button-square-outline"} -->
            <div class="wp-block-button is-style-button-square-outline"><a class="wp-block-button__link has-light-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Light', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"dark","className":"is-style-button-square-outline"} -->
            <div class="wp-block-button is-style-button-square-outline"><a class="wp-block-button__link has-dark-background-color has-background wp-element-button" href="#buttons"><?php esc_html_e( 'Dark', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->

        <!-- wp:heading {"level":5} -->
        <h5 class="wp-block-heading"><?php esc_html_e( 'Link', 'systemstrap' ); ?></h5>
        <!-- /wp:heading -->

        <!-- wp:buttons -->
        <div class="wp-block-buttons"><!-- wp:button {"className":"is-style-button-link"} -->
            <div class="wp-block-button is-style-button-link"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Link Button', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Core Shapes', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:columns -->
        <div class="wp-block-columns"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Filled', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Strong default action.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:buttons -->
                    <div class="wp-block-buttons"><!-- wp:button -->
                        <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Continue', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Outline', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Visible without dominating.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:buttons -->
                    <div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Continue', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Pill', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Compact and expressive.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:buttons -->
                    <div class="wp-block-buttons"><!-- wp:button {"className":"is-style-button-pill"} -->
                        <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Continue', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'Semantic Action Spectrum', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'Semantic presets can reinforce action intent while the label remains the primary signal.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Success', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:buttons -->
                    <div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"success","textColor":"light","style":{"elements":{"link":{"color":{"text":"var:preset|color|light"}}}}} -->
                        <div class="wp-block-button"><a class="wp-block-button__link has-light-color has-success-background-color has-text-color has-background has-link-color wp-element-button"><?php esc_html_e( 'Publish', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"textColor":"success","className":"is-style-outline","style":{"elements":{"link":{"color":{"text":"var:preset|color|success"}}}},"borderColor":"success"} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-success-color has-text-color has-link-color has-border-color has-success-border-color wp-element-button"><?php esc_html_e( 'Approve', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Info', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:buttons -->
                    <div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"info"} -->
                        <div class="wp-block-button"><a class="wp-block-button__link has-info-background-color has-background wp-element-button"><?php esc_html_e( 'Inspect', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"textColor":"info","className":"is-style-outline","style":{"elements":{"link":{"color":{"text":"var:preset|color|info"}}}},"borderColor":"info"} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-info-color has-text-color has-link-color has-border-color has-info-border-color wp-element-button"><?php esc_html_e( 'Details', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Warning', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:buttons -->
                    <div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"warning","textColor":"dark","style":{"elements":{"link":{"color":{"text":"var:preset|color|dark"}}}}} -->
                        <div class="wp-block-button"><a class="wp-block-button__link has-dark-color has-warning-background-color has-text-color has-background has-link-color wp-element-button"><?php esc_html_e( 'Review', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"textColor":"warning","className":"is-style-outline","style":{"elements":{"link":{"color":{"text":"var:preset|color|warning"}}}},"borderColor":"warning"} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-warning-color has-text-color has-link-color has-border-color has-warning-border-color wp-element-button"><?php esc_html_e( 'Defer', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Danger', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:buttons -->
                    <div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"danger","textColor":"light","style":{"elements":{"link":{"color":{"text":"var:preset|color|light"}}}}} -->
                        <div class="wp-block-button"><a class="wp-block-button__link has-light-color has-danger-background-color has-text-color has-background has-link-color wp-element-button"><?php esc_html_e( 'Delete', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"textColor":"danger","className":"is-style-outline","style":{"elements":{"link":{"color":{"text":"var:preset|color|danger"}}}},"borderColor":"danger"} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-danger-color has-text-color has-link-color has-border-color has-danger-border-color wp-element-button"><?php esc_html_e( 'Cancel', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'Accent Gradient Arsenal', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'Preset gradients turn ordinary Buttons into loud accent controls without changing the underlying block model.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"}} -->
        <div class="wp-block-buttons"><!-- wp:button {"gradient":"accent-10","className":"is-style-button-pill"} -->
            <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link has-accent-10-gradient-background has-background wp-element-button"><?php esc_html_e( 'Primary Flux', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"gradient":"accent-30","className":"is-style-button-pill"} -->
            <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link has-accent-30-gradient-background has-background wp-element-button"><?php esc_html_e( 'Secondary Shift', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"gradient":"accent-50","className":"is-style-button-pill"} -->
            <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link has-accent-50-gradient-background has-background wp-element-button"><?php esc_html_e( 'Success Wave', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"gradient":"accent-70","className":"is-style-button-pill"} -->
            <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link has-accent-70-gradient-background has-background wp-element-button"><?php esc_html_e( 'Info Pulse', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"gradient":"accent-90","className":"is-style-button-pill"} -->
            <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link has-accent-90-gradient-background has-background wp-element-button"><?php esc_html_e( 'Warning Burn', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"gradient":"accent-110","className":"is-style-button-pill"} -->
            <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link has-accent-110-gradient-background has-background wp-element-button"><?php esc_html_e( 'Danger Arc', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"gradient":"accent-130","className":"is-style-button-pill"} -->
            <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link has-accent-130-gradient-background has-background wp-element-button"><?php esc_html_e( 'Light Beam', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"gradient":"accent-150","className":"is-style-button-pill"} -->
            <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link has-accent-150-gradient-background has-background wp-element-button"><?php esc_html_e( 'Dark Matter', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Type Scale', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'Same control, different typography. Scale changes hierarchy without changing semantics.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
        <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:buttons {"fontSize":"x-small"} -->
            <div class="wp-block-buttons has-custom-font-size has-x-small-font-size"><!-- wp:button -->
                <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'X-Small Utility', 'systemstrap' ); ?></a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->

            <!-- wp:buttons {"fontSize":"small"} -->
            <div class="wp-block-buttons has-custom-font-size has-small-font-size"><!-- wp:button {"className":"is-style-outline"} -->
                <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Small Compact', 'systemstrap' ); ?></a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->

            <!-- wp:buttons {"fontSize":"medium"} -->
            <div class="wp-block-buttons has-custom-font-size has-medium-font-size"><!-- wp:button -->
                <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Medium Standard', 'systemstrap' ); ?></a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->

            <!-- wp:buttons {"fontSize":"large"} -->
            <div class="wp-block-buttons has-custom-font-size has-large-font-size"><!-- wp:button {"className":"is-style-outline"} -->
                <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Large Prominent', 'systemstrap' ); ?></a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->

            <!-- wp:buttons {"fontSize":"x-large"} -->
            <div class="wp-block-buttons has-custom-font-size has-x-large-font-size"><!-- wp:button {"className":"is-style-button-pill"} -->
                <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'X-Large CTA', 'systemstrap' ); ?></a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Alignment Matrix', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":5} -->
                    <h5 class="wp-block-heading"><?php esc_html_e( 'Left', 'systemstrap' ); ?></h5>
                    <!-- /wp:heading -->

                    <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"left"}} -->
                    <div class="wp-block-buttons"><!-- wp:button -->
                        <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Left', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"className":"is-style-outline"} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Pair', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":5} -->
                    <h5 class="wp-block-heading"><?php esc_html_e( 'Center', 'systemstrap' ); ?></h5>
                    <!-- /wp:heading -->

                    <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
                    <div class="wp-block-buttons"><!-- wp:button -->
                        <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Center', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"className":"is-style-outline"} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Pair', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":5} -->
                    <h5 class="wp-block-heading"><?php esc_html_e( 'Right', 'systemstrap' ); ?></h5>
                    <!-- /wp:heading -->

                    <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right"}} -->
                    <div class="wp-block-buttons"><!-- wp:button -->
                        <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Right', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"className":"is-style-outline"} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Pair', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'Vertical Action Rails', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'Buttons become stacked workspace controls without leaving the native block model.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Workspace', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:buttons {"layout":{"type":"flex","orientation":"vertical"}} -->
                    <div class="wp-block-buttons"><!-- wp:button {"style":{"dimensions":{"width":"100%"}}} -->
                        <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Overview', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"className":"is-style-outline","style":{"dimensions":{"width":"100%"}}} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Activity', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"className":"is-style-outline","style":{"dimensions":{"width":"100%"}}} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Members', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"className":"is-style-outline","style":{"dimensions":{"width":"100%"}}} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Settings', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Deployment', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:buttons {"layout":{"type":"flex","orientation":"vertical"}} -->
                    <div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"success","style":{"dimensions":{"width":"100%"}}} -->
                        <div class="wp-block-button"><a class="wp-block-button__link has-success-background-color has-background wp-element-button"><?php esc_html_e( 'Deploy', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"backgroundColor":"warning","textColor":"dark","style":{"dimensions":{"width":"100%"},"elements":{"link":{"color":{"text":"var:preset|color|dark"}}}}} -->
                        <div class="wp-block-button"><a class="wp-block-button__link has-dark-color has-warning-background-color has-text-color has-background has-link-color wp-element-button"><?php esc_html_e( 'Pause', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"backgroundColor":"danger","textColor":"light","style":{"dimensions":{"width":"100%"},"elements":{"link":{"color":{"text":"var:preset|color|light"}}}}} -->
                        <div class="wp-block-button"><a class="wp-block-button__link has-light-color has-danger-background-color has-text-color has-background has-link-color wp-element-button"><?php esc_html_e( 'Rollback', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'Width Lab', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'Percentage widths turn native Buttons into card actions, mobile controls, and deliberate visual anchors.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
        <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:buttons -->
            <div class="wp-block-buttons"><!-- wp:button {"className":"has-custom-width wp-block-button__width-25","style":{"dimensions":{"width":"25%"}}} -->
                <div class="wp-block-button has-custom-width wp-block-button__width-25"><a class="wp-block-button__link wp-element-button">25%</a></div>
                <!-- /wp:button -->

                <!-- wp:button {"className":"has-custom-width wp-block-button__width-50 is-style-outline","style":{"dimensions":{"width":"50%"}}} -->
                <div class="wp-block-button has-custom-width wp-block-button__width-50 is-style-outline"><a class="wp-block-button__link wp-element-button">50%</a></div>
                <!-- /wp:button -->

                <!-- wp:button {"className":"has-custom-width wp-block-button__width-75 is-style-button-pill","style":{"dimensions":{"width":"75%"}}} -->
                <div class="wp-block-button has-custom-width wp-block-button__width-75 is-style-button-pill"><a class="wp-block-button__link wp-element-button">75%</a></div>
                <!-- /wp:button -->

                <!-- wp:button {"backgroundColor":"primary","className":"has-custom-width wp-block-button__width-100","style":{"dimensions":{"width":"100%"}}} -->
                <div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link has-primary-background-color has-background wp-element-button"><?php esc_html_e( '100% Full Width', 'systemstrap' ); ?></a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Geometry Stress', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'Short labels, long labels, punctuation, version numbers, and state language should all remain stable.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"}} -->
        <div class="wp-block-buttons"><!-- wp:button -->
            <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Go', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"className":"is-style-outline"} -->
            <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Save &amp; Continue', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"className":"is-style-button-pill"} -->
            <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'v1.0.58', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"success"} -->
            <div class="wp-block-button"><a class="wp-block-button__link has-success-background-color has-background wp-element-button"><?php esc_html_e( '✓ Approved', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"warning","textColor":"dark","style":{"elements":{"link":{"color":{"text":"var:preset|color|dark"}}}}} -->
            <div class="wp-block-button"><a class="wp-block-button__link has-dark-color has-warning-background-color has-text-color has-background has-link-color wp-element-button"><?php esc_html_e( '! Needs Review', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"danger","textColor":"light","style":{"elements":{"link":{"color":{"text":"var:preset|color|light"}}}}} -->
            <div class="wp-block-button"><a class="wp-block-button__link has-light-color has-danger-background-color has-text-color has-background has-link-color wp-element-button"><?php esc_html_e( '× Remove Permanently', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"textColor":"info","className":"is-style-outline","style":{"elements":{"link":{"color":{"text":"var:preset|color|info"}}}},"borderColor":"info"} -->
            <div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-info-color has-text-color has-link-color has-border-color has-info-border-color wp-element-button"><?php esc_html_e( '→ Open Documentation', 'systemstrap' ); ?></a></div>
            <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Equal Height Action Cards', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'Equal Heights belongs to the Columns parent. Direct Panel Footers can pin Button actions to a common baseline even when card copy varies.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Starter', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph -->
                    <p><?php esc_html_e( 'A minimal card with a short description.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer"><!-- wp:buttons -->
                        <div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline","style":{"dimensions":{"width":"100%"}}} -->
                            <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Start Free', 'systemstrap' ); ?></a></div>
                            <!-- /wp:button -->
                        </div>
                        <!-- /wp:buttons -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Professional', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph -->
                    <p><?php esc_html_e( 'More copy deliberately creates a taller content region while the action still aligns with its siblings.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:list -->
                    <ul class="wp-block-list"><!-- wp:list-item -->
                        <li><?php esc_html_e( 'Unlimited projects', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Priority support', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->
                    </ul>
                    <!-- /wp:list -->

                    <!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer"><!-- wp:buttons -->
                        <div class="wp-block-buttons"><!-- wp:button {"gradient":"accent-110","style":{"dimensions":{"width":"100%"}}} -->
                            <div class="wp-block-button"><a class="wp-block-button__link has-accent-110-gradient-background has-background wp-element-button"><?php esc_html_e( 'Choose Pro', 'systemstrap' ); ?></a></div>
                            <!-- /wp:button -->
                        </div>
                        <!-- /wp:buttons -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Enterprise', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Flat treatment, same structural contract, different visual intensity.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer"><!-- wp:buttons -->
                        <div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"info","style":{"dimensions":{"width":"100%"}}} -->
                            <div class="wp-block-button"><a class="wp-block-button__link has-info-background-color has-background wp-element-button"><?php esc_html_e( 'Contact Sales', 'systemstrap' ); ?></a></div>
                            <!-- /wp:button -->
                        </div>
                        <!-- /wp:buttons -->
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'Stacked Button Columns', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'A Flat Panel can carry several vertical Button rails at once. Columns own the side-by-side layout, each Buttons block owns its stack, and Equal Heights keeps the sibling control zones aligned.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
        <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:columns {"className":"is-style-default"} -->
            <div class="wp-block-columns is-style-default"><!-- wp:column -->
                <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Workspace', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:buttons {"layout":{"type":"flex","orientation":"vertical"}} -->
                    <div class="wp-block-buttons"><!-- wp:button {"style":{"dimensions":{"width":"100%"}}} -->
                        <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Overview', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"className":"is-style-outline","style":{"dimensions":{"width":"100%"}}} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Activity', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"className":"is-style-outline","style":{"dimensions":{"width":"100%"}}} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Members', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"className":"is-style-outline","style":{"dimensions":{"width":"100%"}}} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Settings', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:column -->

                <!-- wp:column -->
                <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Release', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:buttons {"layout":{"type":"flex","orientation":"vertical"}} -->
                    <div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"success","style":{"dimensions":{"width":"100%"}}} -->
                        <div class="wp-block-button"><a class="wp-block-button__link has-success-background-color has-background wp-element-button"><?php esc_html_e( 'Deploy', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"backgroundColor":"info","style":{"dimensions":{"width":"100%"}}} -->
                        <div class="wp-block-button"><a class="wp-block-button__link has-info-background-color has-background wp-element-button"><?php esc_html_e( 'Inspect', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"backgroundColor":"warning","textColor":"dark","style":{"dimensions":{"width":"100%"},"elements":{"link":{"color":{"text":"var:preset|color|dark"}}}}} -->
                        <div class="wp-block-button"><a class="wp-block-button__link has-dark-color has-warning-background-color has-text-color has-background has-link-color wp-element-button"><?php esc_html_e( 'Pause', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"backgroundColor":"danger","textColor":"light","style":{"dimensions":{"width":"100%"},"elements":{"link":{"color":{"text":"var:preset|color|light"}}}}} -->
                        <div class="wp-block-button"><a class="wp-block-button__link has-light-color has-danger-background-color has-text-color has-background has-link-color wp-element-button"><?php esc_html_e( 'Rollback', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:column -->

                <!-- wp:column -->
                <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Utilities', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:buttons {"layout":{"type":"flex","orientation":"vertical"}} -->
                    <div class="wp-block-buttons"><!-- wp:button {"className":"is-style-button-pill","style":{"dimensions":{"width":"100%"}}} -->
                        <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Documentation', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"className":"is-style-button-pill","style":{"dimensions":{"width":"100%"}}} -->
                        <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Patterns', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"className":"is-style-outline","style":{"dimensions":{"width":"100%"}}} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'System Status', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"className":"is-style-outline","style":{"dimensions":{"width":"100%"}}} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Support', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:column -->
            </div>
            <!-- /wp:columns -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
    <div class="wp-block-group alignwide"><!-- wp:heading {"level":3} -->
        <h3 class="wp-block-heading"><?php esc_html_e( 'Navigation Dropdown Buttons', 'systemstrap' ); ?></h3>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'System Nav Button belongs in the Button Lab because it tests button-shaped navigation without turning Navigation into Button markup. Each specimen contains a native submenu so dropdown geometry, semantic backgrounds, hover, focus, and submenu ownership can be exercised together.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"secondary-bg","layout":{"type":"constrained"}} -->
        <div class="wp-block-group is-style-system-flat-panel has-secondary-bg-background-color has-background"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center","verticalAlignment":"center","orientation":"horizontal"}} -->
            <div class="wp-block-group"><!-- wp:navigation {"overlayMenu":"never","className":"is-style-system-nav-button","layout":{"type":"flex","orientation":"horizontal"}} -->
                <!-- wp:navigation-submenu {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Button Dropdown', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#buttons","kind":"custom"} -->
                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Primary action', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#buttons","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Media examples', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#media","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Widget examples', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#widgets","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Back to top', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#overview","kind":"custom"} /-->
                <!-- /wp:navigation-submenu -->
                <!-- /wp:navigation -->

                <!-- wp:navigation {"backgroundColor":"secondary","overlayMenu":"never","className":"is-style-system-nav-button","layout":{"type":"flex","justifyContent":"left"}} -->
                <!-- wp:navigation-submenu {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Button Dropdown', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#buttons","kind":"custom"} -->
                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Primary action', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#buttons","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Media examples', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#media","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Widget examples', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#widgets","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Back to top', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#overview","kind":"custom"} /-->
                <!-- /wp:navigation-submenu -->
                <!-- /wp:navigation -->

                <!-- wp:navigation {"backgroundColor":"success","overlayMenu":"never","className":"is-style-system-nav-button","layout":{"type":"flex","justifyContent":"left"}} -->
                <!-- wp:navigation-submenu {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Button Dropdown', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#buttons","kind":"custom"} -->
                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Primary action', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#buttons","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Media examples', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#media","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Widget examples', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#widgets","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Back to top', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#overview","kind":"custom"} /-->
                <!-- /wp:navigation-submenu -->
                <!-- /wp:navigation -->
            </div>
            <!-- /wp:group -->

            <!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
            <div class="wp-block-group"><!-- wp:navigation {"backgroundColor":"info","overlayMenu":"never","className":"is-style-system-nav-button","layout":{"type":"flex","justifyContent":"left"}} -->
                <!-- wp:navigation-submenu {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Button Dropdown', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#buttons","kind":"custom"} -->
                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Primary action', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#buttons","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Media examples', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#media","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Widget examples', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#widgets","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Back to top', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#overview","kind":"custom"} /-->
                <!-- /wp:navigation-submenu -->
                <!-- /wp:navigation -->

                <!-- wp:navigation {"backgroundColor":"warning","overlayMenu":"never","className":"is-style-system-nav-button","layout":{"type":"flex","justifyContent":"left"}} -->
                <!-- wp:navigation-submenu {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Button Dropdown', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#buttons","kind":"custom"} -->
                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Primary action', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#buttons","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Media examples', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#media","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Widget examples', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#widgets","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Back to top', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#overview","kind":"custom"} /-->
                <!-- /wp:navigation-submenu -->
                <!-- /wp:navigation -->

                <!-- wp:navigation {"backgroundColor":"danger","overlayMenu":"never","className":"is-style-system-nav-button","layout":{"type":"flex","justifyContent":"left"}} -->
                <!-- wp:navigation-submenu {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Button Dropdown', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#buttons","kind":"custom"} -->
                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Primary action', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#buttons","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Media examples', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#media","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Widget examples', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#widgets","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Back to top', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#overview","kind":"custom"} /-->
                <!-- /wp:navigation-submenu -->
                <!-- /wp:navigation -->
            </div>
            <!-- /wp:group -->

            <!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
            <div class="wp-block-group"><!-- wp:navigation {"backgroundColor":"light","overlayMenu":"never","className":"is-style-system-nav-button","layout":{"type":"flex","justifyContent":"left"}} -->
                <!-- wp:navigation-submenu {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Button Dropdown', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#buttons","kind":"custom"} -->
                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Primary action', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#buttons","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Media examples', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#media","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Widget examples', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#widgets","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Back to top', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#overview","kind":"custom"} /-->
                <!-- /wp:navigation-submenu -->
                <!-- /wp:navigation -->

                <!-- wp:navigation {"backgroundColor":"dark","overlayMenu":"never","className":"is-style-system-nav-button","layout":{"type":"flex","justifyContent":"left"}} -->
                <!-- wp:navigation-submenu {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Button Dropdown', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#buttons","kind":"custom"} -->
                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Primary action', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#buttons","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Media examples', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#media","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Widget examples', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#widgets","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Back to top', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#overview","kind":"custom"} /-->
                <!-- /wp:navigation-submenu -->
                <!-- /wp:navigation -->

                <!-- wp:navigation {"textColor":"current","backgroundColor":"transparent","overlayMenu":"never","className":"is-style-system-nav-button","layout":{"type":"flex","justifyContent":"left"}} -->
                <!-- wp:navigation-submenu {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Button Dropdown', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#buttons","kind":"custom"} -->
                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Primary action', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#buttons","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Media examples', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#media","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Widget examples', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#widgets","kind":"custom"} /-->

                <!-- wp:navigation-link {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Back to top', 'systemstrap' ) ) ), 1, -1 ); ?>,"url":"#overview","kind":"custom"} /-->
                <!-- /wp:navigation-submenu -->
                <!-- /wp:navigation -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Decision Surface', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'A destructive-action composition where hierarchy comes from label, order, and semantic color.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
        <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-header has-secondary-bg-background-color has-background"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Delete project?', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->
            </div>
            <!-- /wp:group -->

            <!-- wp:paragraph -->
            <p><?php esc_html_e( 'This will permanently remove the project and its configuration. Export anything you need before continuing.', 'systemstrap' ); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right","flexWrap":"wrap"}} -->
            <div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
                <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Cancel', 'systemstrap' ); ?></a></div>
                <!-- /wp:button -->

                <!-- wp:button {"backgroundColor":"warning","textColor":"dark","style":{"elements":{"link":{"color":{"text":"var:preset|color|dark"}}}}} -->
                <div class="wp-block-button"><a class="wp-block-button__link has-dark-color has-warning-background-color has-text-color has-background has-link-color wp-element-button"><?php esc_html_e( 'Export First', 'systemstrap' ); ?></a></div>
                <!-- /wp:button -->

                <!-- wp:button {"backgroundColor":"danger","textColor":"light","style":{"elements":{"link":{"color":{"text":"var:preset|color|light"}}}}} -->
                <div class="wp-block-button"><a class="wp-block-button__link has-light-color has-danger-background-color has-text-color has-background has-link-color wp-element-button"><?php esc_html_e( 'Delete Permanently', 'systemstrap' ); ?></a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Command Deck', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'A dense application surface combining utility, primary, semantic, pill, outline, vertical, and full-width actions.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
        <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-header has-secondary-bg-background-color has-background"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
                <div class="wp-block-group"><!-- wp:group {"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>WORKSPACE // COMMAND DECK</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"level":3} -->
                        <h3 class="wp-block-heading"><?php esc_html_e( 'Release Controls', 'systemstrap' ); ?></h3>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:buttons {"fontSize":"small"} -->
                    <div class="wp-block-buttons has-custom-font-size has-small-font-size"><!-- wp:button {"className":"is-style-outline"} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Docs', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button {"className":"is-style-button-pill"} -->
                        <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Settings', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->

            <!-- wp:columns {"className":"is-style-equal-heights"} -->
            <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
                <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-flat-panel has-tertiary-bg-background-color has-background"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>CURRENT RELEASE</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading">1.0.58</h4>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph -->
                        <p><?php esc_html_e( 'All checks passed. Candidate is ready for deployment.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:buttons {"layout":{"type":"flex","orientation":"vertical"}} -->
                        <div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"success","style":{"dimensions":{"width":"100%"}}} -->
                            <div class="wp-block-button"><a class="wp-block-button__link has-success-background-color has-background wp-element-button"><?php esc_html_e( 'Deploy Release', 'systemstrap' ); ?></a></div>
                            <!-- /wp:button -->

                            <!-- wp:button {"className":"is-style-outline","style":{"dimensions":{"width":"100%"}}} -->
                            <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'View Checklist', 'systemstrap' ); ?></a></div>
                            <!-- /wp:button -->
                        </div>
                        <!-- /wp:buttons -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:column -->

                <!-- wp:column -->
                <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-flat-panel has-tertiary-bg-background-color has-background"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>OPERATIONS</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'Live controls', 'systemstrap' ); ?></h4>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph -->
                        <p><?php esc_html_e( 'Fast actions for active maintenance and rollback scenarios.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"}} -->
                        <div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"warning","textColor":"dark","className":"is-style-button-pill","style":{"elements":{"link":{"color":{"text":"var:preset|color|dark"}}}}} -->
                            <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link has-dark-color has-warning-background-color has-text-color has-background has-link-color wp-element-button"><?php esc_html_e( 'Maintenance', 'systemstrap' ); ?></a></div>
                            <!-- /wp:button -->

                            <!-- wp:button {"backgroundColor":"danger","textColor":"light","className":"is-style-button-pill","style":{"elements":{"link":{"color":{"text":"var:preset|color|light"}}}}} -->
                            <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link has-light-color has-danger-background-color has-text-color has-background has-link-color wp-element-button"><?php esc_html_e( 'Rollback', 'systemstrap' ); ?></a></div>
                            <!-- /wp:button -->

                            <!-- wp:button {"textColor":"info","className":"is-style-outline","style":{"elements":{"link":{"color":{"text":"var:preset|color|info"}}}},"borderColor":"info"} -->
                            <div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-info-color has-text-color has-link-color has-border-color has-info-border-color wp-element-button"><?php esc_html_e( 'Logs', 'systemstrap' ); ?></a></div>
                            <!-- /wp:button -->
                        </div>
                        <!-- /wp:buttons -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:column -->
            </div>
            <!-- /wp:columns -->

            <!-- wp:group {"className":"is-style-system-panel-footer","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-footer has-secondary-bg-background-color has-background"><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
                <div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
                    <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( '← Previous Release', 'systemstrap' ); ?></a></div>
                    <!-- /wp:button -->

                    <!-- wp:button {"gradient":"accent-70"} -->
                    <div class="wp-block-button"><a class="wp-block-button__link has-accent-70-gradient-background has-background wp-element-button"><?php esc_html_e( 'Open Release Console →', 'systemstrap' ); ?></a></div>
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