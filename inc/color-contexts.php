<?php

/**
 * Column color-context block styles.
 *
 * @package systemstrap
 */

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Validates a theme-owned CSS custom-property value.
 *
 * @param mixed $value Candidate CSS value.
 * @return string
 */
function strap_color_context_css_value($value)
{
	if (! is_string($value)) {
		return '';
	}

	$value = trim($value);
	if ('' === $value || preg_match('/[\x00-\x1F\x7F{};<>]/', $value)) {
		return '';
	}

	return $value;
}

/**
 * Converts the generator's rgb() output to a raw RGB triplet.
 *
 * @param string $color Hex color.
 * @return string
 */
function strap_color_context_rgb_triplet($color)
{
	$generator = new Strap_ColorGenerator($color);
	$rgb       = $generator->hex_to_rgb($color);

	return str_replace(['rgb(', 'rgba(', ')'], '', $rgb);
}

/**
 * Resolves the typography companion for each color variation.
 *
 * @return array
 */
function strap_get_color_context_typography_map()
{
	static $typography_map = null;

	if (null !== $typography_map) {
		return $typography_map;
	}

	$typography_map = [];
	$theme_dirs     = array_unique([get_stylesheet_directory(), get_template_directory()]);
	$resolve_file   = static function ($relative_path) use ($theme_dirs) {
		if (! is_string($relative_path) || '' === $relative_path || str_contains($relative_path, '..')) {
			return '';
		}

		foreach ($theme_dirs as $theme_dir) {
			$file = $theme_dir . '/' . ltrim($relative_path, '/');

			if (is_file($file) && is_readable($file)) {
				return $file;
			}
		}

		return '';
	};
	$manifest_file = $resolve_file('assets/typography-pairing-manifest.json');

	if ('' === $manifest_file) {
		return $typography_map;
	}

	$manifest = json_decode(file_get_contents($manifest_file), true);
	if (! is_array($manifest) || empty($manifest['pairings']) || ! is_array($manifest['pairings'])) {
		return $typography_map;
	}

	foreach ($manifest['pairings'] as $pairing) {
		$color_path      = $pairing['color'] ?? '';
		$typography_path = $pairing['typography'] ?? '';

		if (
			! is_string($color_path) ||
			0 !== strpos($color_path, 'styles/colors/') ||
			! is_string($typography_path) ||
			('theme.json' !== $typography_path && 0 !== strpos($typography_path, 'styles/typography/'))
		) {
			continue;
		}

		$typography_file = $resolve_file($typography_path);
		if ('' === $typography_file) {
			continue;
		}

		$typography_data = json_decode(file_get_contents($typography_file), true);
		$font_families   = $typography_data['settings']['typography']['fontFamilies'] ?? [];

		if (! is_array($font_families) || empty($font_families)) {
			continue;
		}

		$color_slug                  = sanitize_title(pathinfo($color_path, PATHINFO_FILENAME));
		$typography_map[$color_slug] = $font_families;
	}

	return $typography_map;
}

/**
 * Builds one scoped Column color-context stylesheet.
 *
 * @param string $style_slug Block-style slug.
 * @param array  $palette    Theme JSON palette.
 * @param array  $gradients  Theme JSON gradients.
 * @param array  $fonts      Paired Theme JSON font families.
 * @return string
 */
function strap_build_color_context_css($style_slug, $palette, $gradients, $fonts = [])
{
	$target_slugs   = ['primary', 'secondary', 'success', 'info', 'warning', 'danger', 'light', 'dark'];
	$rgb_only_slugs = ['base', 'contrast', 'secondary-bg', 'secondary-color', 'tertiary-bg', 'tertiary-color', 'border-color'];
	$font_slugs     = ['body', 'heading', 'display', 'button', 'monospace'];
	$suffixes       = [10, 20, 30, 40, 50, 60, 70, 80, 90];
	$declarations   = [];

	foreach ($palette as $color) {
		$slug  = sanitize_title($color['slug'] ?? '');
		$value = strap_color_context_css_value($color['color'] ?? '');

		if ('' === $slug || '' === $value) {
			continue;
		}

		$declarations["--wp--preset--color--{$slug}"] = $value;

		if (! preg_match('/^#[0-9a-f]{6}$/i', $value)) {
			continue;
		}

		if (in_array($slug, $rgb_only_slugs, true)) {
			$declarations["--wp--preset--color--{$slug}-rgb"] = strap_color_context_rgb_triplet($value);
			continue;
		}

		if (! in_array($slug, $target_slugs, true)) {
			continue;
		}

		$generator = new Strap_ColorGenerator($value);
		$shades    = $generator->createExtendedPalette(10.0);

		foreach ($shades as $index => $shade) {
			if (! isset($suffixes[$index])) {
				continue;
			}

			$declarations["--wp--preset--color--{$slug}-{$suffixes[$index]}"] = $shade;
		}

		$declarations["--wp--preset--color--{$slug}-rgb"]  = strap_color_context_rgb_triplet($value);
		$declarations["--wp--preset--color--{$slug}-text"] = $generator->parse_the_contrast($value);

		if (isset($shades[5])) {
			$declarations["--wp--preset--color--{$slug}-shadow-rgb"] = strap_color_context_rgb_triplet($shades[5]);
		}
	}

	foreach ($gradients as $gradient) {
		$slug  = sanitize_title($gradient['slug'] ?? '');
		$value = strap_color_context_css_value($gradient['gradient'] ?? '');

		if ('' === $slug || '' === $value) {
			continue;
		}

		$declarations["--wp--preset--gradient--{$slug}"] = $value;
	}

	foreach ($fonts as $font) {
		$slug  = sanitize_title($font['slug'] ?? '');
		$value = strap_color_context_css_value($font['fontFamily'] ?? '');

		if (! in_array($slug, $font_slugs, true) || '' === $value) {
			continue;
		}

		$declarations["--wp--preset--font-family--{$slug}"] = $value;
	}

	if (empty($declarations)) {
		return '';
	}

	$css = ".wp-block-column.is-style-{$style_slug} {\n";
	foreach ($declarations as $property => $value) {
		$css .= "\t{$property}: {$value};\n";
	}

	return $css . "}\n";
}

/**
 * Discovers color variations and prepares their Column block styles.
 *
 * @return array
 */
function strap_get_color_context_variations()
{
	static $variations = null;

	if (null !== $variations) {
		return $variations;
	}

	$variations = [];
	$files      = [];
	$typography = strap_get_color_context_typography_map();
	$theme_dirs = array_unique([get_template_directory(), get_stylesheet_directory()]);

	foreach ($theme_dirs as $theme_dir) {
		$discovered_files = glob($theme_dir . '/styles/colors/*.json');
		if (! is_array($discovered_files)) {
			continue;
		}

		sort($discovered_files, SORT_STRING);
		foreach ($discovered_files as $file) {
			$files[pathinfo($file, PATHINFO_FILENAME)] = $file;
		}
	}

	$labels = [
		'Aurora'                  => __('Aurora', 'systemstrap'),
		'Cobalt'                  => __('Cobalt', 'systemstrap'),
		'Coffee'                  => __('Coffee', 'systemstrap'),
		'Dark Aurora'             => __('Dark Aurora', 'systemstrap'),
		'Dark Cobalt'             => __('Dark Cobalt', 'systemstrap'),
		'Dark Coffee'             => __('Dark Coffee', 'systemstrap'),
		'Dark Default'            => __('Dark Default', 'systemstrap'),
		'Dark Forest'             => __('Dark Forest', 'systemstrap'),
		'Dark Neon Pop'           => __('Dark Neon Pop', 'systemstrap'),
		'Dark Ocean'              => __('Dark Ocean', 'systemstrap'),
		'Dark Radioactive Cactus' => __('Dark Radioactive Cactus', 'systemstrap'),
		'Dark Rosewood'           => __('Dark Rosewood', 'systemstrap'),
		'Dark Sand'               => __('Dark Sand', 'systemstrap'),
		'Dark Slate'              => __('Dark Slate', 'systemstrap'),
		'Forest'                  => __('Forest', 'systemstrap'),
		'Neon Pop'                => __('Neon Pop', 'systemstrap'),
		'Ocean'                   => __('Ocean', 'systemstrap'),
		'Radioactive Cactus'      => __('Radioactive Cactus', 'systemstrap'),
		'Rosewood'                => __('Rosewood', 'systemstrap'),
		'Sand'                    => __('Sand', 'systemstrap'),
		'Slate'                   => __('Slate', 'systemstrap'),
		'WordSmith'               => __('WordSmith', 'systemstrap'),
		'WordSmith Dark'          => __('WordSmith Dark', 'systemstrap'),
		'Wylde'                   => __('Wylde', 'systemstrap'),
		'Wylde Dark'              => __('Wylde Dark', 'systemstrap'),
	];

	ksort($files, SORT_STRING);
	foreach ($files as $file) {
		if (! is_readable($file)) {
			continue;
		}

		$data = json_decode(file_get_contents($file), true);

		if (! is_array($data)) {
			continue;
		}

		$variation_slug = sanitize_title(pathinfo($file, PATHINFO_FILENAME));
		$palette        = $data['settings']['color']['palette'] ?? [];
		$gradients      = $data['settings']['color']['gradients'] ?? [];

		if ('' === $variation_slug || ! is_array($palette) || empty($palette)) {
			continue;
		}

		$style_slug = 'color-' . $variation_slug;
		$css        = strap_build_color_context_css(
			$style_slug,
			$palette,
			is_array($gradients) ? $gradients : [],
			$typography[$variation_slug] ?? []
		);

		if ('' === $css) {
			continue;
		}

		$title = sanitize_text_field($data['title'] ?? ucwords(str_replace(['-', '_'], ' ', $variation_slug)));
		$title = preg_replace('/\s+Colors$/i', '', $title);

		$variations[] = [
			'name'         => $style_slug,
			'label'        => $labels[$title] ?? $title,
			'inline_style' => $css,
		];
	}

	return $variations;
}

/**
 * Stores the color-context styles found on rendered frontend Columns.
 *
 * @param string $style_name Optional registered block-style name to store.
 * @return array
 */
function strap_rendered_color_contexts($style_name = '')
{
	static $rendered_contexts = [];

	if ('' !== $style_name) {
		$rendered_contexts[$style_name] = true;
	}

	return array_keys($rendered_contexts);
}

/**
 * Records exact registered color-context classes while Columns render.
 *
 * @param string $block_content Rendered Column markup.
 * @param array  $block         Parsed Column block.
 * @return string
 */
function strap_track_rendered_color_contexts($block_content, $block)
{
	if (is_admin()) {
		return $block_content;
	}

	$class_name = $block['attrs']['className'] ?? '';
	if (! is_string($class_name) || '' === trim($class_name)) {
		return $block_content;
	}

	$classes = preg_split('/\s+/', trim($class_name));
	if (! is_array($classes)) {
		return $block_content;
	}

	foreach (strap_get_color_context_variations() as $variation) {
		$style_name = $variation['name'] ?? '';
		if ('' === $style_name || ! in_array('is-style-' . $style_name, $classes, true)) {
			continue;
		}

		strap_rendered_color_contexts($style_name);
	}

	return $block_content;
}
add_filter('render_block_core/column', 'strap_track_rendered_color_contexts', 10, 2);

/**
 * Keeps only rendered SystemStrap color contexts on the frontend Column handle.
 */
function strap_limit_frontend_color_context_styles()
{
	if (is_admin()) {
		return;
	}

	$handle       = 'wp-block-column';
	$after_styles = wp_styles()->get_data($handle, 'after');
	if (! is_array($after_styles) || empty($after_styles)) {
		return;
	}

	$variations = strap_get_color_context_variations();
	$owned_css  = [];
	$used       = array_flip(strap_rendered_color_contexts());

	foreach ($variations as $variation) {
		if (! empty($variation['inline_style'])) {
			$owned_css[$variation['inline_style']] = true;
		}
	}

	$filtered_styles = [];
	foreach ($after_styles as $after_style) {
		if (! isset($owned_css[$after_style])) {
			$filtered_styles[] = $after_style;
		}
	}

	foreach ($variations as $variation) {
		$style_name = $variation['name'] ?? '';
		if ('' !== $style_name && isset($used[$style_name]) && ! empty($variation['inline_style'])) {
			$filtered_styles[] = $variation['inline_style'];
		}
	}

	wp_styles()->add_data($handle, 'after', $filtered_styles);
}
add_action('wp_enqueue_scripts', 'strap_limit_frontend_color_context_styles', 100);

/**
 * Registers filesystem color variations as Column color contexts.
 */
function strap_register_color_context_styles()
{
	if (! class_exists('Strap_ColorGenerator')) {
		return;
	}

	foreach (strap_get_color_context_variations() as $variation) {
		register_block_style('core/column', $variation);
	}
}
add_action('init', 'strap_register_color_context_styles');
