<?php

/**
 * Title: Group Lab
 * Slug: systemstrap/lab-groups
 * Categories: systemstrap, systemstrap-labs
 * Description: A comprehensive SystemStrap Group laboratory demonstrating native structure, System Panel and Flat Panel surfaces, color and contrast ownership, badges, Equal Heights, layered surfaces, patterns, nested compositions, dashboards, pricing, and application interfaces.
 * Keywords: group, panel, flat panel, cards, dashboard, color, equal heights, systemstrap, pattern lab
 * Viewport Width: 1200
 * Inserter: yes
 */

?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull"><!-- wp:heading {"level":1} -->
    <h1 class="wp-block-heading"><?php esc_html_e( 'Group Lab', 'systemstrap' ); ?></h1>
    <!-- /wp:heading -->

    <!-- wp:paragraph -->
    <p></p>
    <!-- /wp:paragraph -->

    <!-- wp:tabs {"className":"is-style-system-vertical"} -->
    <div class="wp-block-tabs is-style-system-vertical"><!-- wp:tab-list {"className":"is-style-default"} -->
        <div role="tablist" class="wp-block-tab-list is-style-default"><button type="button" role="tab"><?php esc_html_e( 'Groups', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Color', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Badges', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Height', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Hover', 'systemstrap' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Wrapper', 'systemstrap' ); ?></button></div>
        <!-- /wp:tab-list -->

        <!-- wp:tab-panels {"className":"is-style-system-panel"} -->
        <div class="wp-block-tab-panels is-style-system-panel"><!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Groups', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'System Panels', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php esc_html_e( 'Native WordPress Group blocks are the foundation here: structure first, then surfaces, layout, color, and behavior as the composition needs them. System Panel and System Flat Panel turn ordinary Groups into coordinated interface surfaces while the blocks inside remain normal, portable WordPress content.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Color', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Color System', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php echo wp_kses_post( __( 'SystemStrap’s color system is surface-aware. When a component owns a background, the theme can resolve an appropriate light or dark foreground and, where supported by the semantic color system, adjust the selected foreground shade to maintain proper contrast against that surface. For predictable results, a block that intentionally establishes its own foreground or contrast context should also own an explicit background. Pattern gradients can be layered over a solid preset background as well: assign the normal WordPress background-color class, such as <code>has-base-background-color</code>, together with the gradient so the pattern supplies the visual layer while the solid color provides a deterministic backing surface.', 'systemstrap' ) ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Badges', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'System Badge', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php echo wp_kses_post( __( 'Inline highlighted text can become a System Badge by choosing the <strong>System Badge</strong> block style and then applying WordPress Highlight color to the desired text. The style leaves ordinary text alone and promotes only the highlighted <code>&lt;mark&gt;</code> content into the canonical badge treatment. This works particularly well for compact states, counts, labels, and status language without turning the surrounding Paragraph, Heading, or List Item into a badge.', 'systemstrap' ) ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Height', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php echo wp_kses_post( __( '<strong>Equal Heights</strong>', 'systemstrap' ) ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php echo wp_kses_post( __( 'Columns and horizontal Groups can use <strong>Equal Heights</strong> when sibling System Panels or System Flat Panels should align to a common height. The layout returns to natural content height when it stacks vertically. An individual participating Panel can opt out with the developer helper class <code>is-not-equal-height</code>, leaving its equalized siblings unchanged.', 'systemstrap' ) ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Hover', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Hover Action', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php echo wp_kses_post( __( 'System Lists and System Flat Lists can also receive the hidden <code>is-action</code> helper class when the rows should behave like interactive list-group items, adding the SystemStrap hover/action treatment without requiring another visible block style.', 'systemstrap' ) ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {<?php echo substr( serialize_block_attributes( array( 'label' => __( 'Wrapper', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
            <section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><?php esc_html_e( 'Panel Wrapper', 'systemstrap' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p><?php echo wp_kses_post( __( 'For deeper visual compositions, <code>is-panel-wrapper</code> provides a neutral Group wrapper with canonical Panel radius but no border, padding, block gap, shadow, or Panel treatment of its own. It is useful for stacking authored background colors, gradients, and patterns into multiple visual layers while keeping the geometry synchronized with SystemStrap’s Default, Compact, and Expanded radius modes.', 'systemstrap' ) ); ?></p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->
        </div>
        <!-- /wp:tab-panels -->
    </div>
    <!-- /wp:tabs -->

    <!-- wp:paragraph -->
    <p><?php esc_html_e( 'Every example in this Lab is built from native blocks and wrapped so it can be selected, copied, remixed, and reused. The goal is not to memorize special markup; it is to combine ordinary WordPress blocks with a small set of predictable SystemStrap surface, color, layout, and utility contracts.', 'systemstrap' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Structure First', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'The native baseline: Group organizes content without demanding a visual surface. Structure comes first; treatment is earned by context.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"layout":{"type":"constrained"}} -->
        <div class="wp-block-group"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
            <div class="wp-block-group"><!-- wp:group {"layout":{"type":"constrained"}} -->
                <div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>NATIVE GROUP // ZERO TREATMENT</strong>', 'systemstrap' ) ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'A simple content group', 'systemstrap' ); ?></h3>
                    <!-- /wp:heading -->
                </div>
                <!-- /wp:group -->

                <!-- wp:paragraph {"className":"is-style-system-badge"} -->
                <p class="is-style-system-badge"><strong><mark style="background-color:#009933" class="has-inline-color"><?php esc_html_e( 'Portable', 'systemstrap' ); ?></mark></strong></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->

            <!-- wp:paragraph -->
            <p><?php esc_html_e( 'This wrapper owns no decorative surface. Its Heading, Paragraph, and Buttons remain ordinary WordPress blocks, ready to move into any template, pattern, or plugin-owned region.', 'systemstrap' ); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:list -->
            <ul class="wp-block-list"><!-- wp:list-item -->
                <li><?php esc_html_e( 'Use Group for hierarchy and layout before presentation.', 'systemstrap' ); ?></li>
                <!-- /wp:list-item -->

                <!-- wp:list-item -->
                <li><?php esc_html_e( 'Add System Panel or Flat Panel only when content needs a distinct interface surface.', 'systemstrap' ); ?></li>
                <!-- /wp:list-item -->

                <!-- wp:list-item -->
                <li><?php esc_html_e( 'Keep authored content portable; let styles provide the visual contract.', 'systemstrap' ); ?></li>
                <!-- /wp:list-item -->
            </ul>
            <!-- /wp:list -->

            <!-- wp:buttons -->
            <div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
                <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Plain native action', 'systemstrap' ); ?></a></div>
                <!-- /wp:button -->

                <!-- wp:button -->
                <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Promote to Surface', 'systemstrap' ); ?></a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'The Basic\'s', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:columns {"className":"is-style-default"} -->
        <div class="wp-block-columns is-style-default"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-panel","style":{"shadow":"var:preset|shadow|inset"},"backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background" style="box-shadow:var(--wp--preset--shadow--inset)"><!-- wp:group {"className":"is-style-system-panel-header","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-header"><!-- wp:heading {"level":5,"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'Panel Heading', 'systemstrap' ) ) ), 1, -1 ); ?>},"style":{"typography":{"textAlign":"left"}}} -->
                        <h5 class="wp-block-heading has-text-align-left"><?php esc_html_e( 'Panel Heading', 'systemstrap' ); ?></h5>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:paragraph {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'Panel Text', 'systemstrap' ) ) ), 1, -1 ); ?>},"style":{"typography":{"textAlign":"left"}}} -->
                    <p class="has-text-align-left"><?php esc_html_e( 'Some quick example text to build on the panel title and make up the bulk of the panel’s content.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer"><!-- wp:paragraph -->
                        <p><?php esc_html_e( 'Panel Footer', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-panel","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'Panel Img', 'systemstrap' ) ) ), 1, -1 ); ?>}} -->
                    <figure class="wp-block-image size-full"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/media/hero-1280x720.webp" alt="<?php esc_attr_e( 'Panel Featured Image', 'systemstrap' ); ?>" /></figure>
                    <!-- /wp:image -->

                    <!-- wp:heading {"level":5,"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'Panel Heading', 'systemstrap' ) ) ), 1, -1 ); ?>},"style":{"typography":{"textAlign":"left"}}} -->
                    <h5 class="wp-block-heading has-text-align-left"><?php esc_html_e( 'Panel Heading', 'systemstrap' ); ?></h5>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'Panel Text', 'systemstrap' ) ) ), 1, -1 ); ?>},"style":{"typography":{"textAlign":"left"}}} -->
                    <p class="has-text-align-left"><?php esc_html_e( 'Some quick example text to build on the panel title and make up the bulk of the panel’s content.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right"}} -->
                    <div class="wp-block-buttons"><!-- wp:button -->
                        <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Go somewhere', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-panel","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel"><!-- wp:group {"className":"is-style-system-panel-header","style":{"spacing":{"margin":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0"},"blockGap":"var:preset|spacing|10"}},"backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-panel-header has-tertiary-bg-background-color has-background" style="margin-top:var(--wp--preset--spacing--0);margin-bottom:var(--wp--preset--spacing--0)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
                        <div class="wp-block-group"><!-- wp:icon {"icon":"core/published","align":"left"} /-->

                            <!-- wp:heading {"level":5,"style":{"typography":{"textAlign":"left"}}} -->
                            <h5 class="wp-block-heading has-text-align-left"><?php esc_html_e( 'Panel Title', 'systemstrap' ); ?></h5>
                            <!-- /wp:heading -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:heading {"level":6} -->
                    <h6 class="wp-block-heading"><?php esc_html_e( 'Panel Subtitle', 'systemstrap' ); ?></h6>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"style":{"typography":{"textAlign":"left"}}} -->
                    <p class="has-text-align-left"><?php esc_html_e( 'Some quick example text to build on the panel title and make up the bulk of the panel’s content.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:paragraph -->
                    <p><a href="#"><?php esc_html_e( 'Panel Link', 'systemstrap' ); ?> </a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <a href="#"><?php esc_html_e( 'Another Link', 'systemstrap' ); ?></a></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->
        </div>
        <!-- /wp:columns -->

        <!-- wp:columns {"className":"is-style-default"} -->
        <div class="wp-block-columns is-style-default"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-panel","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel"><!-- wp:group {"className":"is-style-system-panel-header","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-header"><!-- wp:heading {"level":5,"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'Panel Heading', 'systemstrap' ) ) ), 1, -1 ); ?>},"style":{"typography":{"textAlign":"left"}}} -->
                        <h5 class="wp-block-heading has-text-align-left"><?php esc_html_e( 'Panel Heading', 'systemstrap' ); ?></h5>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:list {"className":"is-style-system-list"} -->
                    <ul class="wp-block-list is-style-system-list"><!-- wp:list-item -->
                        <li><?php esc_html_e( 'List Item 1', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'List Item 2', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'List Item 3', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->
                    </ul>
                    <!-- /wp:list -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-panel","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel"><!-- wp:group {"className":"is-style-system-panel-header","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-header"><!-- wp:heading {"level":5,"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'Panel Heading', 'systemstrap' ) ) ), 1, -1 ); ?>},"style":{"typography":{"textAlign":"left"}}} -->
                        <h5 class="wp-block-heading has-text-align-left"><?php esc_html_e( 'Panel Heading', 'systemstrap' ); ?></h5>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:details {"className":"is-style-system-details"} -->
                    <details class="wp-block-details is-style-system-details">
                        <summary><?php esc_html_e( 'Summary Heading', 'systemstrap' ); ?></summary><!-- wp:paragraph {<?php echo substr( serialize_block_attributes( array( 'placeholder' => __( 'Type / to add a hidden block', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                        <p><?php esc_html_e( 'Details that are hidden within', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </details>
                    <!-- /wp:details -->

                    <!-- wp:details {"className":"is-style-system-details"} -->
                    <details class="wp-block-details is-style-system-details">
                        <summary><?php esc_html_e( 'Summary Heading 2', 'systemstrap' ); ?></summary><!-- wp:paragraph {<?php echo substr( serialize_block_attributes( array( 'placeholder' => __( 'Type / to add a hidden block', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                        <p><?php esc_html_e( 'Details that are hidden within', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </details>
                    <!-- /wp:details -->

                    <!-- wp:details {"className":"is-style-system-details"} -->
                    <details class="wp-block-details is-style-system-details">
                        <summary><?php esc_html_e( 'Summary Heading 3', 'systemstrap' ); ?></summary><!-- wp:paragraph {<?php echo substr( serialize_block_attributes( array( 'placeholder' => __( 'Type / to add a hidden block', 'systemstrap' ) ) ), 1, -1 ); ?>} -->
                        <p><?php esc_html_e( 'Details that are hidden within', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </details>
                    <!-- /wp:details -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-panel","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel"><!-- wp:group {"className":"is-style-system-panel-header","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-header"><!-- wp:heading {"level":5,"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'Panel Heading', 'systemstrap' ) ) ), 1, -1 ); ?>},"style":{"typography":{"textAlign":"center"}}} -->
                        <h5 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Pro Tier', 'systemstrap' ); ?></h5>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:heading {"style":{"typography":{"fontStyle":"normal","fontWeight":"700","fontSize":"4rem","textAlign":"center"}}} -->
                    <h2 class="wp-block-heading has-text-align-center" style="font-size:4rem;font-style:normal;font-weight:700">$49<span class="wp-element-caption" style="font-size:clamp(1.1rem, 1.1vw, 1.3rem)"><?php esc_html_e( '/mo', 'systemstrap' ); ?></span></h2>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}}} -->
                    <p class="has-text-align-center"><?php esc_html_e( 'Perfect for serious developers.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:list {"className":"is-style-system-list"} -->
                    <ul class="wp-block-list is-style-system-list"><!-- wp:list-item -->
                        <li><?php esc_html_e( 'Unlimited Projects', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Priority 24/7 Support', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Custom Domains', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->
                    </ul>
                    <!-- /wp:list -->

                    <!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer"><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
                        <div class="wp-block-buttons"><!-- wp:button -->
                            <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Get Started Now', 'systemstrap' ); ?></a></div>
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'Project Summary', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'A System Panel can turn ordinary Groups, Columns, Headings, Paragraphs, Lists, and Buttons into a complete project surface with deliberate contrast ownership.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
        <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-header has-secondary-bg-background-color has-background"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
                <div class="wp-block-group"><!-- wp:group {"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>PROJECT // PHOENIX</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"level":3} -->
                        <h3 class="wp-block-heading"><?php esc_html_e( 'Interface Review', 'systemstrap' ); ?></h3>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:paragraph {"className":"is-style-system-badge"} -->
                    <p class="is-style-system-badge"><strong><mark style="background-color:#009933" class="has-inline-color"><?php esc_html_e( 'On Track', 'systemstrap' ); ?></mark></strong></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->

            <!-- wp:paragraph -->
            <p><?php esc_html_e( 'The team is closing the final interface pass before release packaging. The surface owns its background; semantic status remains free to express state without depending on the page behind it.', 'systemstrap' ); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:columns {"className":"is-style-equal-heights"} -->
            <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
                <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-flat-panel has-tertiary-bg-background-color has-background"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>MILESTONE</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'Interface Review', 'systemstrap' ); ?></h4>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph -->
                        <p><?php esc_html_e( 'Final responsive and interaction pass.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:column -->

                <!-- wp:column -->
                <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-flat-panel has-tertiary-bg-background-color has-background"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>COMPLETION</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"fontSize":"display-3"} -->
                        <h2 class="wp-block-heading has-display-3-font-size">72%</h2>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph -->
                        <p><?php esc_html_e( 'Up 8% this cycle.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:column -->

                <!-- wp:column -->
                <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-flat-panel has-tertiary-bg-background-color has-background"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>CONTRIBUTORS</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"fontSize":"display-3"} -->
                        <h2 class="wp-block-heading has-display-3-font-size">12</h2>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph -->
                        <p><?php esc_html_e( 'Across 3 workstreams.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:column -->
            </div>
            <!-- /wp:columns -->

            <!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
            <div class="wp-block-group"><!-- wp:paragraph -->
                <p><?php echo wp_kses_post( __( '<strong>Next gate:</strong> release package approval', 'systemstrap' ) ); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph {"textColor":"success"} -->
                <p class="has-success-color has-text-color"><?php echo wp_kses_post( __( '<strong>12 / 12 owners reporting</strong>', 'systemstrap' ) ); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->

            <!-- wp:group {"className":"is-style-system-panel-footer","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-footer has-secondary-bg-background-color has-background"><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right"}} -->
                <div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
                    <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'View Project', 'systemstrap' ); ?></a></div>
                    <!-- /wp:button -->

                    <!-- wp:button -->
                    <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Open Workspace', 'systemstrap' ); ?></a></div>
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'Editorial Brief', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'System Flat Panel keeps the structural contract while dropping elevation, making it ideal for editorial and document-like surfaces.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
        <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
            <div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
                <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>EDITORIAL // FEATURE BRIEF</strong>', 'systemstrap' ) ); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph {"className":"is-style-system-badge"} -->
                <p class="is-style-system-badge"><strong><mark style="background-color:#3155A6" class="has-inline-color"><?php esc_html_e( 'Draft', 'systemstrap' ); ?></mark></strong></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->

            <!-- wp:heading {"level":3,"fontSize":"display-4"} -->
            <h3 class="wp-block-heading has-display-4-font-size"><?php esc_html_e( 'Build the story around native blocks.', 'systemstrap' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"fontSize":"large"} -->
            <p class="has-large-font-size"><?php esc_html_e( 'The visual system should amplify the editorial idea without making the content dependent on a proprietary component model.', 'systemstrap' ); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:quote {"className":"is-style-default"} -->
            <blockquote class="wp-block-quote is-style-default"><!-- wp:paragraph -->
                <p><?php esc_html_e( 'Same content architecture. Different voice. One coherent system.', 'systemstrap' ); ?></p>
                <!-- /wp:paragraph -->
            </blockquote>
            <!-- /wp:quote -->

            <!-- wp:columns -->
            <div class="wp-block-columns"><!-- wp:column -->
                <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Editorial intent', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:list -->
                    <ul class="wp-block-list"><!-- wp:list-item -->
                        <li><?php esc_html_e( 'Lead with one strong visual idea.', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Keep hierarchy obvious at a glance.', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Let native content remain portable.', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->
                    </ul>
                    <!-- /wp:list -->
                </div>
                <!-- /wp:column -->

                <!-- wp:column -->
                <div class="wp-block-column"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'System intent', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:list -->
                    <ul class="wp-block-list"><!-- wp:list-item -->
                        <li><?php esc_html_e( 'Flat surface, no required elevation.', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Theme tokens own spacing and rhythm.', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Variation changes mood, not structure.', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->
                    </ul>
                    <!-- /wp:list -->
                </div>
                <!-- /wp:column -->
            </div>
            <!-- /wp:columns -->

            <!-- wp:buttons -->
            <div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
                <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Review Brief', 'systemstrap' ); ?></a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Deployment Control', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'A foreground-owning Panel also owns its surface. From there, System List structure, borders, links, and controls can follow the authored semantic language predictably.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-style-system-panel","style":{"elements":{"link":{"color":{"text":"var:preset|color|info"}}}},"backgroundColor":"base","textColor":"info","layout":{"type":"default"}} -->
        <div class="wp-block-group is-style-system-panel has-info-color has-base-background-color has-text-color has-background has-link-color"><!-- wp:group {"className":"is-style-system-panel-header","backgroundColor":"tertiary-bg","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-header has-tertiary-bg-background-color has-background"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
                <div class="wp-block-group"><!-- wp:group {"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>RELEASE // 1.0.0</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"level":3} -->
                        <h3 class="wp-block-heading"><?php esc_html_e( 'Deployment Control', 'systemstrap' ); ?></h3>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:paragraph {"className":"is-style-system-badge"} -->
                    <p class="is-style-system-badge"><strong><mark style="background-color:#212526" class="has-inline-color has-light-color"><?php esc_html_e( 'Ready', 'systemstrap' ); ?></mark></strong></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->

            <!-- wp:paragraph {"fontSize":"large"} -->
            <p class="has-large-font-size"><?php esc_html_e( 'Release candidate 1.0.0 has cleared the automated checks and is ready for final human review.', 'systemstrap' ); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:columns -->
            <div class="wp-block-columns"><!-- wp:column {"width":"65%"} -->
                <div class="wp-block-column" style="flex-basis:65%"><!-- wp:heading {"level":4} -->
                    <h4 class="wp-block-heading"><?php esc_html_e( 'Release checklist', 'systemstrap' ); ?></h4>
                    <!-- /wp:heading -->

                    <!-- wp:list {"className":"is-style-system-list is-action"} -->
                    <ul class="wp-block-list is-style-system-list is-action"><!-- wp:list-item -->
                        <li><?php esc_html_e( 'Responsive review complete', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Dark and light variations verified', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Accessibility states checked', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Block serialization validated', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->
                    </ul>
                    <!-- /wp:list -->
                </div>
                <!-- /wp:column -->

                <!-- wp:column {"width":"35%"} -->
                <div class="wp-block-column" style="flex-basis:35%"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-flat-panel has-tertiary-bg-background-color has-background"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>DEPLOYMENT WINDOW</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"fontSize":"display-4"} -->
                        <h2 class="wp-block-heading has-display-4-font-size">02:30</h2>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph -->
                        <p><?php esc_html_e( 'Rollback package prepared and verified.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:column -->
            </div>
            <!-- /wp:columns -->

            <!-- wp:group {"className":"is-style-system-panel-footer","backgroundColor":"tertiary-bg","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-footer has-tertiary-bg-background-color has-background"><!-- wp:buttons {"fontSize":"x-small","layout":{"type":"flex","justifyContent":"right"}} -->
                <div class="wp-block-buttons has-custom-font-size has-x-small-font-size"><!-- wp:button {"className":"is-style-outline"} -->
                    <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'View Report', 'systemstrap' ); ?></a></div>
                    <!-- /wp:button -->

                    <!-- wp:button {"backgroundColor":"info"} -->
                    <div class="wp-block-button"><a class="wp-block-button__link has-info-background-color has-background wp-element-button"><?php esc_html_e( 'Deploy', 'systemstrap' ); ?></a></div>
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'Knowledge Base', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'A Flat Panel can own the documentation surface while Details, Lists, and nested Groups keep their own behavior and presentation responsibilities.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","gradient":"pattern-90","layout":{"type":"default"}} -->
        <div class="wp-block-group is-style-system-flat-panel has-pattern-90-gradient-background has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-header has-secondary-bg-background-color has-background"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
                <div class="wp-block-group"><!-- wp:group {"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>DOCUMENTATION // IMPLEMENTATION GUIDE</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"level":3} -->
                        <h3 class="wp-block-heading"><?php esc_html_e( 'Build with ownership, not overrides.', 'systemstrap' ); ?></h3>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:paragraph {"className":"is-style-system-badge"} -->
                    <p class="is-style-system-badge"><strong><mark style="background-color:#009933" class="has-inline-color"><?php esc_html_e( 'Current', 'systemstrap' ); ?></mark></strong></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->

            <!-- wp:columns -->
            <div class="wp-block-columns"><!-- wp:column {"width":"68%"} -->
                <div class="wp-block-column" style="flex-basis:68%"><!-- wp:details {"showContent":true,"className":"is-style-system-flat-panel"} -->
                    <details class="wp-block-details is-style-system-flat-panel" open>
                        <summary><?php esc_html_e( 'Architecture', 'systemstrap' ); ?></summary><!-- wp:paragraph {"backgroundColor":"tertiary-bg"} -->
                        <p class="has-tertiary-bg-background-color has-background"><?php esc_html_e( 'The outer Group owns the documentation surface. Nested blocks remain native, portable, and responsible for their own behavior.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </details>
                    <!-- /wp:details -->

                    <!-- wp:details {"className":"is-style-system-flat-panel"} -->
                    <details class="wp-block-details is-style-system-flat-panel">
                        <summary><?php esc_html_e( 'Contrast ownership', 'systemstrap' ); ?></summary><!-- wp:paragraph {"backgroundColor":"tertiary-bg"} -->
                        <p class="has-tertiary-bg-background-color has-background"><?php esc_html_e( 'A component that intentionally owns foreground contrast also owns an explicit background surface. Nested contrast boundaries establish their own pair.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </details>
                    <!-- /wp:details -->

                    <!-- wp:details {"className":"is-style-system-flat-panel"} -->
                    <details class="wp-block-details is-style-system-flat-panel">
                        <summary><?php esc_html_e( 'Styling ownership', 'systemstrap' ); ?></summary><!-- wp:paragraph {"backgroundColor":"tertiary-bg"} -->
                        <p class="has-tertiary-bg-background-color has-background"><?php esc_html_e( 'SystemStrap coordinates tokens, states, and structural relationships without turning Core blocks into proprietary components.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </details>
                    <!-- /wp:details -->

                    <!-- wp:details {"className":"is-style-system-flat-panel"} -->
                    <details class="wp-block-details is-style-system-flat-panel">
                        <summary><?php esc_html_e( 'Responsive behavior', 'systemstrap' ); ?></summary><!-- wp:paragraph {"backgroundColor":"tertiary-bg"} -->
                        <p class="has-tertiary-bg-background-color has-background"><?php esc_html_e( 'Content remains normal block flow, so layouts adapt naturally and retain editor portability.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </details>
                    <!-- /wp:details -->
                </div>
                <!-- /wp:column -->

                <!-- wp:column {"width":"32%"} -->
                <div class="wp-block-column" style="flex-basis:32%"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-panel has-tertiary-bg-background-color has-background"><!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'Quick Checks', 'systemstrap' ); ?></h4>
                        <!-- /wp:heading -->

                        <!-- wp:list {"className":"is-action is-style-system-flat-list"} -->
                        <ul class="wp-block-list is-action is-style-system-flat-list"><!-- wp:list-item -->
                            <li><?php esc_html_e( 'Authored colors', 'systemstrap' ); ?></li>
                            <!-- /wp:list-item -->

                            <!-- wp:list-item -->
                            <li><?php esc_html_e( 'Owned backgrounds', 'systemstrap' ); ?></li>
                            <!-- /wp:list-item -->

                            <!-- wp:list-item -->
                            <li><?php esc_html_e( 'Focus states', 'systemstrap' ); ?></li>
                            <!-- /wp:list-item -->

                            <!-- wp:list-item -->
                            <li><?php esc_html_e( 'Mobile stacking', 'systemstrap' ); ?></li>
                            <!-- /wp:list-item -->

                            <!-- wp:list-item -->
                            <li><?php esc_html_e( 'Variation stress test', 'systemstrap' ); ?></li>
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
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Operational Snapshot', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'Ordinary Groups become a compact operational dashboard when each metric owns a clear surface, hierarchy, and status signal.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
        <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
            <div class="wp-block-group"><!-- wp:group {"layout":{"type":"constrained"}} -->
                <div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>OPERATIONS // CURRENT CYCLE</strong>', 'systemstrap' ) ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Delivery health', 'systemstrap' ); ?></h3>
                    <!-- /wp:heading -->
                </div>
                <!-- /wp:group -->

                <!-- wp:paragraph {"className":"is-style-system-badge"} -->
                <p class="is-style-system-badge"><strong><mark style="background-color:#009933" class="has-inline-color"><?php esc_html_e( 'Healthy', 'systemstrap' ); ?></mark></strong></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->

            <!-- wp:columns {"className":"is-style-equal-heights"} -->
            <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
                <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-panel has-tertiary-bg-background-color has-background"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>OPEN TASKS</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"fontSize":"display-2"} -->
                        <h2 class="wp-block-heading has-display-2-font-size">18</h2>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph {"textColor":"warning"} -->
                        <p class="has-warning-color has-text-color"><?php echo wp_kses_post( __( '<strong>4 due this week</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:column -->

                <!-- wp:column -->
                <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-panel has-tertiary-bg-background-color has-background"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>COMPLETION</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"fontSize":"display-2"} -->
                        <h2 class="wp-block-heading has-display-2-font-size">72%</h2>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph {"textColor":"success"} -->
                        <p class="has-success-color has-text-color"><?php echo wp_kses_post( __( '<strong>↑ 8% this cycle</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:column -->

                <!-- wp:column -->
                <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-panel has-tertiary-bg-background-color has-background"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>CONTRIBUTORS</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"fontSize":"display-2"} -->
                        <h2 class="wp-block-heading has-display-2-font-size">12</h2>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph {"textColor":"info"} -->
                        <p class="has-info-color has-text-color"><?php echo wp_kses_post( __( '<strong>3 active workstreams</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:column -->

                <!-- wp:column -->
                <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-panel has-tertiary-bg-background-color has-background"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>NEXT RELEASE</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"level":3,"fontSize":"display-4"} -->
                        <h3 class="wp-block-heading has-display-4-font-size"><?php esc_html_e( 'Nov 14', 'systemstrap' ); ?></h3>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph -->
                        <p><?php echo wp_kses_post( __( '<strong>Candidate 1.0.0</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:column -->
            </div>
            <!-- /wp:columns -->

            <!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
            <div class="wp-block-group"><!-- wp:paragraph -->
                <p><?php echo wp_kses_post( __( '<strong>Trend:</strong> steady delivery with no blocked release gates.', 'systemstrap' ) ); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:buttons -->
                <div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
                    <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Open Report', 'systemstrap' ); ?></a></div>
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'Native, Portable, Composable', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'Reusable feature cards made from nothing more exotic than styled Groups.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","layout":{"type":"constrained"},"gradient":"pattern-150"} -->
                <div class="wp-block-group is-style-system-flat-panel has-pattern-150-gradient-background has-background"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
                    <div class="wp-block-group"><!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|info"}}}},"textColor":"info","fontSize":"x-large"} -->
                        <p class="has-info-color has-text-color has-link-color has-x-large-font-size">◆</p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"level":4,"style":{"layout":{"selfStretch":"fit","flexSize":null}}} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'Native First', 'systemstrap' ); ?></h4>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Build with WordPress blocks instead of a proprietary component runtime. Fully customizable.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
                    <div class="wp-block-buttons"><!-- wp:button {"textColor":"info","gradient":"absolute-03","className":"is-style-button-pill","style":{"elements":{"link":{"color":{"text":"var:preset|color|info"}}},"dimensions":{"width":"var:preset|dimension|75"}},"borderColor":"info"} -->
                        <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link has-info-color has-absolute-03-gradient-background has-text-color has-background has-link-color has-border-color has-info-border-color wp-element-button"><?php esc_html_e( 'Learn More', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","layout":{"type":"constrained"},"gradient":"pattern-150"} -->
                <div class="wp-block-group is-style-system-flat-panel has-pattern-150-gradient-background has-background"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
                    <div class="wp-block-group"><!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|danger"}}}},"textColor":"danger","fontSize":"x-large"} -->
                        <p class="has-danger-color has-text-color has-link-color has-x-large-font-size">◇</p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"level":4,"style":{"layout":{"selfStretch":"fit","flexSize":null}}} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'Portable Content', 'systemstrap' ); ?></h4>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Theme styles enhance presentation without trapping content in custom markup.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
                    <div class="wp-block-buttons"><!-- wp:button {"gradient":"accent-110","className":"is-style-button-pill","style":{"dimensions":{"width":"var:preset|dimension|75"}}} -->
                        <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link has-accent-110-gradient-background has-background wp-element-button"><?php esc_html_e( 'See the System', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","layout":{"type":"constrained"},"gradient":"pattern-150"} -->
                <div class="wp-block-group is-style-system-flat-panel has-pattern-150-gradient-background has-background"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
                    <div class="wp-block-group"><!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|success"}}}},"textColor":"success","fontSize":"x-large"} -->
                        <p class="has-success-color has-text-color has-link-color has-x-large-font-size">▲</p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"level":4,"style":{"layout":{"selfStretch":"fit","flexSize":null}}} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'Composable Styles', 'systemstrap' ); ?></h4>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Panels, Lists, Tables, Buttons, Tabs, and native blocks share one coordinated language.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
                    <div class="wp-block-buttons"><!-- wp:button {"textColor":"success","gradient":"absolute-03","className":"is-style-button-pill","style":{"elements":{"link":{"color":{"text":"var:preset|color|success"}}},"dimensions":{"width":"var:preset|dimension|75"}},"borderColor":"success"} -->
                        <div class="wp-block-button is-style-button-pill"><a class="wp-block-button__link has-success-color has-absolute-03-gradient-background has-text-color has-background has-link-color has-border-color has-success-border-color wp-element-button"><?php esc_html_e( 'Browse Components', 'systemstrap' ); ?></a></div>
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'Three-Tier Pricing — Maximum Edition', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'The classic three-card pricing table pushed hard: Panel regions, huge type, System Lists, full-width actions,
            and a deliberately dominant featured tier.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:columns {"verticalAlignment":"center","className":"is-style-default"} -->
        <div class="wp-block-columns are-vertically-aligned-center is-style-default"><!-- wp:column {"verticalAlignment":"center","width":"30%"} -->
            <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:30%"><!-- wp:group {"className":"is-style-system-panel","style":{"shadow":"none","elements":{"link":{"color":{"text":"var:preset|color|success"}}}},"backgroundColor":"tertiary-bg","textColor":"success","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-success-color has-tertiary-bg-background-color has-text-color has-background has-link-color" style="box-shadow:none"><!-- wp:group {"className":"is-style-system-panel-header","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-header"><!-- wp:heading {"level":3,"style":{"typography":{"textAlign":"center"}}} -->
                        <h3 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Starter', 'systemstrap' ); ?></h3>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:heading {"className":"wp-block-heading has-text-align-center","style":{"typography":{"fontSize":"4rem","fontStyle":"normal","fontWeight":"700"}}} -->
                    <h2 class="wp-block-heading has-text-align-center" style="font-size:4rem;font-style:normal;font-weight:700">$0</h2>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}}} -->
                    <p class="has-text-align-center"><?php esc_html_e( 'For personal sites and experiments.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:list {"className":"is-style-system-list"} -->
                    <ul class="wp-block-list is-style-system-list"><!-- wp:list-item -->
                        <li><?php esc_html_e( '1 project', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Core design system', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Community resources', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Pattern library', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Self Help Center', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->
                    </ul>
                    <!-- /wp:list -->

                    <!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer"><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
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

            <!-- wp:column {"verticalAlignment":"center"} -->
            <div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"className":"is-style-system-panel","style":{"elements":{"link":{"color":{"text":"var:preset|color|danger"}}},"shadow":"var:preset|shadow|lg"},"backgroundColor":"base","textColor":"danger","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-danger-color has-base-background-color has-text-color has-background has-link-color" style="box-shadow:var(--wp--preset--shadow--lg)"><!-- wp:group {"className":"is-style-system-panel-header","style":{"elements":{"link":{"color":{"text":"var:preset|color|danger"}}}},"textColor":"danger","layout":{"type":"constrained"},"gradient":"pattern-20"} -->
                    <div class="wp-block-group is-style-system-panel-header has-danger-color has-text-color has-link-color has-pattern-20-gradient-background has-background"><!-- wp:paragraph {"className":"has-system-badge","style":{"typography":{"textAlign":"center"}},"fontSize":"large"} -->
                        <p class="has-text-align-center has-system-badge has-large-font-size"><strong><mark style="background-color:#DD823B" class="has-inline-color"><?php esc_html_e( 'OUR MOST POPULAR', 'systemstrap' ); ?></mark></strong></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"level":3,"style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"textColor":"contrast","fontSize":"huge"} -->
                        <h3 class="wp-block-heading has-text-align-center has-contrast-color has-text-color has-link-color has-huge-font-size"><?php esc_html_e( 'Pro', 'systemstrap' ); ?></h3>
                        <!-- /wp:heading -->

                        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|0"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center","orientation":"horizontal","verticalAlignment":"top"}} -->
                        <div class="wp-block-group"><!-- wp:paragraph {"className":"wp-block-heading has-text-align-center","style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"textColor":"contrast","fontSize":"display-5"} -->
                            <p class="wp-block-heading has-text-align-center has-contrast-color has-text-color has-link-color has-display-5-font-size">$</p>
                            <!-- /wp:paragraph -->

                            <!-- wp:paragraph {"className":"wp-block-heading has-text-align-center","style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"textColor":"contrast","fontSize":"display-1"} -->
                            <p class="wp-block-heading has-text-align-center has-contrast-color has-text-color has-link-color has-display-1-font-size"><strong>49</strong></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->

                        <!-- wp:paragraph {"style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|secondary-color"}}}},"textColor":"secondary-color","fontSize":"large"} -->
                        <p class="has-text-align-center has-secondary-color-color has-text-color has-link-color has-large-font-size"><?php esc_html_e( 'For serious builders shipping real projects.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:list {"className":"is-style-system-list"} -->
                    <ul class="wp-block-list is-style-system-list"><!-- wp:list-item -->
                        <li><mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-secondary-color-color"><?php esc_html_e( 'Unlimited projects', 'systemstrap' ); ?></mark></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-secondary-color-color"><?php esc_html_e( 'Priority support', 'systemstrap' ); ?></mark></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-secondary-color-color"><?php esc_html_e( 'Custom domains', 'systemstrap' ); ?></mark></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-secondary-color-color"><?php esc_html_e( 'Advanced component library', 'systemstrap' ); ?></mark></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-secondary-color-color"><?php esc_html_e( 'All Pattern Labs', 'systemstrap' ); ?></mark></li>
                        <!-- /wp:list-item -->
                    </ul>
                    <!-- /wp:list -->

                    <!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"},"gradient":"pattern-90"} -->
                    <div class="wp-block-group is-style-system-panel-footer has-pattern-90-gradient-background has-background"><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
                        <div class="wp-block-buttons"><!-- wp:button {"textColor":"light","gradient":"luminous-vivid-orange-to-vivid-red","style":{"dimensions":{"width":"100%"},"elements":{"link":{"color":{"text":"var:preset|color|light"}}}}} -->
                            <div class="wp-block-button"><a class="wp-block-button__link has-light-color has-luminous-vivid-orange-to-vivid-red-gradient-background has-text-color has-background has-link-color wp-element-button"><?php esc_html_e( 'Get
                                    Started', 'systemstrap' ); ?></a></div>
                            <!-- /wp:button -->
                        </div>
                        <!-- /wp:buttons -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column {"verticalAlignment":"center","width":"30%"} -->
            <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:30%"><!-- wp:group {"className":"is-style-system-panel","style":{"shadow":"none","elements":{"link":{"color":{"text":"var:preset|color|info"}}}},"backgroundColor":"tertiary-bg","textColor":"info","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-info-color has-tertiary-bg-background-color has-text-color has-background has-link-color" style="box-shadow:none"><!-- wp:group {"className":"is-style-system-panel-header","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-header"><!-- wp:heading {"level":3,"style":{"typography":{"textAlign":"center"}}} -->
                        <h3 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Studio', 'systemstrap' ); ?></h3>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:heading {"className":"wp-block-heading has-text-align-center","style":{"typography":{"fontSize":"4rem","fontStyle":"normal","fontWeight":"700"}}} -->
                    <h2 class="wp-block-heading has-text-align-center" style="font-size:4rem;font-style:normal;font-weight:700">$99</h2>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}}} -->
                    <p class="has-text-align-center"><?php esc_html_e( 'For teams managing larger systems.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:list {"className":"is-style-system-list"} -->
                    <ul class="wp-block-list is-style-system-list"><!-- wp:list-item -->
                        <li><?php esc_html_e( 'Everything in Pro', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Team workspaces', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Shared component governance', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Priority implementation support', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php esc_html_e( 'Release tooling', 'systemstrap' ); ?></li>
                        <!-- /wp:list-item -->
                    </ul>
                    <!-- /wp:list -->

                    <!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer"><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
                        <div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline","style":{"dimensions":{"width":"100%"}}} -->
                            <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Contact Sales', 'systemstrap' ); ?></a></div>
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'Application Surface', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'One large Panel establishes application context while nested Groups divide planning, monitoring, and current work into independent native surfaces.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
        <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-header has-secondary-bg-background-color has-background"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
                <div class="wp-block-group"><!-- wp:group {"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>WORKSPACE // RELEASE 1.0</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"level":3} -->
                        <h3 class="wp-block-heading"><?php esc_html_e( 'Workspace Overview', 'systemstrap' ); ?></h3>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:buttons -->
                    <div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
                        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Settings', 'systemstrap' ); ?></a></div>
                        <!-- /wp:button -->

                        <!-- wp:button -->
                        <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'New Task', 'systemstrap' ); ?></a></div>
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
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>PLAN</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"level":3} -->
                        <h3 class="wp-block-heading"><?php esc_html_e( 'Launch', 'systemstrap' ); ?></h3>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph -->
                        <p><?php esc_html_e( 'Prepare content, confirm responsive layouts, and close the release checklist before packaging.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"className":"is-style-system-badge"} -->
                        <p class="is-style-system-badge"><strong><mark style="background-color:#009933" class="has-inline-color"><?php esc_html_e( 'Ready', 'systemstrap' ); ?></mark></strong></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:column -->

                <!-- wp:column -->
                <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-flat-panel has-tertiary-bg-background-color has-background"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>OBSERVE</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"level":3} -->
                        <h3 class="wp-block-heading"><?php esc_html_e( 'Monitor', 'systemstrap' ); ?></h3>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph -->
                        <p><?php esc_html_e( 'Track activity, review feedback, and keep operational signals together after the release moves.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"className":"is-style-system-badge"} -->
                        <p class="is-style-system-badge"><strong><mark style="background-color:#3155A6" class="has-inline-color"><?php esc_html_e( 'Watching', 'systemstrap' ); ?></mark></strong></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:column -->
            </div>
            <!-- /wp:columns -->

            <!-- wp:columns -->
            <div class="wp-block-columns"><!-- wp:column {"width":"68%"} -->
                <div class="wp-block-column" style="flex-basis:68%"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:heading {"level":4} -->
                        <h4 class="wp-block-heading"><?php esc_html_e( 'Current Work', 'systemstrap' ); ?></h4>
                        <!-- /wp:heading -->

                        <!-- wp:list {"className":"is-style-system-list is-action"} -->
                        <ul class="wp-block-list is-style-system-list is-action"><!-- wp:list-item -->
                            <li><?php esc_html_e( 'Finalize homepage composition', 'systemstrap' ); ?></li>
                            <!-- /wp:list-item -->

                            <!-- wp:list-item -->
                            <li><?php esc_html_e( 'Review Pattern Labs', 'systemstrap' ); ?></li>
                            <!-- /wp:list-item -->

                            <!-- wp:list-item -->
                            <li><?php esc_html_e( 'Confirm variation contrast', 'systemstrap' ); ?></li>
                            <!-- /wp:list-item -->

                            <!-- wp:list-item -->
                            <li><?php esc_html_e( 'Prepare release package', 'systemstrap' ); ?></li>
                            <!-- /wp:list-item -->
                        </ul>
                        <!-- /wp:list -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:column -->

                <!-- wp:column {"width":"32%"} -->
                <div class="wp-block-column" style="flex-basis:32%"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-style-system-flat-panel has-tertiary-bg-background-color has-background"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>RELEASE HEALTH</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"fontSize":"display-3"} -->
                        <h2 class="wp-block-heading has-display-3-font-size">96%</h2>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph {"textColor":"success"} -->
                        <p class="has-success-color has-text-color"><?php echo wp_kses_post( __( '<strong>All critical checks green</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:column -->
            </div>
            <!-- /wp:columns -->

            <!-- wp:group {"className":"is-style-system-panel-footer","backgroundColor":"secondary-bg","layout":{"type":"default"}} -->
            <div class="wp-block-group is-style-system-panel-footer has-secondary-bg-background-color has-background"><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right"}} -->
                <div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
                    <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'View Activity', 'systemstrap' ); ?></a></div>
                    <!-- /wp:button -->

                    <!-- wp:button -->
                    <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Open Workspace', 'systemstrap' ); ?></a></div>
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'Panel Color Recipes', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'The same ten color recipes are shown on both Panel treatments. The authored color contract stays the same; only the surface treatment changes. Use these as compact reference specimens for foregrounds, borders, regional surfaces, full surfaces, gradients, patterns, and nested contrast contexts.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:paragraph {"fontSize":"small"} -->
        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>AUTHORING RULE:</strong> a component that establishes a foreground or contrast context should own an explicit background. A gradient or pattern may sit above that backing surface, and nested regions may establish their own independent foreground/background pair.', 'systemstrap' ) ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:heading {"level":3} -->
        <h3 class="wp-block-heading"><?php esc_html_e( 'Flat Panel Recipes', 'systemstrap' ); ?></h3>
        <!-- /wp:heading -->

        <!-- wp:paragraph {"fontSize":"small"} -->
        <p class="has-small-font-size"><?php esc_html_e( 'Quiet surfaces. Color and contrast do the work without System Panel enhancement.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-flat-panel","style":{"elements":{"link":{"color":{"text":"var:preset|color|success"}}}},"backgroundColor":"base","textColor":"success","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-success-color has-base-background-color has-text-color has-background has-link-color"><!-- wp:paragraph {"fontSize":"x-small"} -->
                    <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>FOREGROUND</strong>', 'systemstrap' ) ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:heading {"level":5} -->
                    <h5 class="wp-block-heading"><?php esc_html_e( 'Semantic Ink', 'systemstrap' ); ?></h5>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Base surface with semantic text and currentColor relationships.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-flat-panel","style":{"border":{"width":"1px"}},"backgroundColor":"base","borderColor":"danger","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-border-color has-danger-border-color has-base-background-color has-background" style="border-width:1px"><!-- wp:paragraph {"fontSize":"x-small"} -->
                    <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>BORDER</strong>', 'systemstrap' ) ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:heading {"level":5} -->
                    <h5 class="wp-block-heading"><?php esc_html_e( 'Border Accent', 'systemstrap' ); ?></h5>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Neutral surface with a semantic border accent.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","backgroundColor":"info","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-header has-info-background-color has-background"><!-- wp:paragraph {"fontSize":"x-small"} -->
                        <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>HEADER</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:heading {"level":5} -->
                    <h5 class="wp-block-heading"><?php esc_html_e( 'Header Surface', 'systemstrap' ); ?></h5>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Only the Header owns the semantic background.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:paragraph {"fontSize":"x-small"} -->
                    <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>FOOTER</strong>', 'systemstrap' ) ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:heading {"level":5} -->
                    <h5 class="wp-block-heading"><?php esc_html_e( 'Footer Surface', 'systemstrap' ); ?></h5>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Only the Footer owns the semantic background.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:group {"className":"is-style-system-panel-footer","backgroundColor":"success","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer has-success-background-color has-background"><!-- wp:paragraph {"fontSize":"x-small"} -->
                        <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>Semantic footer</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","backgroundColor":"primary","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-header has-primary-background-color has-background"><!-- wp:paragraph {"fontSize":"x-small"} -->
                        <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>BOOKENDS</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:heading {"level":5} -->
                    <h5 class="wp-block-heading"><?php esc_html_e( 'Header + Footer', 'systemstrap' ); ?></h5>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Matching semantic regions frame a neutral body.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:group {"className":"is-style-system-panel-footer","backgroundColor":"primary","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer has-primary-background-color has-background"><!-- wp:paragraph {"fontSize":"x-small"} -->
                        <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>Matching footer</strong>', 'systemstrap' ) ); ?></p>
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
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-flat-panel","backgroundColor":"warning","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-warning-background-color has-background"><!-- wp:paragraph {"fontSize":"x-small"} -->
                    <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>FULL SURFACE</strong>', 'systemstrap' ) ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:heading {"level":5} -->
                    <h5 class="wp-block-heading"><?php esc_html_e( 'Semantic Surface', 'systemstrap' ); ?></h5>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'The whole Panel owns the semantic background and automatic foreground.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-panel-wrapper","backgroundColor":"danger","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-panel-wrapper has-danger-background-color has-background"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"has-absolute-01-gradient-background is-style-system-flat-panel","backgroundColor":"danger","layout":{"type":"default"},"gradient":"absolute-01"} -->
                    <div class="wp-block-group has-absolute-01-gradient-background is-style-system-flat-panel has-danger-background-color has-background"><!-- wp:paragraph {"fontSize":"x-small"} -->
                        <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>GRADIENT</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"level":5} -->
                        <h5 class="wp-block-heading"><?php esc_html_e( 'Gradient + Backing', 'systemstrap' ); ?></h5>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php esc_html_e( 'A real backing color sits beneath the visual gradient layer.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-flat-panel","style":{"elements":{"link":{"color":{"text":"var:preset|color|info"}}}},"backgroundColor":"base","textColor":"info","gradient":"pattern-70","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-info-color has-pattern-70-gradient-background has-base-background-color has-text-color has-background has-link-color"><!-- wp:paragraph {"fontSize":"x-small"} -->
                    <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>PATTERN</strong>', 'systemstrap' ) ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:heading {"level":5} -->
                    <h5 class="wp-block-heading"><?php esc_html_e( 'Pattern + Ink', 'systemstrap' ); ?></h5>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Base owns contrast while semantic ink drives currentColor pattern geometry.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-flat-panel","backgroundColor":"success","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-success-background-color has-background"><!-- wp:paragraph {"fontSize":"x-small"} -->
                    <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>NESTED</strong>', 'systemstrap' ) ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:heading {"level":5} -->
                    <h5 class="wp-block-heading"><?php esc_html_e( 'Nested Surface', 'systemstrap' ); ?></h5>
                    <!-- /wp:heading -->

                    <!-- wp:group {"className":"is-panel-wrapper","backgroundColor":"base","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-panel-wrapper has-base-background-color has-background"><!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","right":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|20"}}},"layout":{"type":"constrained"}} -->
                        <div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--20)"><!-- wp:paragraph {"fontSize":"small"} -->
                            <p class="has-small-font-size"><?php esc_html_e( 'Outer semantic context with a fresh inner Base context.', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-flat-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","backgroundColor":"info","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-header has-info-background-color has-background"><!-- wp:paragraph {"fontSize":"x-small"} -->
                        <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>SPLIT REGIONS</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:heading {"level":5} -->
                    <h5 class="wp-block-heading"><?php esc_html_e( 'Split Semantics', 'systemstrap' ); ?></h5>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Different regions can own independent semantic surfaces.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:group {"className":"is-style-system-panel-footer","backgroundColor":"warning","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer has-warning-background-color has-background"><!-- wp:paragraph {"fontSize":"x-small"} -->
                        <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>Independent footer surface</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->
        </div>
        <!-- /wp:columns -->

        <!-- wp:heading {"level":3} -->
        <h3 class="wp-block-heading"><?php esc_html_e( 'System Panel Recipes', 'systemstrap' ); ?></h3>
        <!-- /wp:heading -->

        <!-- wp:paragraph {"fontSize":"small"} -->
        <p class="has-small-font-size"><?php esc_html_e( 'The identical recipes on enhanced System Panels. Compare treatment, not markup or color ownership.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-panel","style":{"elements":{"link":{"color":{"text":"var:preset|color|success"}}}},"backgroundColor":"base","textColor":"success","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-success-color has-base-background-color has-text-color has-background has-link-color"><!-- wp:paragraph {"fontSize":"x-small"} -->
                    <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>FOREGROUND</strong>', 'systemstrap' ) ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:heading {"level":5} -->
                    <h5 class="wp-block-heading"><?php esc_html_e( 'Semantic Ink', 'systemstrap' ); ?></h5>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Base surface with semantic text and currentColor relationships.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-panel","style":{"border":{"width":"1px"}},"backgroundColor":"base","borderColor":"danger","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-border-color has-danger-border-color has-base-background-color has-background" style="border-width:1px"><!-- wp:paragraph {"fontSize":"x-small"} -->
                    <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>BORDER</strong>', 'systemstrap' ) ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:heading {"level":5} -->
                    <h5 class="wp-block-heading"><?php esc_html_e( 'Border Accent', 'systemstrap' ); ?></h5>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Neutral surface with a semantic border accent.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","backgroundColor":"info","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-header has-info-background-color has-background"><!-- wp:paragraph {"fontSize":"x-small"} -->
                        <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>HEADER</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:heading {"level":5} -->
                    <h5 class="wp-block-heading"><?php esc_html_e( 'Header Surface', 'systemstrap' ); ?></h5>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Only the Header owns the semantic background.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:paragraph {"fontSize":"x-small"} -->
                    <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>FOOTER</strong>', 'systemstrap' ) ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:heading {"level":5} -->
                    <h5 class="wp-block-heading"><?php esc_html_e( 'Footer Surface', 'systemstrap' ); ?></h5>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Only the Footer owns the semantic background.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:group {"className":"is-style-system-panel-footer","backgroundColor":"success","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer has-success-background-color has-background"><!-- wp:paragraph {"fontSize":"x-small"} -->
                        <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>Semantic footer</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","backgroundColor":"primary","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-header has-primary-background-color has-background"><!-- wp:paragraph {"fontSize":"x-small"} -->
                        <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>BOOKENDS</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:heading {"level":5} -->
                    <h5 class="wp-block-heading"><?php esc_html_e( 'Header + Footer', 'systemstrap' ); ?></h5>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Matching semantic regions frame a neutral body.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:group {"className":"is-style-system-panel-footer","backgroundColor":"primary","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer has-primary-background-color has-background"><!-- wp:paragraph {"fontSize":"x-small"} -->
                        <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>Matching footer</strong>', 'systemstrap' ) ); ?></p>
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
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-panel","backgroundColor":"warning","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-warning-background-color has-background"><!-- wp:paragraph {"fontSize":"x-small"} -->
                    <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>FULL SURFACE</strong>', 'systemstrap' ) ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:heading {"level":5} -->
                    <h5 class="wp-block-heading"><?php esc_html_e( 'Semantic Surface', 'systemstrap' ); ?></h5>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'The whole Panel owns the semantic background and automatic foreground.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-panel-wrapper","backgroundColor":"danger","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-panel-wrapper has-danger-background-color has-background"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"has-absolute-01-gradient-background is-style-system-panel","backgroundColor":"danger","layout":{"type":"default"},"gradient":"absolute-01"} -->
                    <div class="wp-block-group has-absolute-01-gradient-background is-style-system-panel has-danger-background-color has-background"><!-- wp:paragraph {"fontSize":"x-small"} -->
                        <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>GRADIENT</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:heading {"level":5} -->
                        <h5 class="wp-block-heading"><?php esc_html_e( 'Gradient + Backing', 'systemstrap' ); ?></h5>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php esc_html_e( 'A real backing color sits beneath the visual gradient layer.', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-panel","style":{"elements":{"link":{"color":{"text":"var:preset|color|info"}}}},"backgroundColor":"base","textColor":"info","gradient":"pattern-70","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-info-color has-pattern-70-gradient-background has-base-background-color has-text-color has-background has-link-color"><!-- wp:paragraph {"fontSize":"x-small"} -->
                    <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>PATTERN</strong>', 'systemstrap' ) ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:heading {"level":5} -->
                    <h5 class="wp-block-heading"><?php esc_html_e( 'Pattern + Ink', 'systemstrap' ); ?></h5>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Base owns contrast while semantic ink drives currentColor pattern geometry.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-panel","backgroundColor":"success","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-success-background-color has-background"><!-- wp:paragraph {"fontSize":"x-small"} -->
                    <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>NESTED</strong>', 'systemstrap' ) ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:heading {"level":5} -->
                    <h5 class="wp-block-heading"><?php esc_html_e( 'Nested Surface', 'systemstrap' ); ?></h5>
                    <!-- /wp:heading -->

                    <!-- wp:group {"className":"is-panel-wrapper","backgroundColor":"base","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group is-panel-wrapper has-base-background-color has-background"><!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","right":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|20"}}},"layout":{"type":"constrained"}} -->
                        <div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--20)"><!-- wp:paragraph {"fontSize":"small"} -->
                            <p class="has-small-font-size"><?php esc_html_e( 'Outer semantic context with a fresh inner Base context.', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-panel","backgroundColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-base-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","backgroundColor":"info","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-header has-info-background-color has-background"><!-- wp:paragraph {"fontSize":"x-small"} -->
                        <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>SPLIT REGIONS</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:heading {"level":5} -->
                    <h5 class="wp-block-heading"><?php esc_html_e( 'Split Semantics', 'systemstrap' ); ?></h5>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php esc_html_e( 'Different regions can own independent semantic surfaces.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:group {"className":"is-style-system-panel-footer","backgroundColor":"warning","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer has-warning-background-color has-background"><!-- wp:paragraph {"fontSize":"x-small"} -->
                        <p class="has-x-small-font-size"><?php echo wp_kses_post( __( '<strong>Independent footer surface</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->
        </div>
        <!-- /wp:columns -->

        <!-- wp:heading {"level":3} -->
        <h3 class="wp-block-heading"><?php esc_html_e( 'Full Color Fully Loaded Side by Side', 'systemstrap' ); ?></h3>
        <!-- /wp:heading -->

        <!-- wp:columns -->
        <div class="wp-block-columns"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-flat-panel","backgroundColor":"info","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-info-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-header"><!-- wp:heading {"level":5,"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'Panel Heading', 'systemstrap' ) ) ), 1, -1 ); ?>},"style":{"typography":{"textAlign":"left"}}} -->
                        <h5 class="wp-block-heading has-text-align-left"><?php esc_html_e( 'Flat Panel Heading', 'systemstrap' ); ?></h5>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:paragraph {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'Panel Text', 'systemstrap' ) ) ), 1, -1 ); ?>},"style":{"typography":{"textAlign":"left"}}} -->
                    <p class="has-text-align-left"><?php esc_html_e( 'Some quick example text to build on the panel title and make up the bulk of the panel’s content.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer"><!-- wp:paragraph -->
                        <p><?php esc_html_e( 'Panel Footer', 'systemstrap' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'System Panel', 'systemstrap' ) ) ), 1, -1 ); ?>},"className":"is-style-system-panel","backgroundColor":"info","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel has-info-background-color has-background"><!-- wp:group {"className":"is-style-system-panel-header","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-header"><!-- wp:heading {"level":5,"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'Panel Heading', 'systemstrap' ) ) ), 1, -1 ); ?>},"style":{"typography":{"textAlign":"left"}}} -->
                        <h5 class="wp-block-heading has-text-align-left"><?php esc_html_e( 'System Panel Heading', 'systemstrap' ); ?></h5>
                        <!-- /wp:heading -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:paragraph {"metadata":{<?php echo substr( serialize_block_attributes( array( 'name' => __( 'Panel Text', 'systemstrap' ) ) ), 1, -1 ); ?>},"style":{"typography":{"textAlign":"left"}}} -->
                    <p class="has-text-align-left"><?php esc_html_e( 'Some quick example text to build on the panel title and make up the bulk of the panel’s content.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:group {"className":"is-style-system-panel-footer","layout":{"type":"default"}} -->
                    <div class="wp-block-group is-style-system-panel-footer"><!-- wp:paragraph -->
                        <p><?php esc_html_e( 'Panel Footer', 'systemstrap' ); ?></p>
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
        <h2 class="wp-block-heading"><?php esc_html_e( 'Patterns &amp; Texture', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'Pattern gradients are expressive layers, not contrast engines. Each example keeps a deterministic backing surface beneath the visual treatment.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:columns {"className":"is-style-equal-heights"} -->
        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","gradient":"pattern-10","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-pattern-10-gradient-background has-base-background-color has-background"><!-- wp:paragraph {"textColor":"danger","fontSize":"small"} -->
                    <p class="has-danger-color has-text-color has-small-font-size"><?php echo wp_kses_post( __( '<strong>EXPRESSIVE</strong>', 'systemstrap' ) ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Starburst', 'systemstrap' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Campaign energy and geometric depth layered over an explicit Base surface.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","gradient":"pattern-30","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-pattern-30-gradient-background has-base-background-color has-background"><!-- wp:paragraph {"textColor":"info","fontSize":"small"} -->
                    <p class="has-info-color has-text-color has-small-font-size"><?php echo wp_kses_post( __( '<strong>CONTEXTUAL</strong>', 'systemstrap' ) ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Spiral Ring', 'systemstrap' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Current-color geometry that adapts while the owned Base surface keeps contrast deterministic.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","gradient":"pattern-70","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-pattern-70-gradient-background has-base-background-color has-background"><!-- wp:paragraph {"textColor":"success","fontSize":"small"} -->
                    <p class="has-success-color has-text-color has-small-font-size"><?php echo wp_kses_post( __( '<strong>TOPOGRAPHIC</strong>', 'systemstrap' ) ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Contour Map', 'systemstrap' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Map-like linework for field notes, technical layouts, and exploratory compositions.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"base","gradient":"pattern-90","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-pattern-90-gradient-background has-base-background-color has-background"><!-- wp:paragraph {"textColor":"warning","fontSize":"small"} -->
                    <p class="has-warning-color has-text-color has-small-font-size"><?php echo wp_kses_post( __( '<strong>TACTILE</strong>', 'systemstrap' ) ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e( 'Fine Grain', 'systemstrap' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Subtle texture that adds material character without changing the content architecture.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->
        </div>
        <!-- /wp:columns -->

        <!-- wp:group {"className":"is-style-system-flat-panel has-contrast-background-color","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"},"gradient":"pattern-120"} -->
        <div class="wp-block-group is-style-system-flat-panel has-contrast-background-color has-pattern-120-gradient-background has-background"><!-- wp:paragraph -->
            <p><?php echo wp_kses_post( __( '<strong>BLUEPRINT GRID // explicit Contrast backing surface + explicit Light foreground</strong>', 'systemstrap' ) ); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph {"className":"is-style-system-badge"} -->
            <p class="is-style-system-badge"><strong><mark style="background-color:#009933" class="has-inline-color"><?php esc_html_e( 'Deterministic', 'systemstrap' ); ?></mark></strong></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Layered Surfaces', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'Panel Wrapper is the neutral layer between raw Group structure and a full Panel treatment. It keeps the canonical Panel radius while adding no border, padding, or block gap of its own, so authored margins can reveal as much or as little of each background, gradient, or pattern layer as the composition needs.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-panel-wrapper","backgroundColor":"secondary-bg","gradient":"pattern-120","layout":{"type":"constrained"}} -->
        <div class="wp-block-group is-panel-wrapper has-pattern-120-gradient-background has-secondary-bg-background-color has-background"><!-- wp:group {"className":"is-panel-wrapper","style":{"spacing":{"margin":{"top":"var:preset|spacing|20","right":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|20"}}},"backgroundColor":"tertiary-bg","gradient":"pattern-90","layout":{"type":"constrained"}} -->
            <div class="wp-block-group is-panel-wrapper has-pattern-90-gradient-background has-tertiary-bg-background-color has-background" style="margin-top:var(--wp--preset--spacing--20);margin-right:var(--wp--preset--spacing--20);margin-bottom:var(--wp--preset--spacing--20);margin-left:var(--wp--preset--spacing--20)"><!-- wp:group {"className":"is-style-system-flat-panel","style":{"spacing":{"margin":{"top":"var:preset|spacing|20","right":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|20"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-base-background-color has-background" style="margin-top:var(--wp--preset--spacing--20);margin-right:var(--wp--preset--spacing--20);margin-bottom:var(--wp--preset--spacing--20);margin-left:var(--wp--preset--spacing--20)"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
                    <div class="wp-block-group"><!-- wp:group {"layout":{"type":"constrained"}} -->
                        <div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
                            <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>SURFACE STACK // WRAPPER → WRAPPER → PANEL</strong>', 'systemstrap' ) ); ?></p>
                            <!-- /wp:paragraph -->

                            <!-- wp:heading {"level":3} -->
                            <h3 class="wp-block-heading"><?php esc_html_e( 'Depth without inventing another component.', 'systemstrap' ); ?></h3>
                            <!-- /wp:heading -->
                        </div>
                        <!-- /wp:group -->

                        <!-- wp:paragraph {"className":"is-style-system-badge"} -->
                        <p class="is-style-system-badge"><strong><mark style="background-color:#3155A6" class="has-inline-color"><?php esc_html_e( 'Composable', 'systemstrap' ); ?></mark></strong></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:paragraph -->
                    <p><?php esc_html_e( 'Each wrapper carries only visual layering. The innermost Flat Panel remains the real content surface and keeps responsibility for its own spacing, border, and presentation.', 'systemstrap' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:list {"className":"is-style-system-list"} -->
                    <ul class="wp-block-list is-style-system-list"><!-- wp:list-item -->
                        <li><?php echo wp_kses_post( __( '<strong>Outer layer:</strong> Blueprint Grid over Secondary Background.', 'systemstrap' ) ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php echo wp_kses_post( __( '<strong>Middle layer:</strong> Fine Grain over Tertiary Background.', 'systemstrap' ) ); ?></li>
                        <!-- /wp:list-item -->

                        <!-- wp:list-item -->
                        <li><?php echo wp_kses_post( __( '<strong>Content surface:</strong> Base Flat Panel with normal native blocks.', 'systemstrap' ) ); ?></li>
                        <!-- /wp:list-item -->
                    </ul>
                    <!-- /wp:list -->

                    <!-- wp:paragraph {"fontSize":"small"} -->
                    <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>AUTHORING NOTE:</strong> wrappers stay geometrically neutral; authored margins determine how much of each layer is revealed, while the shared radius follows SystemStrap geometry modes automatically.', 'systemstrap' ) ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'Wildlife Field Notes', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'A playful field-guide composition built entirely from native blocks, with an explicit Base surface beneath the topographic pattern so the contrast context remains predictable.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"is-style-system-flat-panel","backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
        <div class="wp-block-group is-style-system-flat-panel has-tertiary-bg-background-color has-background"><!-- wp:group {"className":"is-style-default","style":{"elements":{"link":{"color":{"text":"var:preset|color|vivid-green-cyan"}}},"spacing":{"padding":{"right":"var:preset|spacing|40","left":"var:preset|spacing|40","top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}}},"textColor":"vivid-green-cyan","layout":{"type":"constrained"},"gradient":"pattern-50"} -->
            <div class="wp-block-group is-style-default has-vivid-green-cyan-color has-text-color has-link-color has-pattern-50-gradient-background has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40)"><!-- wp:group {"style":{"css":"filter:blur(0);","elements":{"link":{"color":{"text":"var:preset|color|tertiary-color"}}}},"textColor":"tertiary-color","layout":{"type":"constrained"}} -->
                <div class="wp-block-group has-custom-css has-tertiary-color-color has-text-color has-link-color"><!-- wp:group {"style":{"spacing":{"padding":{"right":"var:preset|spacing|60","left":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
                    <div class="wp-block-group" style="padding-right:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
                        <div class="wp-block-group"><!-- wp:paragraph {"textColor":"success","fontSize":"small"} -->
                            <p class="has-success-color has-text-color has-small-font-size"><?php echo wp_kses_post( __( '<strong>COASTAL FIELD NOTES // TRAIL 07</strong>', 'systemstrap' ) ); ?></p>
                            <!-- /wp:paragraph -->

                            <!-- wp:paragraph {"className":"is-style-system-badge"} -->
                            <p class="is-style-system-badge"><strong><mark style="background-color:#009933" class="has-inline-color"><?php esc_html_e( 'Habitat Open', 'systemstrap' ); ?></mark></strong></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->

                        <!-- wp:heading {"level":3} -->
                        <h3 class="wp-block-heading"><?php esc_html_e( 'Wildlife Along the Trail', 'systemstrap' ); ?></h3>
                        <!-- /wp:heading -->

                        <!-- wp:group {"layout":{"type":"constrained","contentSize":"72ch"}} -->
                        <div class="wp-block-group"><!-- wp:paragraph -->
                            <p><?php esc_html_e( 'Follow the boardwalk through bayou, rookery, and shallows. The content is ordinary WordPress; the atmosphere comes from composition, semantic accents, and one expressive preset layer.', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:columns {"className":"is-style-equal-heights","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}}} -->
                    <div class="wp-block-columns is-style-equal-heights" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","style":{"shadow":"var:preset|shadow|inset"},"backgroundColor":"base","borderColor":"success","layout":{"type":"constrained"}} -->
                            <div class="wp-block-group is-style-system-panel has-border-color has-success-border-color has-base-background-color has-background" style="box-shadow:var(--wp--preset--shadow--inset)"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
                                <div class="wp-block-group"><!-- wp:paragraph {"style":{"spacing":{"padding":{"top":"var:preset|spacing|10","right":"var:preset|spacing|20","bottom":"var:preset|spacing|10","left":"var:preset|spacing|20"}},"border":{"radius":"999px"},"typography":{"textAlign":"center"},"layout":{"selfStretch":"fill","flexSize":null}},"backgroundColor":"tertiary-bg","fontSize":"display-3"} -->
                                    <p class="has-text-align-center has-tertiary-bg-background-color has-background has-display-3-font-size" style="border-radius:999px;padding-top:var(--wp--preset--spacing--10);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--10);padding-left:var(--wp--preset--spacing--20)">🐊</p>
                                    <!-- /wp:paragraph -->
                                </div>
                                <!-- /wp:group -->

                                <!-- wp:paragraph {"textColor":"success","fontSize":"small"} -->
                                <p class="has-success-color has-text-color has-small-font-size"><?php echo wp_kses_post( __( '<strong>ZONE 01 // BAYOU</strong>', 'systemstrap' ) ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:heading {"level":3} -->
                                <h3 class="wp-block-heading"><?php esc_html_e( 'Gator Bayou', 'systemstrap' ); ?></h3>
                                <!-- /wp:heading -->

                                <!-- wp:paragraph -->
                                <p><?php esc_html_e( 'Suspended timber paths cross duckweed channels where alligators move below the boardwalk and bask along the muddy shelf.', 'systemstrap' ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:group {"className":"is-style-system-panel-footer","style":{"border":{"width":"0px","style":"none"}},"layout":{"type":"default"}} -->
                                <div class="wp-block-group is-style-system-panel-footer" style="border-style:none;border-width:0px"><!-- wp:paragraph {"fontSize":"small"} -->
                                    <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>Best window:</strong> early morning', 'systemstrap' ) ); ?></p>
                                    <!-- /wp:paragraph -->
                                </div>
                                <!-- /wp:group -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:column -->

                        <!-- wp:column {"verticalAlignment":"center"} -->
                        <div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"className":"is-style-system-panel","style":{"shadow":"var:preset|shadow|inset"},"backgroundColor":"base","borderColor":"danger","layout":{"type":"constrained"}} -->
                            <div class="wp-block-group is-style-system-panel has-border-color has-danger-border-color has-base-background-color has-background" style="box-shadow:var(--wp--preset--shadow--inset)"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
                                <div class="wp-block-group"><!-- wp:paragraph {"style":{"spacing":{"padding":{"top":"var:preset|spacing|10","right":"var:preset|spacing|20","bottom":"var:preset|spacing|10","left":"var:preset|spacing|20"}},"border":{"radius":"999px"},"typography":{"textAlign":"center"},"layout":{"selfStretch":"fill","flexSize":null}},"backgroundColor":"tertiary-bg","fontSize":"display-3"} -->
                                    <p class="has-text-align-center has-tertiary-bg-background-color has-background has-display-3-font-size" style="border-radius:999px;padding-top:var(--wp--preset--spacing--10);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--10);padding-left:var(--wp--preset--spacing--20)">🦩</p>
                                    <!-- /wp:paragraph -->
                                </div>
                                <!-- /wp:group -->

                                <!-- wp:paragraph {"textColor":"danger","fontSize":"small"} -->
                                <p class="has-danger-color has-text-color has-small-font-size"><?php echo wp_kses_post( __( '<strong>ZONE 02 // ROOKERY</strong>', 'systemstrap' ) ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:heading {"level":3} -->
                                <h3 class="wp-block-heading"><?php esc_html_e( 'Rookery Tower', 'systemstrap' ); ?></h3>
                                <!-- /wp:heading -->

                                <!-- wp:paragraph -->
                                <p><?php esc_html_e( 'Climb above the canopy to watch herons, egrets, and migrating flamingos gather around the exposed nesting islands.', 'systemstrap' ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:group {"className":"is-style-system-panel-footer","style":{"border":{"width":"0px","style":"none"}},"layout":{"type":"default"}} -->
                                <div class="wp-block-group is-style-system-panel-footer" style="border-style:none;border-width:0px"><!-- wp:paragraph {"fontSize":"small"} -->
                                    <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>Best window:</strong> late afternoon', 'systemstrap' ) ); ?></p>
                                    <!-- /wp:paragraph -->
                                </div>
                                <!-- /wp:group -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:column -->

                        <!-- wp:column -->
                        <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-panel","style":{"shadow":"var:preset|shadow|inset"},"backgroundColor":"base","borderColor":"info","layout":{"type":"constrained"}} -->
                            <div class="wp-block-group is-style-system-panel has-border-color has-info-border-color has-base-background-color has-background" style="box-shadow:var(--wp--preset--shadow--inset)"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
                                <div class="wp-block-group"><!-- wp:paragraph {"style":{"spacing":{"padding":{"top":"var:preset|spacing|10","right":"var:preset|spacing|20","bottom":"var:preset|spacing|10","left":"var:preset|spacing|20"}},"border":{"radius":"999px"},"typography":{"textAlign":"center"},"layout":{"selfStretch":"fill","flexSize":null}},"backgroundColor":"tertiary-bg","fontSize":"display-3"} -->
                                    <p class="has-text-align-center has-tertiary-bg-background-color has-background has-display-3-font-size" style="border-radius:999px;padding-top:var(--wp--preset--spacing--10);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--10);padding-left:var(--wp--preset--spacing--20)">🐢</p>
                                    <!-- /wp:paragraph -->
                                </div>
                                <!-- /wp:group -->

                                <!-- wp:paragraph {"textColor":"info","fontSize":"small"} -->
                                <p class="has-info-color has-text-color has-small-font-size"><?php echo wp_kses_post( __( '<strong>ZONE 03 // SHALLOWS</strong>', 'systemstrap' ) ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:heading {"level":3} -->
                                <h3 class="wp-block-heading"><?php esc_html_e( 'Turtle Shallows', 'systemstrap' ); ?></h3>
                                <!-- /wp:heading -->

                                <!-- wp:paragraph -->
                                <p><?php esc_html_e( 'Explore shaded banks where snapping turtles, sliders, and chorus frogs gather in slow water beneath cypress roots.', 'systemstrap' ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:group {"className":"is-style-system-panel-footer","style":{"border":{"width":"0px","style":"none"}},"layout":{"type":"default"}} -->
                                <div class="wp-block-group is-style-system-panel-footer" style="border-style:none;border-width:0px"><!-- wp:paragraph {"fontSize":"small"} -->
                                    <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>Best window:</strong> after rainfall', 'systemstrap' ) ); ?></p>
                                    <!-- /wp:paragraph -->
                                </div>
                                <!-- /wp:group -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:column -->
                    </div>
                    <!-- /wp:columns -->

                    <!-- wp:group {"style":{"spacing":{"padding":{"right":"var:preset|spacing|50","left":"var:preset|spacing|50"}},"shadow":"none","css":"transform:rotate(-1deg); "},"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group has-custom-css" style="padding-right:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);box-shadow:none"><!-- wp:group {"className":"is-style-system-panel","style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}},"shadow":"6px 6px 9px rgba(0, 0, 0, 0.24)","border":{"top":{"color":"var:preset|color|border-color","width":"1px"},"right":{"color":"var:preset|color|border-color","width":"2px"},"bottom":{"color":"var:preset|color|border-color","width":"4px"},"left":{"color":"var:preset|color|border-color","width":"1px"},"radius":{"topLeft":"3px","topRight":"3px","bottomLeft":"3px","bottomRight":"3px"}}},"backgroundColor":"warning","layout":{"type":"constrained"}} -->
                        <div class="wp-block-group is-style-system-panel has-warning-background-color has-background" style="border-top-left-radius:3px;border-top-right-radius:3px;border-bottom-left-radius:3px;border-bottom-right-radius:3px;border-top-color:var(--wp--preset--color--border-color);border-top-width:1px;border-right-color:var(--wp--preset--color--border-color);border-right-width:2px;border-bottom-color:var(--wp--preset--color--border-color);border-bottom-width:4px;border-left-color:var(--wp--preset--color--border-color);border-left-width:1px;padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20);box-shadow:6px 6px 9px rgba(0, 0, 0, 0.24)"><!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}},"shadow":"var:preset|shadow|inset","border":{"bottom":{"color":"var:preset|color|current-mix","width":"3px"},"radius":{"topLeft":"5px","topRight":"5px","bottomLeft":"5px","bottomRight":"5px"},"top":{"color":"var:preset|color|border-color","width":"1px"}}},"textColor":"contrast","layout":{"type":"constrained"},"gradient":"pattern-70"} -->
                            <div class="wp-block-group has-contrast-color has-text-color has-link-color has-pattern-70-gradient-background has-background" style="border-top-left-radius:5px;border-top-right-radius:5px;border-bottom-left-radius:5px;border-bottom-right-radius:5px;border-top-color:var(--wp--preset--color--border-color);border-top-width:1px;border-bottom-color:var(--wp--preset--color--current-mix);border-bottom-width:3px;box-shadow:var(--wp--preset--shadow--inset)"><!-- wp:group {"className":"is-style-default","style":{"spacing":{"padding":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0","left":"var:preset|spacing|0","right":"var:preset|spacing|0"}},"elements":{"link":{"color":{"text":"var:preset|color|light"}}}},"textColor":"light","layout":{"type":"constrained"},"gradient":"pattern-80"} -->
                                <div class="wp-block-group is-style-default has-light-color has-text-color has-link-color has-pattern-80-gradient-background has-background" style="padding-top:var(--wp--preset--spacing--0);padding-right:var(--wp--preset--spacing--0);padding-bottom:var(--wp--preset--spacing--0);padding-left:var(--wp--preset--spacing--0)"><!-- wp:paragraph {"className":"is-style-system-badge","style":{"elements":{"link":{"color":{"text":"var:preset|color|dark"}}}},"textColor":"dark"} -->
                                    <p class="is-style-system-badge has-dark-color has-text-color has-link-color"><strong><?php esc_html_e( 'Trail conditions:', 'systemstrap' ); ?></strong> <br><?php esc_html_e( 'Boardwalk', 'systemstrap' ); ?> <mark style="background-color:#0085BA" class="has-inline-color"><?php esc_html_e( 'dry', 'systemstrap' ); ?></mark> <?php esc_html_e( '· Observation tower', 'systemstrap' ); ?> <mark style="background-color:#009933" class="has-inline-color"><?php esc_html_e( 'open', 'systemstrap' ); ?></mark> <?php esc_html_e( '· North loop', 'systemstrap' ); ?> <mark style="background-color:#C1403B" class="has-inline-color"><?php esc_html_e( 'muddy', 'systemstrap' ); ?></mark></p>
                                    <!-- /wp:paragraph -->

                                    <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right"}} -->
                                    <div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"light","className":"is-style-button-square","fontSize":"small","systemDialogAction":true,"systemDialogTemplatePart":"offcanvas-part"} -->
                                        <div class="wp-block-button is-style-button-square"><a class="wp-block-button__link has-light-background-color has-background has-small-font-size has-custom-font-size wp-element-button"><?php esc_html_e( 'Open Field Map', 'systemstrap' ); ?></a></div>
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
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading"><?php esc_html_e( 'SystemStrap Mission Control', 'systemstrap' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p><?php esc_html_e( 'A complete application shell made from native Groups. The outer Panel establishes the workspace, nested surfaces divide responsibility, and Header and Footer regions anchor action without introducing a custom application component.', 'systemstrap' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"has-base-background-color is-panel-wrapper","gradient":"accent-150","layout":{"type":"default"}} -->
        <div class="wp-block-group has-base-background-color is-panel-wrapper has-accent-150-gradient-background has-background"><!-- wp:group {"className":"is-style-system-flat-panel","gradient":"pattern-130","layout":{"type":"constrained"}} -->
            <div class="wp-block-group is-style-system-flat-panel has-pattern-130-gradient-background has-background"><!-- wp:group {"className":"is-style-system-panel-header has-base-background-color","gradient":"absolute-03","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel-header has-base-background-color has-absolute-03-gradient-background has-background"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
                    <div class="wp-block-group"><!-- wp:group {"layout":{"type":"constrained"}} -->
                        <div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
                            <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>OPERATIONS // LIVE // RC-11</strong>', 'systemstrap' ) ); ?></p>
                            <!-- /wp:paragraph -->

                            <!-- wp:heading {"level":3,"fontSize":"display-4"} -->
                            <h3 class="wp-block-heading has-display-4-font-size"><?php esc_html_e( 'Mission Control', 'systemstrap' ); ?></h3>
                            <!-- /wp:heading -->

                            <!-- wp:paragraph -->
                            <p><?php esc_html_e( 'A composable command surface for the final release run.', 'systemstrap' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->

                        <!-- wp:buttons -->
                        <div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
                            <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Review Queue', 'systemstrap' ); ?></a></div>
                            <!-- /wp:button -->

                            <!-- wp:button -->
                            <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Launch Run', 'systemstrap' ); ?></a></div>
                            <!-- /wp:button -->
                        </div>
                        <!-- /wp:buttons -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->

                <!-- wp:group {"className":"is-style-system-flat-panel has-secondary-bg-background-color","gradient":"absolute-04","layout":{"type":"constrained"}} -->
                <div class="wp-block-group is-style-system-flat-panel has-secondary-bg-background-color has-absolute-04-gradient-background has-background"><!-- wp:group {"className":"is-style-default","backgroundColor":"tertiary-bg","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
                    <div class="wp-block-group is-style-default has-tertiary-bg-background-color has-background"><!-- wp:paragraph {"style":{"layout":{"selfStretch":"fit","flexSize":null}}} -->
                        <p><?php echo wp_kses_post( __( '<strong>Release candidate RC-11 is ready for final inspection.</strong>', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"className":"is-style-system-badge","style":{"typography":{"textAlign":"right"}}} -->
                        <p class="has-text-align-right is-style-system-badge"><strong><mark style="background-color:#009933" class="has-inline-color has-light-color"><?php esc_html_e( 'ALL SYSTEMS NOMINAL', 'systemstrap' ); ?></mark></strong></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->

                <!-- wp:columns {"className":"is-style-equal-heights"} -->
                <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
                    <div class="wp-block-column"><!-- wp:columns {"className":"is-style-equal-heights"} -->
                        <div class="wp-block-columns is-style-equal-heights"><!-- wp:column -->
                            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-secondary-bg-background-color","style":{"background":{"gradient":"var:preset|gradient|absolute-04"}},"backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                                <div class="wp-block-group is-style-system-flat-panel has-secondary-bg-background-color has-tertiary-bg-background-color has-background"><!-- wp:paragraph {"fontSize":"small"} -->
                                    <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>READINESS</strong>', 'systemstrap' ) ); ?></p>
                                    <!-- /wp:paragraph -->

                                    <!-- wp:heading {"fontSize":"display-3"} -->
                                    <h2 class="wp-block-heading has-display-3-font-size">96%</h2>
                                    <!-- /wp:heading -->

                                    <!-- wp:paragraph {"textColor":"success"} -->
                                    <p class="has-success-color has-text-color"><?php echo wp_kses_post( __( '<strong>One visual review remains</strong>', 'systemstrap' ) ); ?></p>
                                    <!-- /wp:paragraph -->
                                </div>
                                <!-- /wp:group -->
                            </div>
                            <!-- /wp:column -->

                            <!-- wp:column -->
                            <div class="wp-block-column"><!-- wp:group {"className":"is-style-system-flat-panel has-secondary-bg-background-color","style":{"background":{"gradient":"var:preset|gradient|absolute-04"}},"backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                                <div class="wp-block-group is-style-system-flat-panel has-secondary-bg-background-color has-tertiary-bg-background-color has-background"><!-- wp:paragraph {"fontSize":"small"} -->
                                    <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>CHECKS</strong>', 'systemstrap' ) ); ?></p>
                                    <!-- /wp:paragraph -->

                                    <!-- wp:heading {"fontSize":"display-3"} -->
                                    <h2 class="wp-block-heading has-display-3-font-size">48/48</h2>
                                    <!-- /wp:heading -->

                                    <!-- wp:paragraph {"textColor":"success"} -->
                                    <p class="has-success-color has-text-color"><?php echo wp_kses_post( __( '<strong>Registry and parser green</strong>', 'systemstrap' ) ); ?></p>
                                    <!-- /wp:paragraph -->
                                </div>
                                <!-- /wp:group -->
                            </div>
                            <!-- /wp:column -->
                        </div>
                        <!-- /wp:columns -->

                        <!-- wp:group {"className":"is-style-system-flat-panel has-secondary-bg-background-color","style":{"background":{"gradient":"var:preset|gradient|absolute-04"}},"backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                        <div class="wp-block-group is-style-system-flat-panel has-secondary-bg-background-color has-tertiary-bg-background-color has-background"><!-- wp:paragraph {"fontSize":"small"} -->
                            <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>WARNINGS</strong>', 'systemstrap' ) ); ?></p>
                            <!-- /wp:paragraph -->

                            <!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
                            <div class="wp-block-group"><!-- wp:heading {"fontSize":"display-3"} -->
                                <h2 class="wp-block-heading has-display-3-font-size">0</h2>
                                <!-- /wp:heading -->

                                <!-- wp:paragraph {"textColor":"warning"} -->
                                <p class="has-warning-color has-text-color"><?php echo wp_kses_post( __( '<strong>No warnings detected</strong> ', 'systemstrap' ) ); ?></p>
                                <!-- /wp:paragraph -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column {"width":"50%"} -->
                    <div class="wp-block-column" style="flex-basis:50%"><!-- wp:group {"className":"is-style-system-flat-panel has-secondary-bg-background-color","style":{"background":{"gradient":"var:preset|gradient|absolute-04"}},"backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                        <div class="wp-block-group is-style-system-flat-panel has-secondary-bg-background-color has-tertiary-bg-background-color has-background"><!-- wp:paragraph {"fontSize":"small"} -->
                            <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>OPEN ITEMS</strong>', 'systemstrap' ) ); ?></p>
                            <!-- /wp:paragraph -->

                            <!-- wp:heading {"fontSize":"display-3"} -->
                            <h2 class="wp-block-heading has-display-3-font-size">3</h2>
                            <!-- /wp:heading -->

                            <!-- wp:paragraph {"textColor":"warning"} -->
                            <p class="has-warning-color has-text-color"><?php echo wp_kses_post( __( '<strong>Assigned and in motion</strong>', 'systemstrap' ) ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->

                        <!-- wp:group {"className":"is-style-system-flat-panel has-secondary-bg-background-color","style":{"background":{"gradient":"var:preset|gradient|absolute-04"}},"backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                        <div class="wp-block-group is-style-system-flat-panel has-secondary-bg-background-color has-tertiary-bg-background-color has-background"><!-- wp:paragraph {"fontSize":"small"} -->
                            <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>WINDOW</strong>', 'systemstrap' ) ); ?></p>
                            <!-- /wp:paragraph -->

                            <!-- wp:heading {"fontSize":"display-3"} -->
                            <h2 class="wp-block-heading has-display-3-font-size">02:30</h2>
                            <!-- /wp:heading -->

                            <!-- wp:paragraph {"textColor":"info"} -->
                            <p class="has-info-color has-text-color"><?php echo wp_kses_post( __( '<strong>Planned deployment time</strong>', 'systemstrap' ) ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->
                </div>
                <!-- /wp:columns -->

                <!-- wp:columns {"className":"is-style-equal-heights"} -->
                <div class="wp-block-columns is-style-equal-heights"><!-- wp:column {"width":"58%"} -->
                    <div class="wp-block-column" style="flex-basis:58%"><!-- wp:group {"className":"is-style-system-flat-panel has-secondary-bg-background-color","style":{"background":{"gradient":"var:preset|gradient|absolute-04"}},"backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                        <div class="wp-block-group is-style-system-flat-panel has-secondary-bg-background-color has-tertiary-bg-background-color has-background"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
                            <div class="wp-block-group"><!-- wp:heading {"level":4} -->
                                <h4 class="wp-block-heading"><?php esc_html_e( 'Release Runbook', 'systemstrap' ); ?></h4>
                                <!-- /wp:heading -->

                                <!-- wp:paragraph {"className":"is-style-system-badge"} -->
                                <p class="is-style-system-badge"><strong><mark style="background-color:#0085BA" class="has-inline-color has-light-color"><?php esc_html_e( '4 Stages', 'systemstrap' ); ?></mark></strong></p>
                                <!-- /wp:paragraph -->
                            </div>
                            <!-- /wp:group -->

                            <!-- wp:list {"className":"is-style-system-list is-action"} -->
                            <ul class="wp-block-list is-style-system-list is-action"><!-- wp:list-item -->
                                <li><?php esc_html_e( 'Freeze release candidate', 'systemstrap' ); ?></li>
                                <!-- /wp:list-item -->

                                <!-- wp:list-item -->
                                <li><?php esc_html_e( 'Verify color and contrast fixtures', 'systemstrap' ); ?></li>
                                <!-- /wp:list-item -->

                                <!-- wp:list-item -->
                                <li><?php esc_html_e( 'Package distribution archive', 'systemstrap' ); ?></li>
                                <!-- /wp:list-item -->

                                <!-- wp:list-item -->
                                <li><?php esc_html_e( 'Approve and publish release', 'systemstrap' ); ?></li>
                                <!-- /wp:list-item -->
                            </ul>
                            <!-- /wp:list -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column {"width":"42%"} -->
                    <div class="wp-block-column" style="flex-basis:42%"><!-- wp:group {"className":"is-style-system-flat-panel has-secondary-bg-background-color","style":{"background":{"gradient":"var:preset|gradient|absolute-04"}},"backgroundColor":"tertiary-bg","layout":{"type":"constrained"}} -->
                        <div class="wp-block-group is-style-system-flat-panel has-secondary-bg-background-color has-tertiary-bg-background-color has-background"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
                            <div class="wp-block-group"><!-- wp:heading {"level":4} -->
                                <h4 class="wp-block-heading"><?php esc_html_e( 'Release Pipeline', 'systemstrap' ); ?></h4>
                                <!-- /wp:heading -->

                                <!-- wp:paragraph {"className":"is-style-system-badge"} -->
                                <p class="is-style-system-badge"><strong><mark style="background-color:#009933" class="has-inline-color has-light-color"><?php esc_html_e( 'Ready', 'systemstrap' ); ?></mark></strong></p>
                                <!-- /wp:paragraph -->
                            </div>
                            <!-- /wp:group -->

                            <!-- wp:list {"className":"is-style-system-list"} -->
                            <ul class="wp-block-list is-style-system-list"><!-- wp:list-item -->
                                <li><?php echo wp_kses_post( __( '<strong>BUILD</strong> — complete', 'systemstrap' ) ); ?></li>
                                <!-- /wp:list-item -->

                                <!-- wp:list-item -->
                                <li><?php echo wp_kses_post( __( '<strong>VERIFY</strong> — complete', 'systemstrap' ) ); ?></li>
                                <!-- /wp:list-item -->

                                <!-- wp:list-item -->
                                <li><?php echo wp_kses_post( __( '<strong>SHIP</strong> — awaiting approval', 'systemstrap' ) ); ?></li>
                                <!-- /wp:list-item -->
                            </ul>
                            <!-- /wp:list -->

                            <!-- wp:group {"className":"is-style-default","layout":{"type":"default"}} -->
                            <div class="wp-block-group is-style-default"><!-- wp:paragraph {"fontSize":"small"} -->
                                <p class="has-small-font-size"><?php esc_html_e( 'No blockers. Rollback package verified.', 'systemstrap' ); ?></p>
                                <!-- /wp:paragraph -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->
                </div>
                <!-- /wp:columns -->

                <!-- wp:group {"className":"is-style-system-panel-footer has-base-background-color","gradient":"absolute-03","layout":{"type":"default"}} -->
                <div class="wp-block-group is-style-system-panel-footer has-base-background-color has-absolute-03-gradient-background has-background"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
                    <div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
                        <p class="has-small-font-size"><?php echo wp_kses_post( __( '<strong>LAST CHECK:</strong> contrast fixtures verified across representative light and dark variations.', 'systemstrap' ) ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right"}} -->
                        <div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
                            <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Export Report', 'systemstrap' ); ?></a></div>
                            <!-- /wp:button -->

                            <!-- wp:button -->
                            <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Approve Release', 'systemstrap' ); ?></a></div>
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

</div>
<!-- /wp:group -->
