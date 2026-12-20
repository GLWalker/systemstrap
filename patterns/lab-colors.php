<?php

/**
 * Title: Colors Lab
 * Slug: systemstrap/lab-colors
 * Categories: systemstrap, systemstrap-labs
 * Description: A comprehensive SystemStrap Color laboratory demonstrating surface colors, semantic shade ladders, gradients, patterns, deterministic backing surfaces, contrast ownership, and layered color compositions.
 * Keywords: color, palette, semantic color, shade ladder, gradient, pattern, contrast, panel wrapper, equal heights, systemstrap, pattern lab
 * Viewport Width: 1200
 * Inserter: yes
 */

?>
<!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'SystemStrap Color Lab', 'systemstrap' ) ) ), 1, -1 ); ?>,"categories":["systemstrap-labs"],"patternName":"systemstrap/lab-colors"},"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull"><!-- wp:paragraph -->
    <p><?php esc_html_e( 'SYSTEMSTRAP DESIGN SYSTEM', 'systemstrap' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:heading {"level":1} -->
    <h1 class="wp-block-heading"><?php esc_html_e( 'Color Lab', 'systemstrap' ); ?></h1>
    <!-- /wp:heading -->

    <!-- wp:paragraph -->
    <p><?php esc_html_e( 'Canonical preset reference plus controlled color-system demonstrations. Everything on this page is built from theme.json presets or SystemStrap-generated semantic shade variables, with explicit surface ownership where contrast depends on a background.', 'systemstrap' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:tabs {"className":"is-style-system-vertical"} -->
    <div class="wp-block-tabs is-style-system-vertical"><!-- wp:tab-list {"className":"is-style-default"} -->
        <div role="tablist" class="wp-block-tab-list is-style-default"><button type="button" role="tab"><?php esc_html_e( 'Surfaces', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Ladders', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Gradients', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Patterns', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Layering', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Contrast', 'systemstrap' ); ?></button></div>
        <!-- /wp:tab-list -->

        <!-- wp:tab-panels {"className":"is-style-system-panel"} -->
        <div class="wp-block-tab-panels is-style-system-panel"><!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Surfaces', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Surface Ownership', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'Base, Contrast, Secondary, Tertiary, and semantic colors are more than swatches: they establish surface and foreground relationships. When a component intentionally owns foreground contrast, give it an explicit background so the color runtime has a deterministic surface to reason about.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Ladders', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Generated Semantic Ladders', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'Primary, Secondary, Success, Info, Warning, Danger, Light, and Dark each expose generated 10–90 shade ladders. SystemStrap uses those families for contrast-aware semantic presentation rather than treating each semantic color as a single fixed paint value.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Gradients', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Gradients Need a Surface', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'Gradients are visual paint layers, not reliable contrast surfaces by themselves. Pair a gradient with an explicit preset background such as Base or a semantic background so the composition keeps a deterministic backing surface if the gradient is translucent or pattern-based.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Patterns', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Pattern and currentColor Behavior', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php echo wp_kses_post( __( 'SystemStrap patterns use WordPress gradient presets. Some respond primarily to the backing surface while others use <code>currentColor</code>, allowing authored foreground color to become part of the pattern language. The Lab isolates both behaviors below.', 'systemstrap' ) ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Layering', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Panel Wrapper for Layered Paint', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php echo wp_kses_post( __( 'The hidden <code>is-panel-wrapper</code> helper provides canonical Panel radius without border, padding, gap, shadow, or atmosphere. Use it when a composition needs nested background, gradient, or pattern layers without turning every layer into another Panel.', 'systemstrap' ) ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Contrast', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Automatic Contrast', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'When a supported surface owns a background, SystemStrap can choose an appropriate light or dark foreground and may adjust semantic foreground shades to preserve contrast. Explicit authored foreground/background pairs remain author-owned; the Lab is designed to expose those boundaries across theme variations.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->
        </div>
        <!-- /wp:tab-panels -->
    </div>
    <!-- /wp:tabs -->

    <!-- wp:paragraph -->
    <p><?php esc_html_e( 'Use this Lab as a visual registry and stress fixture: compare surfaces, inspect generated ladders, confirm gradients keep real backing colors, and change theme variations aggressively. Color should change mood without changing ownership.', 'systemstrap' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:heading -->
    <h2 class="wp-block-heading"><?php esc_html_e( '01 — Quick reference', 'systemstrap' ); ?></h2>
    <!-- /wp:heading -->

    <!-- wp:paragraph -->
    <p><?php esc_html_e( 'Color preset reference.', 'systemstrap' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"fontSize":"small"} -->
    <p class="has-small-font-size"><?php echo wp_kses_post( __( '<code>CSS variable: --wp--preset--color--{slug}</code>', 'systemstrap' ) ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:heading {"level":3} -->
    <h3 class="wp-block-heading"><?php esc_html_e( 'Surface system', 'systemstrap' ); ?></h3>
    <!-- /wp:heading -->

    <!-- wp:columns {"className":"is-style-equal-heights"} -->
    <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"8rem"}},"backgroundColor":"base"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background" style="min-height:8rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Base/Body', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>base</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"8rem"}},"backgroundColor":"contrast"} -->
            <div class="wp-block-group is-style-system-flat-panel has-contrast-background-color has-background" style="min-height:8rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Contrast', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>contrast</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"8rem"}},"backgroundColor":"secondary-bg"} -->
            <div class="wp-block-group is-style-system-flat-panel has-secondary-bg-background-color has-background" style="min-height:8rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Secondary Body BG', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>secondary-bg</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:columns {"className":"is-style-equal-heights"} -->
    <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"8rem"}},"backgroundColor":"secondary-color"} -->
            <div class="wp-block-group is-style-system-flat-panel has-secondary-color-background-color has-background" style="min-height:8rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Secondary Body Contrast', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>secondary-color</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"8rem"}},"backgroundColor":"tertiary-bg"} -->
            <div class="wp-block-group is-style-system-flat-panel has-tertiary-bg-background-color has-background" style="min-height:8rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Tertiary Body BG', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>tertiary-bg</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"8rem"}},"backgroundColor":"tertiary-color"} -->
            <div class="wp-block-group is-style-system-flat-panel has-tertiary-color-background-color has-background" style="min-height:8rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Tertiary Body Contrast', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>tertiary-color</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:heading {"level":3} -->
    <h3 class="wp-block-heading"><?php esc_html_e( 'Accent color ladders', 'systemstrap' ); ?></h3>
    <!-- /wp:heading -->

    <!-- wp:paragraph -->
    <p><?php esc_html_e( 'Each semantic parent color is paired with its generated 10–90 ladder. The ladder runs top to bottom with no gaps: 10, 20, 30, 40, 50, 60, 70, 80, 90.', 'systemstrap' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"fontSize":"small"} -->
    <p class="has-small-font-size"><?php echo wp_kses_post( __( '<code>Parent: --wp--preset--color--{slug} · Ladder: --wp--preset--color--{slug}-{10…90}</code>', 'systemstrap' ) ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:columns {"className":"is-style-equal-heights"} -->
    <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"stretch"}} -->
            <div class="wp-block-group"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 auto;min-width:0;","border":{"radius":{"topRight":"0px","bottomRight":"0px"}}},"backgroundColor":"primary"} -->
                <div class="wp-block-group is-style-system-flat-panel has-custom-css has-primary-background-color has-background" style="border-top-right-radius:0px;border-bottom-right-radius:0px;min-height:9rem"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Primary', 'systemstrap' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph -->
                    <p>primary</p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->

                <!-- wp:group {"className":"strap-color-ladder","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
                <div class="wp-block-group strap-color-ladder"><!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-primary-10-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-primary-10-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-primary-20-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-primary-20-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-primary-30-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-primary-30-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-primary-40-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-primary-40-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-primary-50-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-primary-50-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-primary-60-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-primary-60-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-primary-70-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-primary-70-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-primary-80-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-primary-80-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-primary-90-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-primary-90-background-color"></div>
                    <!-- /wp:spacer -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"stretch"}} -->
            <div class="wp-block-group"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 auto;min-width:0;","border":{"radius":{"topRight":"0px","bottomRight":"0px"}}},"backgroundColor":"secondary"} -->
                <div class="wp-block-group is-style-system-flat-panel has-custom-css has-secondary-background-color has-background" style="border-top-right-radius:0px;border-bottom-right-radius:0px;min-height:9rem"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Secondary', 'systemstrap' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph -->
                    <p>secondary</p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->

                <!-- wp:group {"className":"strap-color-ladder","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
                <div class="wp-block-group strap-color-ladder"><!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-secondary-10-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-secondary-10-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-secondary-20-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-secondary-20-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-secondary-30-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-secondary-30-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-secondary-40-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-secondary-40-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-secondary-50-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-secondary-50-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-secondary-60-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-secondary-60-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-secondary-70-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-secondary-70-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-secondary-80-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-secondary-80-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-secondary-90-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-secondary-90-background-color"></div>
                    <!-- /wp:spacer -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"stretch"}} -->
            <div class="wp-block-group"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 auto;min-width:0;","border":{"radius":{"topRight":"0px","bottomRight":"0px"}}},"backgroundColor":"success"} -->
                <div class="wp-block-group is-style-system-flat-panel has-custom-css has-success-background-color has-background" style="border-top-right-radius:0px;border-bottom-right-radius:0px;min-height:9rem"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Success', 'systemstrap' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph -->
                    <p>success</p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->

                <!-- wp:group {"className":"strap-color-ladder","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
                <div class="wp-block-group strap-color-ladder"><!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-success-10-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-success-10-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-success-20-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-success-20-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-success-30-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-success-30-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-success-40-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-success-40-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-success-50-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-success-50-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-success-60-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-success-60-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-success-70-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-success-70-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-success-80-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-success-80-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-success-90-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-success-90-background-color"></div>
                    <!-- /wp:spacer -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"stretch"}} -->
            <div class="wp-block-group"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 auto;min-width:0;","border":{"radius":{"topRight":"0px","bottomRight":"0px"}}},"backgroundColor":"info"} -->
                <div class="wp-block-group is-style-system-flat-panel has-custom-css has-info-background-color has-background" style="border-top-right-radius:0px;border-bottom-right-radius:0px;min-height:9rem"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Info', 'systemstrap' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph -->
                    <p>info</p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->

                <!-- wp:group {"className":"strap-color-ladder","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
                <div class="wp-block-group strap-color-ladder"><!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-info-10-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-info-10-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-info-20-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-info-20-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-info-30-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-info-30-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-info-40-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-info-40-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-info-50-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-info-50-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-info-60-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-info-60-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-info-70-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-info-70-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-info-80-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-info-80-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-info-90-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-info-90-background-color"></div>
                    <!-- /wp:spacer -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:columns {"className":"is-style-equal-heights"} -->
    <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"stretch"}} -->
            <div class="wp-block-group"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 auto;min-width:0;","border":{"radius":{"topRight":"0px","bottomRight":"0px"}}},"backgroundColor":"warning"} -->
                <div class="wp-block-group is-style-system-flat-panel has-custom-css has-warning-background-color has-background" style="border-top-right-radius:0px;border-bottom-right-radius:0px;min-height:9rem"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Warning', 'systemstrap' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph -->
                    <p>warning</p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->

                <!-- wp:group {"className":"strap-color-ladder","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
                <div class="wp-block-group strap-color-ladder"><!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-warning-10-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-warning-10-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-warning-20-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-warning-20-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-warning-30-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-warning-30-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-warning-40-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-warning-40-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-warning-50-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-warning-50-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-warning-60-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-warning-60-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-warning-70-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-warning-70-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-warning-80-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-warning-80-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-warning-90-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-warning-90-background-color"></div>
                    <!-- /wp:spacer -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"stretch"}} -->
            <div class="wp-block-group"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 auto;min-width:0;","border":{"radius":{"topRight":"0px","bottomRight":"0px"}}},"backgroundColor":"danger"} -->
                <div class="wp-block-group is-style-system-flat-panel has-custom-css has-danger-background-color has-background" style="border-top-right-radius:0px;border-bottom-right-radius:0px;min-height:9rem"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Danger', 'systemstrap' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph -->
                    <p>danger</p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->

                <!-- wp:group {"className":"strap-color-ladder","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
                <div class="wp-block-group strap-color-ladder"><!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-danger-10-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-danger-10-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-danger-20-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-danger-20-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-danger-30-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-danger-30-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-danger-40-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-danger-40-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-danger-50-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-danger-50-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-danger-60-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-danger-60-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-danger-70-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-danger-70-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-danger-80-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-danger-80-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-danger-90-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-danger-90-background-color"></div>
                    <!-- /wp:spacer -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"stretch"}} -->
            <div class="wp-block-group"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 auto;min-width:0;","border":{"radius":{"topRight":"0px","bottomRight":"0px"}}},"backgroundColor":"light"} -->
                <div class="wp-block-group is-style-system-flat-panel has-custom-css has-light-background-color has-background" style="border-top-right-radius:0px;border-bottom-right-radius:0px;min-height:9rem"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Light', 'systemstrap' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph -->
                    <p>light</p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->

                <!-- wp:group {"className":"strap-color-ladder","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
                <div class="wp-block-group strap-color-ladder"><!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-light-10-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-light-10-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-light-20-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-light-20-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-light-30-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-light-30-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-light-40-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-light-40-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-light-50-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-light-50-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-light-60-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-light-60-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-light-70-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-light-70-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-light-80-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-light-80-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-light-90-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-light-90-background-color"></div>
                    <!-- /wp:spacer -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"stretch"}} -->
            <div class="wp-block-group"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 auto;min-width:0;","border":{"radius":{"topRight":"0px","bottomRight":"0px"}}},"backgroundColor":"dark"} -->
                <div class="wp-block-group is-style-system-flat-panel has-custom-css has-dark-background-color has-background" style="border-top-right-radius:0px;border-bottom-right-radius:0px;min-height:9rem"><!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Dark', 'systemstrap' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph -->
                    <p>dark</p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->

                <!-- wp:group {"className":"strap-color-ladder","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
                <div class="wp-block-group strap-color-ladder"><!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-dark-10-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-dark-10-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-dark-20-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-dark-20-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-dark-30-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-dark-30-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-dark-40-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-dark-40-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-dark-50-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-dark-50-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-dark-60-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-dark-60-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-dark-70-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-dark-70-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-dark-80-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-dark-80-background-color"></div>
                    <!-- /wp:spacer -->

                    <!-- wp:spacer {"height":"1rem","className":"strap-color-ladder__swatch has-dark-90-background-color"} -->
                    <div style="height:1rem" aria-hidden="true" class="wp-block-spacer strap-color-ladder__swatch has-dark-90-background-color"></div>
                    <!-- /wp:spacer -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:heading {"level":3} -->
    <h3 class="wp-block-heading"><?php esc_html_e( 'Contextual &amp; utility', 'systemstrap' ); ?></h3>
    <!-- /wp:heading -->

    <!-- wp:columns {"className":"is-style-equal-heights"} -->
    <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"8rem"}},"backgroundColor":"border-color"} -->
            <div class="wp-block-group is-style-system-flat-panel has-border-color-background-color has-background" style="min-height:8rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Border Color', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>border-color</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"8rem"}},"backgroundColor":"current"} -->
            <div class="wp-block-group is-style-system-flat-panel has-current-background-color has-background" style="min-height:8rem"><!-- wp:heading {"level":3,"style":{"elements":{"link":{"color":{"text":"var:preset|color|tertiary-bg"}}}},"textColor":"tertiary-bg"} -->
                <h3 class="wp-block-heading has-tertiary-bg-color has-text-color has-link-color"><?php esc_html_e( 'Current', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|tertiary-bg"}}}},"textColor":"tertiary-bg"} -->
                <p class="has-tertiary-bg-color has-text-color has-link-color">current</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"8rem"}},"backgroundColor":"current-mix"} -->
            <div class="wp-block-group is-style-system-flat-panel has-current-mix-background-color has-background" style="min-height:8rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Current Mix', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>current-mix</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:columns {"className":"is-style-equal-heights"} -->
    <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"8rem"}},"backgroundColor":"current-mix-color"} -->
            <div class="wp-block-group is-style-system-flat-panel has-current-mix-color-background-color has-background" style="min-height:8rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Current Mix Text', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>current-mix-color</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"8rem"}},"backgroundColor":"transparent"} -->
            <div class="wp-block-group is-style-system-flat-panel has-transparent-background-color has-background" style="min-height:8rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Transparent', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>transparent</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"8rem"}},"backgroundColor":"inherit"} -->
            <div class="wp-block-group is-style-system-flat-panel has-inherit-background-color has-background" style="min-height:8rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Inherit', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>inherit</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:heading -->
    <h2 class="wp-block-heading"><?php esc_html_e( '02 — Gradient system', 'systemstrap' ); ?></h2>
    <!-- /wp:heading -->

    <!-- wp:paragraph -->
    <p><?php esc_html_e( 'Gradient preset reference.', 'systemstrap' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"fontSize":"small"} -->
    <p class="has-small-font-size"><?php echo wp_kses_post( __( '<code>CSS variable: --wp--preset--gradient--{slug}</code>', 'systemstrap' ) ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:heading {"level":3} -->
    <h3 class="wp-block-heading"><?php esc_html_e( 'Core gradients', 'systemstrap' ); ?></h3>
    <!-- /wp:heading -->

    <!-- wp:columns {"className":"is-style-equal-heights"} -->
    <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"absolute-01"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-absolute-01-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Absolute: Gradient', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>absolute-01</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"absolute-02"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-absolute-02-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Absolute: Gradient Alt', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>absolute-02</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"absolute-03"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-absolute-03-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Absolute: Body', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>absolute-03</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"absolute-04"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-absolute-04-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Absolute: Element', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>absolute-04</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:heading {"level":3} -->
    <h3 class="wp-block-heading"><?php esc_html_e( 'Accent families', 'systemstrap' ); ?></h3>
    <!-- /wp:heading -->

    <!-- wp:columns {"className":"is-style-equal-heights"} -->
    <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
        <div class="wp-block-column"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Primary', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"accent-10"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-accent-10-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Accent: Primary', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>accent-10</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->

            <!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"accent-20"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-accent-20-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Accent: Primary Alt', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>accent-20</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Secondary', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"accent-30"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-accent-30-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Accent: Secondary', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>accent-30</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->

            <!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"accent-40"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-accent-40-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Accent: Secondary Alt', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>accent-40</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Success', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"accent-50"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-accent-50-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Accent: Success', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>accent-50</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->

            <!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"accent-60"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-accent-60-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Accent: Success Alt', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>accent-60</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Info', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"accent-70"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-accent-70-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Accent: Info', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>accent-70</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->

            <!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"accent-80"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-accent-80-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Accent: Info Alt', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>accent-80</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:columns {"className":"is-style-equal-heights"} -->
    <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
        <div class="wp-block-column"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Warning', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"accent-90"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-accent-90-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Accent: Warning', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>accent-90</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->

            <!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"accent-100"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-accent-100-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Accent: Warning Alt', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>accent-100</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Danger', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"accent-110"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-accent-110-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Accent: Danger', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>accent-110</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->

            <!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"accent-120"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-accent-120-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Accent: Danger Alt', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>accent-120</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Light', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"accent-130"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-accent-130-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Accent: Light', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>accent-130</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->

            <!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"accent-140"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-accent-140-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Accent: Light Alt', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>accent-140</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Dark', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"accent-150"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-accent-150-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Accent: Dark', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>accent-150</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->

            <!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"accent-160"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-accent-160-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Accent: Dark Alt', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>accent-160</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:heading -->
    <h2 class="wp-block-heading"><?php esc_html_e( '03 — Pattern registry', 'systemstrap' ); ?></h2>
    <!-- /wp:heading -->

    <!-- wp:paragraph -->
    <p><?php esc_html_e( 'Pattern presets use the same WordPress gradient variable form.', 'systemstrap' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"fontSize":"small"} -->
    <p class="has-small-font-size"><?php echo wp_kses_post( __( '<code>CSS variable: --wp--preset--gradient--{slug}</code>', 'systemstrap' ) ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:heading {"level":3} -->
    <h3 class="wp-block-heading"><?php esc_html_e( 'Expressive patterns', 'systemstrap' ); ?></h3>
    <!-- /wp:heading -->

    <!-- wp:columns {"className":"is-style-equal-heights"} -->
    <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"12rem"}},"gradient":"pattern-10"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-pattern-10-gradient-background has-background" style="min-height:12rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Pattern: Starburst', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>pattern-10</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"12rem"}},"gradient":"pattern-20"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-pattern-20-gradient-background has-background" style="min-height:12rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Pattern: Starburst Alt', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>pattern-20</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"12rem"}},"gradient":"pattern-30"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-pattern-30-gradient-background has-background" style="min-height:12rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Pattern: Spiral Ring', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>pattern-30</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"12rem"}},"gradient":"pattern-40"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-pattern-40-gradient-background has-background" style="min-height:12rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Pattern: Spiral Ring Alt', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>pattern-40</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:columns {"className":"is-style-equal-heights"} -->
    <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"12rem"}},"gradient":"pattern-41"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-pattern-41-gradient-background has-background" style="min-height:12rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Pattern: Compass', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>pattern-41</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"12rem"}},"gradient":"pattern-42"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-pattern-42-gradient-background has-background" style="min-height:12rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Pattern: Compass Alt', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>pattern-42</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"12rem"}},"gradient":"pattern-50"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-pattern-50-gradient-background has-background" style="min-height:12rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Pattern: Topographic Lines', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>pattern-50</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"12rem"}},"gradient":"pattern-60"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-pattern-60-gradient-background has-background" style="min-height:12rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Pattern: Topographic Lines Alt', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>pattern-60</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:columns {"className":"is-style-equal-heights"} -->
    <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"6rem"}},"gradient":"pattern-70"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-pattern-70-gradient-background has-background" style="min-height:6rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Pattern: Wood Grain', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>pattern-70</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"6rem"}},"gradient":"pattern-80"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-pattern-80-gradient-background has-background" style="min-height:6rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Pattern: Wood Grain Alt', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>pattern-80</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:heading {"level":3} -->
    <h3 class="wp-block-heading"><?php esc_html_e( 'Practical textures', 'systemstrap' ); ?></h3>
    <!-- /wp:heading -->

    <!-- wp:columns {"className":"is-style-equal-heights"} -->
    <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"pattern-90"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-pattern-90-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Texture: Fine Grain', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>pattern-90</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"pattern-100"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-pattern-100-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Texture: Pressed Paper', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>pattern-100</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"pattern-110"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-pattern-110-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Texture: Woven Linen', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>pattern-110</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"pattern-120"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-pattern-120-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Texture: Blueprint Grid', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>pattern-120</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:columns {"className":"is-style-equal-heights"} -->
    <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"pattern-130"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-pattern-130-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Texture: Carbon Fiber', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>pattern-130</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"pattern-140"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-pattern-140-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Texture: Low Poly', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>pattern-140</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"pattern-150"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-pattern-150-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Texture: Terrazzo', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>pattern-150</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"pattern-160"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-pattern-160-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Texture: Dark Brushed Metal', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>pattern-160</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:columns {"className":"is-style-equal-heights"} -->
    <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"pattern-170"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-pattern-170-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Texture: Dot Matrix', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>pattern-170</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"pattern-180"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-pattern-180-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Texture: Honeycomb', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>pattern-180</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"pattern-190"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-pattern-190-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Texture: Cabinet Mesh', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>pattern-190</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"10rem"}},"gradient":"pattern-200"} -->
            <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-pattern-200-gradient-background has-background" style="min-height:10rem"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Texture: Brickwork', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>pattern-200</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:heading -->
    <h2 class="wp-block-heading"><?php esc_html_e( '04 — Layered surface recipes', 'systemstrap' ); ?></h2>
    <!-- /wp:heading -->

    <!-- wp:paragraph -->
    <p><?php echo wp_kses_post( __( 'These specimens use <code>is-panel-wrapper</code> as a neutral paint carrier. The wrapper contributes canonical Panel radius but no border, padding, gap, shadow, or System Panel atmosphere, so each visible layer comes from authored color, gradient, and pattern choices.', 'systemstrap' ) ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:columns {"className":"is-style-equal-heights"} -->
    <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-panel-wrapper has-tertiary-bg-background-color is-style-default","style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"textColor":"contrast","layout":{"type":"constrained"},"gradient":"pattern-200"} -->
            <div class="wp-block-group is-panel-wrapper has-tertiary-bg-background-color is-style-default has-contrast-color has-text-color has-link-color has-pattern-200-gradient-background has-background"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"elements":{"link":{"color":{"text":"var:preset|color|danger"}}}},"textColor":"danger","layout":{"type":"constrained"},"gradient":"pattern-90"} -->
                <div class="wp-block-group is-style-system-flat-panel has-danger-color has-text-color has-link-color has-pattern-90-gradient-background has-background"><!-- wp:heading {"level":4,"className":"is-style-system-badge","style":{"elements":{"link":{"color":{"text":"var:preset|color|current-mix-color"}}}},"textColor":"current-mix-color"} -->
                    <h4 class="wp-block-heading is-style-system-badge has-current-mix-color-color has-text-color has-link-color"><mark style="background-color:#C1403B" class="has-inline-color has-light-color"><?php esc_html_e( 'Brick', 'systemstrap' ); ?></mark> <mark style="background-color:#fcb900" class="has-inline-color has-dark-color"><?php esc_html_e( 'Stack', 'systemstrap' ); ?></mark></h4>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|tertiary-color"}}}},"textColor":"tertiary-color","fontSize":"small"} -->
                    <p class="has-tertiary-color-color has-text-color has-link-color has-small-font-size"><?php esc_html_e( 'Tertiary backing + Brickwork Grad → Danger text + Fine Grain Flat Panel → P + Tertiary text.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-panel-wrapper has-base-background-color","style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"textColor":"contrast","layout":{"type":"constrained"},"gradient":"pattern-90"} -->
            <div class="wp-block-group is-panel-wrapper has-base-background-color has-contrast-color has-text-color has-link-color has-pattern-90-gradient-background has-background"><!-- wp:group {"className":"is-style-system-panel","style":{"elements":{"link":{"color":{"text":"var:preset|color|info"}}}},"textColor":"info","layout":{"type":"constrained"},"gradient":"pattern-30"} -->
                <div class="wp-block-group is-style-system-panel has-info-color has-text-color has-link-color has-pattern-30-gradient-background has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Pattern + Atmosphere', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Base backing + Fine Grain → Info text + Spiral Ring System Panel.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-panel-wrapper has-base-background-color","style":{"elements":{"link":{"color":{"text":"var:preset|color|danger"}}}},"textColor":"danger","layout":{"type":"constrained"},"gradient":"pattern-70"} -->
            <div class="wp-block-group is-panel-wrapper has-base-background-color has-danger-color has-text-color has-link-color has-pattern-70-gradient-background has-background"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"elements":{"link":{"color":{"text":"var:preset|color|tertiary-color"}}}},"textColor":"tertiary-color","layout":{"type":"constrained"},"gradient":"pattern-120"} -->
                <div class="wp-block-group is-style-system-flat-panel has-tertiary-color-color has-text-color has-link-color has-pattern-120-gradient-background has-background"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'currentColor Layer', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Base backing + Danger-driven Topographic → Tertiary text + Blueprint Flat Panel.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:columns {"className":"is-style-equal-heights"} -->
    <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-panel-wrapper has-secondary-bg-background-color","style":{"elements":{"link":{"color":{"text":"var:preset|color|secondary-color"}}}},"textColor":"secondary-color","layout":{"type":"constrained"},"gradient":"pattern-20"} -->
            <div class="wp-block-group is-panel-wrapper has-secondary-bg-background-color has-secondary-color-color has-text-color has-link-color has-pattern-20-gradient-background has-background"><!-- wp:group {"className":"is-panel-wrapper","style":{"elements":{"link":{"color":{"text":"var:preset|color|tertiary-color"}}}},"textColor":"tertiary-color","layout":{"type":"constrained"},"gradient":"pattern-120"} -->
                <div class="wp-block-group is-panel-wrapper has-tertiary-color-color has-text-color has-link-color has-pattern-120-gradient-background has-background"><!-- wp:group {"className":"is-panel-wrapper","style":{"elements":{"link":{"color":{"text":"var:preset|color|info"}}}},"textColor":"info","layout":{"type":"constrained"},"gradient":"pattern-90"} -->
                    <div class="wp-block-group is-panel-wrapper has-info-color has-text-color has-link-color has-pattern-90-gradient-background has-background"><!-- wp:group {"className":"is-style-system-panel","style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"textColor":"contrast","layout":{"type":"constrained"},"gradient":"pattern-30"} -->
                        <div class="wp-block-group is-style-system-panel has-contrast-color has-text-color has-link-color has-pattern-30-gradient-background has-background"><!-- wp:heading {"level":4} -->
                            <h4 class="wp-block-heading"><?php esc_html_e( 'Four-Layer Signal Stack', 'systemstrap' ); ?></h4>
                            <!-- /wp:heading -->

                            <!-- wp:paragraph {"fontSize":"small"} -->
                            <p class="has-small-font-size"><?php esc_html_e( 'Secondary backing + Pattern → Tertiary Blueprint → Info Fine Grain → Contrast Spiral System Panel.', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->

                            <!-- wp:paragraph -->
                            <p><?php esc_html_e( 'One backing surface carries the composition. Each layer above it contributes transparent pattern paint and a new foreground context without covering the layers beneath.', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-panel-wrapper has-tertiary-bg-background-color","style":{"elements":{"link":{"color":{"text":"var:preset|color|tertiary-color"}}}},"textColor":"tertiary-color","layout":{"type":"constrained"},"gradient":"pattern-200"} -->
            <div class="wp-block-group is-panel-wrapper has-tertiary-bg-background-color has-tertiary-color-color has-text-color has-link-color has-pattern-200-gradient-background has-background"><!-- wp:group {"className":"is-panel-wrapper","style":{"elements":{"link":{"color":{"text":"var:preset|color|vivid-cyan-blue"}}}},"textColor":"vivid-cyan-blue","layout":{"type":"constrained"},"gradient":"pattern-70"} -->
                <div class="wp-block-group is-panel-wrapper has-vivid-cyan-blue-color has-text-color has-link-color has-pattern-70-gradient-background has-background"><!-- wp:group {"className":"is-panel-wrapper","style":{"elements":{"link":{"color":{"text":"var:preset|color|vivid-purple"}}}},"textColor":"vivid-purple","layout":{"type":"constrained"},"gradient":"pattern-90"} -->
                    <div class="wp-block-group is-panel-wrapper has-vivid-purple-color has-text-color has-link-color has-pattern-90-gradient-background has-background"><!-- wp:group {"className":"is-panel-wrapper","style":{"elements":{"link":{"color":{"text":"var:preset|color|info"}}}},"textColor":"info","layout":{"type":"constrained"},"gradient":"pattern-120"} -->
                        <div class="wp-block-group is-panel-wrapper has-info-color has-text-color has-link-color has-pattern-120-gradient-background has-background"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"elements":{"link":{"color":{"text":"var:preset|color|tertiary-color"}}}},"textColor":"tertiary-color","layout":{"type":"constrained"},"gradient":"pattern-30"} -->
                            <div class="wp-block-group is-style-system-flat-panel has-tertiary-color-color has-text-color has-link-color has-pattern-30-gradient-background has-background"><!-- wp:heading {"level":4} -->
                                <h4 class="wp-block-heading"><?php esc_html_e( 'Maximum Layer Stress Test', 'systemstrap' ); ?></h4>
                                <!-- /wp:heading -->

                                <!-- wp:paragraph {"fontSize":"small"} -->
                                <p class="has-small-font-size"><?php esc_html_e( 'Tertiary backing + Brickwork / Tertiary text → Topographic / WP Blue text → Fine Grain / WP Purple text → Blueprint / Info text → Spiral Flat Panel / Tertiary text → Fine Grain Footer / Light Green text → Fine Grain inner Group / Amber text → Paragraph / Tertiary text.', 'systemstrap' ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:group {"className":"is-style-system-panel-footer","style":{"elements":{"link":{"color":{"text":"var:preset|color|light-green-cyan"}}}},"textColor":"light-green-cyan","layout":{"type":"constrained"},"gradient":"pattern-90"} -->
                                <div class="wp-block-group is-style-system-panel-footer has-light-green-cyan-color has-text-color has-link-color has-pattern-90-gradient-background has-background"><!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|luminous-vivid-amber"}}}},"textColor":"luminous-vivid-amber","layout":{"type":"constrained"},"gradient":"pattern-90"} -->
                                    <div class="wp-block-group has-luminous-vivid-amber-color has-text-color has-link-color has-pattern-90-gradient-background has-background"><!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|tertiary-color"}}}},"textColor":"tertiary-color"} -->
                                        <p class="has-tertiary-color-color has-text-color has-link-color"><?php esc_html_e( 'One backing surface carries the stack. Every layer above it contributes transparent pattern paint and a new foreground context without covering the layers beneath.', 'systemstrap' ); ?></p>
                                        <!-- /wp:paragraph -->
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
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:heading -->
    <h2 class="wp-block-heading"><?php esc_html_e( '05 — Expressive pattern behavior', 'systemstrap' ); ?></h2>
    <!-- /wp:heading -->

    <!-- wp:paragraph -->
    <p><?php esc_html_e( 'Two controlled tests: Starburst keeps its text treatment unchanged while only the semantic background changes. Spiral Ring keeps the default Flat surface while only the text/currentColor context changes.', 'systemstrap' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:heading {"level":3} -->
    <h3 class="wp-block-heading"><?php esc_html_e( 'Starburst — background response', 'systemstrap' ); ?></h3>
    <!-- /wp:heading -->

    <!-- wp:paragraph {"fontSize":"small"} -->
    <p class="has-small-font-size"><?php echo wp_kses_post( __( '<code>Pattern: --wp--preset--gradient--pattern-10 · Background: --wp--preset--color--{slug}</code>', 'systemstrap' ) ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
    <div class="wp-block-group"><!-- wp:group {"className":"is-style-system-flat-panel has-primary-background-color","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 calc(25% - var(--wp--preset--spacing--10));min-width:9rem;"},"gradient":"pattern-10"} -->
        <div class="wp-block-group is-style-system-flat-panel has-custom-css has-primary-background-color has-pattern-10-gradient-background has-background" style="min-height:9rem"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Starburst / Primary', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>pattern-10</p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph -->
            <p>primary</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"is-style-system-flat-panel has-secondary-background-color","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 calc(25% - var(--wp--preset--spacing--10));min-width:9rem;"},"gradient":"pattern-10"} -->
        <div class="wp-block-group is-style-system-flat-panel has-custom-css has-secondary-background-color has-pattern-10-gradient-background has-background" style="min-height:9rem"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Starburst / Secondary', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>pattern-10</p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph -->
            <p>secondary</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"is-style-system-flat-panel has-success-background-color","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 calc(25% - var(--wp--preset--spacing--10));min-width:9rem;"},"gradient":"pattern-10"} -->
        <div class="wp-block-group is-style-system-flat-panel has-custom-css has-success-background-color has-pattern-10-gradient-background has-background" style="min-height:9rem"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Starburst / Success', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>pattern-10</p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph -->
            <p>success</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"is-style-system-flat-panel has-info-background-color","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 calc(25% - var(--wp--preset--spacing--10));min-width:9rem;"},"gradient":"pattern-10"} -->
        <div class="wp-block-group is-style-system-flat-panel has-custom-css has-info-background-color has-pattern-10-gradient-background has-background" style="min-height:9rem"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Starburst / Info', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>pattern-10</p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph -->
            <p>info</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"is-style-system-flat-panel has-warning-background-color","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 calc(25% - var(--wp--preset--spacing--10));min-width:9rem;"},"gradient":"pattern-10"} -->
        <div class="wp-block-group is-style-system-flat-panel has-custom-css has-warning-background-color has-pattern-10-gradient-background has-background" style="min-height:9rem"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Starburst / Warning', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>pattern-10</p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph -->
            <p>warning</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"is-style-system-flat-panel has-danger-background-color","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 calc(25% - var(--wp--preset--spacing--10));min-width:9rem;"},"gradient":"pattern-10"} -->
        <div class="wp-block-group is-style-system-flat-panel has-custom-css has-danger-background-color has-pattern-10-gradient-background has-background" style="min-height:9rem"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Starburst / Danger', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>pattern-10</p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph -->
            <p>danger</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"is-style-system-flat-panel has-light-background-color","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 calc(25% - var(--wp--preset--spacing--10));min-width:9rem;"},"gradient":"pattern-10"} -->
        <div class="wp-block-group is-style-system-flat-panel has-custom-css has-light-background-color has-pattern-10-gradient-background has-background" style="min-height:9rem"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Starburst / Light', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>pattern-10</p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph -->
            <p>light</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"is-style-system-flat-panel has-dark-background-color","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 calc(25% - var(--wp--preset--spacing--10));min-width:9rem;"},"gradient":"pattern-10"} -->
        <div class="wp-block-group is-style-system-flat-panel has-custom-css has-dark-background-color has-pattern-10-gradient-background has-background" style="min-height:9rem"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Starburst / Dark', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>pattern-10</p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph -->
            <p>dark</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->

    <!-- wp:heading {"level":3} -->
    <h3 class="wp-block-heading"><?php esc_html_e( 'Spiral Ring — text/currentColor response', 'systemstrap' ); ?></h3>
    <!-- /wp:heading -->

    <!-- wp:paragraph {"fontSize":"small"} -->
    <p class="has-small-font-size"><?php echo wp_kses_post( __( '<code>Pattern: --wp--preset--gradient--pattern-30 · Text: --wp--preset--color--{slug}</code>', 'systemstrap' ) ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
    <div class="wp-block-group"><!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 calc(25% - var(--wp--preset--spacing--10));min-width:9rem;"},"textColor":"primary","gradient":"pattern-30"} -->
        <div class="wp-block-group is-style-system-flat-panel has-custom-css has-primary-color has-base-background-color has-text-color has-pattern-30-gradient-background has-background" style="min-height:9rem"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Spiral Ring / Primary', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>pattern-30</p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph -->
            <p>primary</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 calc(25% - var(--wp--preset--spacing--10));min-width:9rem;"},"textColor":"secondary","gradient":"pattern-30"} -->
        <div class="wp-block-group is-style-system-flat-panel has-custom-css has-secondary-color has-base-background-color has-text-color has-pattern-30-gradient-background has-background" style="min-height:9rem"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Spiral Ring / Secondary', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>pattern-30</p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph -->
            <p>secondary</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 calc(25% - var(--wp--preset--spacing--10));min-width:9rem;"},"textColor":"success","gradient":"pattern-30"} -->
        <div class="wp-block-group is-style-system-flat-panel has-custom-css has-success-color has-base-background-color has-text-color has-pattern-30-gradient-background has-background" style="min-height:9rem"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Spiral Ring / Success', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>pattern-30</p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph -->
            <p>success</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 calc(25% - var(--wp--preset--spacing--10));min-width:9rem;"},"textColor":"info","gradient":"pattern-30"} -->
        <div class="wp-block-group is-style-system-flat-panel has-custom-css has-info-color has-base-background-color has-text-color has-pattern-30-gradient-background has-background" style="min-height:9rem"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Spiral Ring / Info', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>pattern-30</p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph -->
            <p>info</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 calc(25% - var(--wp--preset--spacing--10));min-width:9rem;"},"textColor":"warning","gradient":"pattern-30"} -->
        <div class="wp-block-group is-style-system-flat-panel has-custom-css has-warning-color has-base-background-color has-text-color has-pattern-30-gradient-background has-background" style="min-height:9rem"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Spiral Ring / Warning', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>pattern-30</p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph -->
            <p>warning</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 calc(25% - var(--wp--preset--spacing--10));min-width:9rem;"},"textColor":"danger","gradient":"pattern-30"} -->
        <div class="wp-block-group is-style-system-flat-panel has-custom-css has-danger-color has-base-background-color has-text-color has-pattern-30-gradient-background has-background" style="min-height:9rem"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Spiral Ring / Danger', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>pattern-30</p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph -->
            <p>danger</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 calc(25% - var(--wp--preset--spacing--10));min-width:9rem;"},"backgroundColor":"base","textColor":"light","gradient":"pattern-30"} -->
        <div class="wp-block-group is-style-system-flat-panel has-custom-css has-light-color has-base-background-color has-text-color has-background has-pattern-30-gradient-background" style="min-height:9rem"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Spiral Ring / Light', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>pattern-30</p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph -->
            <p>light</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"is-style-system-flat-panel has-base-background-color","style":{"dimensions":{"minHeight":"9rem"},"css":"flex:1 1 calc(25% - var(--wp--preset--spacing--10));min-width:9rem;"},"textColor":"dark","gradient":"pattern-30"} -->
        <div class="wp-block-group is-style-system-flat-panel has-custom-css has-dark-color has-base-background-color has-text-color has-pattern-30-gradient-background has-background" style="min-height:9rem"><!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading"><?php esc_html_e( 'Spiral Ring / Dark', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>pattern-30</p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph -->
            <p>dark</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->

    <!-- wp:heading -->
    <h2 class="wp-block-heading"><?php esc_html_e( '06 — Composition lab', 'systemstrap' ); ?></h2>
    <!-- /wp:heading -->

    <!-- wp:paragraph -->
    <p><?php esc_html_e( 'Cockpit-inspired specimens push the same SystemStrap tokens into layered interfaces: pattern surfaces, generated ladder gradients, semantic status colors, telemetry displays, and nested Flat surfaces. These are compositions, not additional presets.', 'systemstrap' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"fontSize":"small"} -->
    <p class="has-small-font-size"><?php echo wp_kses_post( __( '<code>Color ladders: --wp--preset--color--{slug}-{10…90} · Patterns: --wp--preset--gradient--{slug} · Shadows: --wp--preset--color--{slug}-shadow-rgb</code>', 'systemstrap' ) ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"}}}} -->
    <div class="wp-block-columns"><!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"36rem"},"css":"background-color:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddark);box-shadow:inset 0 0 58px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dprimary-shadow-rgb),.12);","spacing":{"blockGap":"var:preset|spacing|20"}},"backgroundColor":"dark","textColor":"light","gradient":"pattern-160"} -->
            <div class="wp-block-group is-style-system-flat-panel has-custom-css has-light-color has-pattern-160-gradient-background has-dark-background-color has-text-color has-background" style="min-height:36rem"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|10"}}}} -->
                <div class="wp-block-columns"><!-- wp:column {"width":"70%"} -->
                    <div class="wp-block-column" style="flex-basis:70%"><!-- wp:heading -->
                        <h2 class="wp-block-heading"><?php esc_html_e( 'Primary Signal', 'systemstrap' ); ?></h2>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column {"width":"30%"} -->
                    <div class="wp-block-column" style="flex-basis:30%"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.25rem"},"css":"background:linear-gradient(180deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dprimary-70),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dprimary-40));box-shadow:0 0 14px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dprimary-shadow-rgb),.32);text-align:center;"},"borderColor":"primary"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-primary-border-color has-custom-css" style="min-height:3.25rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'SYSTEM NOMINAL', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->
                </div>
                <!-- /wp:columns -->

                <!-- wp:paragraph {"style":{"css":"margin:0;font-family:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dfont-family\u002d\u002dmonospace);opacity:.78;"},"textColor":"light","fontSize":"small"} -->
                <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'dark + pattern-160 + primary ladder', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"12rem"},"css":"background-color:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddark-20);box-shadow:inset 0 0 48px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dprimary-shadow-rgb),.18);"},"backgroundColor":"dark","textColor":"light","gradient":"pattern-120"} -->
                <div class="wp-block-group is-style-system-flat-panel has-custom-css has-light-color has-pattern-120-gradient-background has-dark-background-color has-text-color has-background" style="min-height:12rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.10em;"},"textColor":"light","fontSize":"small"} -->
                    <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'SIGNAL DISPLAY', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Primary / Vector', 'systemstrap' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"}}}} -->
                    <div class="wp-block-columns"><!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","style":{"dimensions":{"minHeight":"5rem"},"css":"background-color:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddark-20);box-shadow:inset 0 0 24px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dprimary-shadow-rgb),.14);"}} -->
                            <div class="wp-block-group is-style-system-panel has-custom-css" style="min-height:5rem"><!-- wp:paragraph {"style":{"css":"margin:0;opacity:.68;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                                <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'HEADING', 'systemstrap' ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:paragraph {"style":{"css":"margin:.35rem 0 0;font-family:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dfont-family\u002d\u002dmonospace);font-weight:800;"},"textColor":"primary"} -->
                                <p class="has-custom-css has-primary-color has-text-color">270°</p>
                                <!-- /wp:paragraph -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:column -->

                        <!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","style":{"dimensions":{"minHeight":"5rem"},"css":"background-color:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddark-20);box-shadow:inset 0 0 24px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dinfo-shadow-rgb),.14);"}} -->
                            <div class="wp-block-group is-style-system-panel has-custom-css" style="min-height:5rem"><!-- wp:paragraph {"style":{"css":"margin:0;opacity:.68;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                                <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'SIGNAL', 'systemstrap' ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:paragraph {"style":{"css":"margin:.35rem 0 0;font-family:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dfont-family\u002d\u002dmonospace);font-weight:800;"},"textColor":"info"} -->
                                <p class="has-custom-css has-info-color has-text-color">88.4</p>
                                <!-- /wp:paragraph -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:column -->

                        <!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","style":{"dimensions":{"minHeight":"5rem"},"css":"background-color:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddark-20);box-shadow:inset 0 0 24px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsuccess-shadow-rgb),.14);"}} -->
                            <div class="wp-block-group is-style-system-panel has-custom-css" style="min-height:5rem"><!-- wp:paragraph {"style":{"css":"margin:0;opacity:.68;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                                <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'LOCK', 'systemstrap' ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:paragraph {"style":{"css":"margin:.35rem 0 0;font-family:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dfont-family\u002d\u002dmonospace);font-weight:800;"},"textColor":"success"} -->
                                <p class="has-custom-css has-success-color has-text-color"><?php esc_html_e( 'YES', 'systemstrap' ); ?></p>
                                <!-- /wp:paragraph -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:column -->
                    </div>
                    <!-- /wp:columns -->
                </div>
                <!-- /wp:group -->

                <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|10"}}}} -->
                <div class="wp-block-columns"><!-- wp:column -->
                    <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.25rem"},"css":"background:linear-gradient(180deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsuccess-70),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsuccess-40));box-shadow:0 0 14px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsuccess-shadow-rgb),.32);text-align:center;"},"borderColor":"success"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-success-border-color has-custom-css" style="min-height:3.25rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'NAV', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column -->
                    <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.25rem"},"css":"background:linear-gradient(180deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dprimary-70),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dprimary-40));box-shadow:0 0 14px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dprimary-shadow-rgb),.32);text-align:center;"},"borderColor":"primary"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-primary-border-color has-custom-css" style="min-height:3.25rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'MODE', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column -->
                    <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.25rem"},"css":"background:linear-gradient(180deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dwarning-30),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dwarning-20));box-shadow:0 0 14px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dwarning-shadow-rgb),.32);text-align:center;"},"borderColor":"warning"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-warning-border-color has-custom-css" style="min-height:3.25rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'AUX', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->
                </div>
                <!-- /wp:columns -->

                <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|10"}}}} -->
                <div class="wp-block-columns"><!-- wp:column -->
                    <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.5rem"},"css":"background:linear-gradient(90deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dprimary-30),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dprimary-70));box-shadow:0 0 16px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dprimary-shadow-rgb),.28);"},"borderColor":"primary"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-primary-border-color has-custom-css" style="min-height:3.5rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.06em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'PRIMARY 30→70', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column -->
                    <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.5rem"},"css":"background:linear-gradient(90deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dinfo-30),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dinfo-70));box-shadow:0 0 16px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dinfo-shadow-rgb),.28);"},"borderColor":"info"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-info-border-color has-custom-css" style="min-height:3.5rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.06em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'INFO 30→70', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->
                </div>
                <!-- /wp:columns -->

                <!-- wp:group {"style":{"dimensions":{"minHeight":"3.25rem"},"css":"display:flex;align-items:center;justify-content:center;"},"gradient":"pattern-190"} -->
                <div class="wp-block-group has-custom-css has-pattern-190-gradient-background has-background" style="min-height:3.25rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.12em;text-align:center;"},"textColor":"light","fontSize":"small"} -->
                    <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'SYSTEMSTRAP // COLOR SYSTEM', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"36rem"},"css":"background-color:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddark);box-shadow:inset 0 0 58px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsuccess-shadow-rgb),.12);","spacing":{"blockGap":"var:preset|spacing|20"}},"backgroundColor":"dark","textColor":"light","gradient":"pattern-190"} -->
            <div class="wp-block-group is-style-system-flat-panel has-custom-css has-light-color has-pattern-190-gradient-background has-dark-background-color has-text-color has-background" style="min-height:36rem"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|10"}}}} -->
                <div class="wp-block-columns"><!-- wp:column {"width":"70%"} -->
                    <div class="wp-block-column" style="flex-basis:70%"><!-- wp:heading -->
                        <h2 class="wp-block-heading"><?php esc_html_e( 'Success Navigation', 'systemstrap' ); ?></h2>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column {"width":"30%"} -->
                    <div class="wp-block-column" style="flex-basis:30%"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.25rem"},"css":"background:linear-gradient(180deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsuccess-70),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsuccess-40));box-shadow:0 0 14px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsuccess-shadow-rgb),.32);text-align:center;"},"borderColor":"success"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-success-border-color has-custom-css" style="min-height:3.25rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'SYSTEM NOMINAL', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->
                </div>
                <!-- /wp:columns -->

                <!-- wp:paragraph {"style":{"css":"margin:0;font-family:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dfont-family\u002d\u002dmonospace);opacity:.78;"},"textColor":"light","fontSize":"small"} -->
                <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'dark + pattern-190 + success ladder', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"12rem"},"css":"background-color:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddark-20);box-shadow:inset 0 0 48px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsuccess-shadow-rgb),.18);"},"backgroundColor":"dark","textColor":"light","gradient":"pattern-41"} -->
                <div class="wp-block-group is-style-system-flat-panel has-custom-css has-light-color has-pattern-41-gradient-background has-dark-background-color has-text-color has-background" style="min-height:12rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.10em;"},"textColor":"light","fontSize":"small"} -->
                    <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'NAVIGATION DISPLAY', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Success / Compass', 'systemstrap' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|10"}}}} -->
                    <div class="wp-block-columns"><!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"5rem"},"css":"background-color:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddark-20);box-shadow:inset 0 0 24px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsuccess-shadow-rgb),.14);"}} -->
                            <div class="wp-block-group is-style-system-flat-panel has-custom-css" style="min-height:5rem"><!-- wp:paragraph {"style":{"css":"margin:0;opacity:.68;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                                <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'COURSE', 'systemstrap' ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:paragraph {"style":{"css":"margin:.35rem 0 0;font-family:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dfont-family\u002d\u002dmonospace);font-weight:800;"},"textColor":"success"} -->
                                <p class="has-custom-css has-success-color has-text-color">122.8</p>
                                <!-- /wp:paragraph -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:column -->

                        <!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"5rem"},"css":"background-color:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddark-20);box-shadow:inset 0 0 24px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dinfo-shadow-rgb),.14);"}} -->
                            <div class="wp-block-group is-style-system-flat-panel has-custom-css" style="min-height:5rem"><!-- wp:paragraph {"style":{"css":"margin:0;opacity:.68;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                                <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'RANGE', 'systemstrap' ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:paragraph {"style":{"css":"margin:.35rem 0 0;font-family:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dfont-family\u002d\u002dmonospace);font-weight:800;"},"textColor":"info"} -->
                                <p class="has-custom-css has-info-color has-text-color">18.6</p>
                                <!-- /wp:paragraph -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:column -->

                        <!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"5rem"},"css":"background-color:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddark-20);box-shadow:inset 0 0 24px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsuccess-shadow-rgb),.14);"}} -->
                            <div class="wp-block-group is-style-system-flat-panel has-custom-css" style="min-height:5rem"><!-- wp:paragraph {"style":{"css":"margin:0;opacity:.68;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                                <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'SAFE', 'systemstrap' ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:paragraph {"style":{"css":"margin:.35rem 0 0;font-family:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dfont-family\u002d\u002dmonospace);font-weight:800;"},"textColor":"success"} -->
                                <p class="has-custom-css has-success-color has-text-color">100%</p>
                                <!-- /wp:paragraph -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:column -->
                    </div>
                    <!-- /wp:columns -->
                </div>
                <!-- /wp:group -->

                <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|10"}}}} -->
                <div class="wp-block-columns"><!-- wp:column -->
                    <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.25rem"},"css":"background:linear-gradient(180deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsuccess-70),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsuccess-40));box-shadow:0 0 14px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsuccess-shadow-rgb),.32);text-align:center;"},"borderColor":"success"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-success-border-color has-custom-css" style="min-height:3.25rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'LOCK', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column -->
                    <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.25rem"},"css":"background:linear-gradient(180deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dinfo-70),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dinfo-40));box-shadow:0 0 14px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dinfo-shadow-rgb),.32);text-align:center;"},"borderColor":"info"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-info-border-color has-custom-css" style="min-height:3.25rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'GUIDE', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column -->
                    <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.25rem"},"css":"background:linear-gradient(180deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dwarning-30),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dwarning-20));box-shadow:0 0 14px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dwarning-shadow-rgb),.32);text-align:center;"},"borderColor":"warning"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-warning-border-color has-custom-css" style="min-height:3.25rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'WARN', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->
                </div>
                <!-- /wp:columns -->

                <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|10"}}}} -->
                <div class="wp-block-columns"><!-- wp:column -->
                    <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.5rem"},"css":"background:linear-gradient(90deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsuccess-30),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsuccess-70));box-shadow:0 0 16px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsuccess-shadow-rgb),.28);"},"borderColor":"success"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-success-border-color has-custom-css" style="min-height:3.5rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.06em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'SUCCESS 30→70', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column -->
                    <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.5rem"},"css":"background:linear-gradient(90deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsecondary-30),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsecondary-70));box-shadow:0 0 16px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsecondary-shadow-rgb),.28);"},"borderColor":"secondary"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-secondary-border-color has-custom-css" style="min-height:3.5rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.06em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'SECONDARY 30→70', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->
                </div>
                <!-- /wp:columns -->

                <!-- wp:group {"style":{"dimensions":{"minHeight":"3.25rem"},"css":"display:flex;align-items:center;justify-content:center;"},"gradient":"pattern-120"} -->
                <div class="wp-block-group has-custom-css has-pattern-120-gradient-background has-background" style="min-height:3.25rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.12em;text-align:center;"},"textColor":"light","fontSize":"small"} -->
                    <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'SYSTEMSTRAP // COLOR SYSTEM', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"}}}} -->
    <div class="wp-block-columns"><!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"36rem"},"css":"background-color:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddark);box-shadow:inset 0 0 58px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dwarning-shadow-rgb),.12);","spacing":{"blockGap":"var:preset|spacing|20"}},"backgroundColor":"dark","textColor":"light","gradient":"pattern-50"} -->
            <div class="wp-block-group is-style-system-flat-panel has-custom-css has-light-color has-pattern-50-gradient-background has-dark-background-color has-text-color has-background" style="min-height:36rem"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|10"}}}} -->
                <div class="wp-block-columns"><!-- wp:column {"width":"70%"} -->
                    <div class="wp-block-column" style="flex-basis:70%"><!-- wp:heading -->
                        <h2 class="wp-block-heading"><?php esc_html_e( 'Warning Terrain', 'systemstrap' ); ?></h2>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column {"width":"30%"} -->
                    <div class="wp-block-column" style="flex-basis:30%"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.25rem"},"css":"background:linear-gradient(180deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dwarning-70),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dwarning-40));box-shadow:0 0 14px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dwarning-shadow-rgb),.32);text-align:center;"},"borderColor":"warning"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-warning-border-color has-custom-css" style="min-height:3.25rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'SYSTEM NOMINAL', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->
                </div>
                <!-- /wp:columns -->

                <!-- wp:paragraph {"style":{"css":"margin:0;font-family:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dfont-family\u002d\u002dmonospace);opacity:.78;"},"textColor":"light","fontSize":"small"} -->
                <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'dark + pattern-50 + warning/danger ladders', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"12rem"},"css":"background-color:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddark-10);box-shadow:inset 0 0 52px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dwarning-shadow-rgb),.18);"},"backgroundColor":"dark","textColor":"light","gradient":"pattern-50"} -->
                <div class="wp-block-group is-style-system-flat-panel has-custom-css has-light-color has-pattern-50-gradient-background has-dark-background-color has-text-color has-background" style="min-height:12rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.10em;"},"textColor":"light","fontSize":"small"} -->
                    <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'TERRAIN DISPLAY', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Warning / Topography', 'systemstrap' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|10"}}}} -->
                    <div class="wp-block-columns"><!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"5rem"},"css":"background-color:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddark-20);box-shadow:inset 0 0 24px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dwarning-shadow-rgb),.14);"}} -->
                            <div class="wp-block-group is-style-system-flat-panel has-custom-css" style="min-height:5rem"><!-- wp:paragraph {"style":{"css":"margin:0;opacity:.68;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                                <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'DEPTH', 'systemstrap' ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:paragraph {"style":{"css":"margin:.35rem 0 0;font-family:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dfont-family\u002d\u002dmonospace);font-weight:800;"},"textColor":"warning"} -->
                                <p class="has-custom-css has-warning-color has-text-color">2740</p>
                                <!-- /wp:paragraph -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:column -->

                        <!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"5rem"},"css":"background-color:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddark-20);box-shadow:inset 0 0 24px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddanger-shadow-rgb),.14);"}} -->
                            <div class="wp-block-group is-style-system-flat-panel has-custom-css" style="min-height:5rem"><!-- wp:paragraph {"style":{"css":"margin:0;opacity:.68;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                                <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'GRADE', 'systemstrap' ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:paragraph {"style":{"css":"margin:.35rem 0 0;font-family:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dfont-family\u002d\u002dmonospace);font-weight:800;"},"textColor":"danger"} -->
                                <p class="has-custom-css has-danger-color has-text-color">21%</p>
                                <!-- /wp:paragraph -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:column -->

                        <!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"5rem"},"css":"background-color:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddark-20);box-shadow:inset 0 0 24px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dinfo-shadow-rgb),.14);"}} -->
                            <div class="wp-block-group is-style-system-flat-panel has-custom-css" style="min-height:5rem"><!-- wp:paragraph {"style":{"css":"margin:0;opacity:.68;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                                <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'TRACK', 'systemstrap' ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:paragraph {"style":{"css":"margin:.35rem 0 0;font-family:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dfont-family\u002d\u002dmonospace);font-weight:800;"},"textColor":"info"} -->
                                <p class="has-custom-css has-info-color has-text-color"><?php esc_html_e( 'LOCK', 'systemstrap' ); ?></p>
                                <!-- /wp:paragraph -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:column -->
                    </div>
                    <!-- /wp:columns -->
                </div>
                <!-- /wp:group -->

                <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|10"}}}} -->
                <div class="wp-block-columns"><!-- wp:column -->
                    <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.25rem"},"css":"background:linear-gradient(180deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dwarning-70),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dwarning-40));box-shadow:0 0 14px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dwarning-shadow-rgb),.32);text-align:center;"},"borderColor":"warning"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-warning-border-color has-custom-css" style="min-height:3.25rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'TERRAIN', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column -->
                    <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.25rem"},"css":"background:linear-gradient(180deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddanger-70),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddanger-40));box-shadow:0 0 14px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddanger-shadow-rgb),.32);text-align:center;"},"borderColor":"danger"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-danger-border-color has-custom-css" style="min-height:3.25rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'BRAKE', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column -->
                    <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.25rem"},"css":"background:linear-gradient(180deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsuccess-30),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsuccess-20));box-shadow:0 0 14px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsuccess-shadow-rgb),.32);text-align:center;"},"borderColor":"success"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-success-border-color has-custom-css" style="min-height:3.25rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'SAFE', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->
                </div>
                <!-- /wp:columns -->

                <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|10"}}}} -->
                <div class="wp-block-columns"><!-- wp:column -->
                    <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.5rem"},"css":"background:linear-gradient(90deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dwarning-30),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dwarning-70));box-shadow:0 0 16px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dwarning-shadow-rgb),.28);"},"borderColor":"warning"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-warning-border-color has-custom-css" style="min-height:3.5rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.06em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'WARNING 30→70', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column -->
                    <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.5rem"},"css":"background:linear-gradient(90deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddanger-30),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddanger-70));box-shadow:0 0 16px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddanger-shadow-rgb),.28);"},"borderColor":"danger"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-danger-border-color has-custom-css" style="min-height:3.5rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.06em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'DANGER 30→70', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->
                </div>
                <!-- /wp:columns -->

                <!-- wp:group {"style":{"dimensions":{"minHeight":"3.25rem"},"css":"display:flex;align-items:center;justify-content:center;"},"gradient":"pattern-70"} -->
                <div class="wp-block-group has-custom-css has-pattern-70-gradient-background has-background" style="min-height:3.25rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.12em;text-align:center;"},"textColor":"light","fontSize":"small"} -->
                    <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'SYSTEMSTRAP // COLOR SYSTEM', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"36rem"},"css":"background-color:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddark);box-shadow:inset 0 0 58px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dinfo-shadow-rgb),.12);","spacing":{"blockGap":"var:preset|spacing|20"}},"backgroundColor":"dark","textColor":"light","gradient":"pattern-120"} -->
            <div class="wp-block-group is-style-system-flat-panel has-custom-css has-light-color has-pattern-120-gradient-background has-dark-background-color has-text-color has-background" style="min-height:36rem"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|10"}}}} -->
                <div class="wp-block-columns"><!-- wp:column {"width":"70%"} -->
                    <div class="wp-block-column" style="flex-basis:70%"><!-- wp:heading -->
                        <h2 class="wp-block-heading"><?php esc_html_e( 'Info Spectrum', 'systemstrap' ); ?></h2>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column {"width":"30%"} -->
                    <div class="wp-block-column" style="flex-basis:30%"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.25rem"},"css":"background:linear-gradient(180deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dinfo-70),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dinfo-40));box-shadow:0 0 14px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dinfo-shadow-rgb),.32);text-align:center;"},"borderColor":"info"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-info-border-color has-custom-css" style="min-height:3.25rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'SYSTEM NOMINAL', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->
                </div>
                <!-- /wp:columns -->

                <!-- wp:paragraph {"style":{"css":"margin:0;font-family:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dfont-family\u002d\u002dmonospace);opacity:.78;"},"textColor":"light","fontSize":"small"} -->
                <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'dark + pattern-120 + info/primary ladders', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"12rem"},"css":"background-color:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddark-20);box-shadow:inset 0 0 52px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dinfo-shadow-rgb),.18);"},"backgroundColor":"dark","textColor":"light","gradient":"pattern-190"} -->
                <div class="wp-block-group is-style-system-flat-panel has-custom-css has-light-color has-pattern-190-gradient-background has-dark-background-color has-text-color has-background" style="min-height:12rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.10em;"},"textColor":"light","fontSize":"small"} -->
                    <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'SPECTRUM DISPLAY', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Info / Grid', 'systemstrap' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|10"}}}} -->
                    <div class="wp-block-columns"><!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"5rem"},"css":"background-color:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddark-20);box-shadow:inset 0 0 24px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsecondary-shadow-rgb),.14);"}} -->
                            <div class="wp-block-group is-style-system-flat-panel has-custom-css" style="min-height:5rem"><!-- wp:paragraph {"style":{"css":"margin:0;opacity:.68;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                                <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'BAND', 'systemstrap' ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:paragraph {"style":{"css":"margin:.35rem 0 0;font-family:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dfont-family\u002d\u002dmonospace);font-weight:800;"},"textColor":"secondary"} -->
                                <p class="has-custom-css has-secondary-color has-text-color"><?php esc_html_e( 'AUX', 'systemstrap' ); ?></p>
                                <!-- /wp:paragraph -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:column -->

                        <!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"5rem"},"css":"background-color:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddark-20);box-shadow:inset 0 0 24px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dinfo-shadow-rgb),.14);"}} -->
                            <div class="wp-block-group is-style-system-flat-panel has-custom-css" style="min-height:5rem"><!-- wp:paragraph {"style":{"css":"margin:0;opacity:.68;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                                <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'FREQ', 'systemstrap' ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:paragraph {"style":{"css":"margin:.35rem 0 0;font-family:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dfont-family\u002d\u002dmonospace);font-weight:800;"},"textColor":"info"} -->
                                <p class="has-custom-css has-info-color has-text-color">110.30</p>
                                <!-- /wp:paragraph -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:column -->

                        <!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"5rem"},"css":"background-color:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002ddark-20);box-shadow:inset 0 0 24px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dprimary-shadow-rgb),.14);"}} -->
                            <div class="wp-block-group is-style-system-flat-panel has-custom-css" style="min-height:5rem"><!-- wp:paragraph {"style":{"css":"margin:0;opacity:.68;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                                <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'GAIN', 'systemstrap' ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:paragraph {"style":{"css":"margin:.35rem 0 0;font-family:var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dfont-family\u002d\u002dmonospace);font-weight:800;"},"textColor":"primary"} -->
                                <p class="has-custom-css has-primary-color has-text-color">72%</p>
                                <!-- /wp:paragraph -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:column -->
                    </div>
                    <!-- /wp:columns -->
                </div>
                <!-- /wp:group -->

                <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|10"}}}} -->
                <div class="wp-block-columns"><!-- wp:column -->
                    <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.25rem"},"css":"background:linear-gradient(180deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dinfo-70),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dinfo-40));box-shadow:0 0 14px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dinfo-shadow-rgb),.32);text-align:center;"},"borderColor":"info"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-info-border-color has-custom-css" style="min-height:3.25rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'COM1', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column -->
                    <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.25rem"},"css":"background:linear-gradient(180deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dprimary-70),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dprimary-40));box-shadow:0 0 14px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dprimary-shadow-rgb),.32);text-align:center;"},"borderColor":"primary"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-primary-border-color has-custom-css" style="min-height:3.25rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'COM2', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column -->
                    <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.25rem"},"css":"background:linear-gradient(180deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsecondary-30),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsecondary-20));box-shadow:0 0 14px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsecondary-shadow-rgb),.32);text-align:center;"},"borderColor":"secondary"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-secondary-border-color has-custom-css" style="min-height:3.25rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.08em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'STBY', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->
                </div>
                <!-- /wp:columns -->

                <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|10"}}}} -->
                <div class="wp-block-columns"><!-- wp:column -->
                    <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.5rem"},"css":"background:linear-gradient(90deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dinfo-30),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dinfo-70));box-shadow:0 0 16px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dinfo-shadow-rgb),.28);"},"borderColor":"info"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-info-border-color has-custom-css" style="min-height:3.5rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.06em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'INFO 30→70', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column -->
                    <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"dimensions":{"minHeight":"3.5rem"},"css":"background:linear-gradient(90deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dprimary-30),var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dprimary-70));box-shadow:0 0 16px rgba(var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dprimary-shadow-rgb),.28);"},"borderColor":"primary"} -->
                        <div class="wp-block-group is-style-system-flat-panel has-border-color has-primary-border-color has-custom-css" style="min-height:3.5rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.06em;"},"textColor":"light","fontSize":"small"} -->
                            <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'PRIMARY 30→70', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->
                </div>
                <!-- /wp:columns -->

                <!-- wp:group {"style":{"dimensions":{"minHeight":"3.25rem"},"css":"display:flex;align-items:center;justify-content:center;"},"gradient":"pattern-160"} -->
                <div class="wp-block-group has-custom-css has-pattern-160-gradient-background has-background" style="min-height:3.25rem"><!-- wp:paragraph {"style":{"css":"margin:0;font-weight:800;letter-spacing:.12em;text-align:center;"},"textColor":"light","fontSize":"small"} -->
                    <p class="has-custom-css has-light-color has-text-color has-small-font-size"><?php esc_html_e( 'SYSTEMSTRAP // COLOR SYSTEM', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:heading -->
    <h2 class="wp-block-heading"><?php esc_html_e( 'Reference notes', 'systemstrap' ); ?></h2>
    <!-- /wp:heading -->

    <!-- wp:paragraph -->
    <p><?php esc_html_e( 'Registry swatches use System Flat so WordPress presets remain the visual source of truth. Generated 10–90 ladder tokens are demonstrated through persistent theme classes on Core Spacer blocks and stay paired with their semantic parent as a single responsive specimen. Composition Lab panels combine only existing preset gradients, semantic colors, generated ladder variables, and their shadow RGB companions. Map Trails placeholders remain intentionally omitted.', 'systemstrap' ); ?></p>
    <!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
