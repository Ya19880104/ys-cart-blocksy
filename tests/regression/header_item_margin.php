<?php
/**
 * Regression: 頁首元件外距（Margin）— 用真實 Blocksy CSS 函式跑六個元件的 options.php／dynamic-styles.php。
 *
 * 相依：Blocksy 主題原始碼。env `YS_BLOCKSY_THEME_PATH`；未設時用外掛裝在 wp-content/plugins 時的
 * `../../themes/blocksy`。缺 → exit 2（MISSING PREREQUISITE，不是綠）。
 * 只載入 Blocksy 的 CSS 輸出函式與 Css_Injector，不載入 WordPress；WP 函式只 stub 這幾支用到的
 * （wp_parse_args／__／wp_rand），blocksy_ordered_keys 只影響選單選項內容，stub 成原樣回傳。
 *
 *   (m1) options.php：ysItemMargin 是 Design 分頁最後一項，全檔只出現一次；ct-spacing、預設 blocksy_spacing_value()、
 *        響應式、divider top、transport postMessage（與原生 headerSearchMargin／headerCartMargin 相同）
 *   (m2) 未設定外距：桌機／平板／手機 CSS 都沒有 margin 宣告
 *   (m3) 未設定 ≡ 明確存成預設值（單值、desktop/tablet/mobile 三份）：三個裝置的輸出逐位元組相同
 *   (m4) 設定左右 12px：桌機 CSS 在元件根 selector 輸出 --margin:0px 12px !important；
 *        拿掉這條宣告後與未設定時逐位元組相同（其他宣告不受影響）
 *   (m5) 響應式：桌機／平板／手機各自輸出；三個裝置同值時平板、手機不重複輸出
 *
 * 注意輸出的是 --margin 變數，不是 margin 屬性：blocksy_output_spacing 走 blocksy_output_css_vars
 * （預設 custom-property），與原生 headerSearchMargin／headerCartMargin 相同；主題 CSS
 * `#header [data-items] > * { margin: var(--margin, 0 10px); }` 把它套到頁首每個元件的根元素。
 */

declare(strict_types=1);

$root = dirname( __DIR__, 2 );

$theme = (string) ( getenv( 'YS_BLOCKSY_THEME_PATH' ) ?: dirname( $root, 2 ) . DIRECTORY_SEPARATOR . 'themes' . DIRECTORY_SEPARATOR . 'blocksy' );
$theme = rtrim( str_replace( '\\', '/', $theme ), '/' );
$blocksy_files = [
	'inc/classes/class-ct-css-injector.php',
	'inc/helpers.php',
	'inc/helpers/options.php',
	'inc/css/fundamentals.php',
	'inc/css/selectors.php',
	'inc/css/helpers.php',
	'inc/css/colors.php',
	'inc/css/spacing.php',
];
foreach ( $blocksy_files as $rel ) {
	if ( ! is_file( $theme . '/' . $rel ) ) {
		fwrite( STDERR, "header_item_margin: Blocksy 原始碼缺 {$rel}（YS_BLOCKSY_THEME_PATH={$theme}）\n" );
		exit( 2 );
	}
}

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', $root . '/' );
}
if ( ! function_exists( 'wp_parse_args' ) ) {
	function wp_parse_args( $args, $defaults = [] ) {
		if ( is_object( $args ) ) {
			$args = get_object_vars( $args );
		} elseif ( ! is_array( $args ) ) {
			parse_str( (string) $args, $args );
		}
		return array_merge( (array) $defaults, $args );
	}
}
if ( ! function_exists( '__' ) ) {
	function __( $text, $domain = 'default' ) { return $text; }
}
if ( ! function_exists( 'wp_rand' ) ) {
	function wp_rand( $min = 0, $max = 0 ) { return random_int( 0, 2147483647 ); }
}
foreach ( $blocksy_files as $rel ) {
	require_once $theme . '/' . $rel;
}
if ( ! function_exists( 'blocksy_ordered_keys' ) ) {
	function blocksy_ordered_keys( $choices, $args = [] ) { return $choices; }
}

$blocksy_version = '?';
if ( is_file( $theme . '/style.css' ) && 1 === preg_match( '/^\s*Version:\s*(\S+)/mi', (string) file_get_contents( $theme . '/style.css' ), $vm ) ) {
	$blocksy_version = $vm[1];
}

$pass = 0; $fail = 0;
$check = static function ( string $name, bool $ok, string $detail = '' ) use ( &$pass, &$fail ): void {
	if ( $ok ) { $pass++; echo "  PASS  {$name}\n"; return; }
	$fail++; echo "  FAIL  {$name}" . ( '' !== $detail ? " [{$detail}]" : '' ) . "\n";
};

/** 在獨立 scope 跑一個元件的 dynamic-styles.php（與 Blocksy builder extract 進來的變數同名）。 */
$render = static function ( string $item_dir, array $atts ): array {
	$css        = new Blocksy_Css_Injector();
	$tablet_css = new Blocksy_Css_Injector();
	$mobile_css = new Blocksy_Css_Injector();
	$root_selector = [ '[data-header*="type-1"]', '[data-id="' . basename( $item_dir ) . '"]' ];
	( static function () use ( $item_dir, $atts, $css, $tablet_css, $mobile_css, $root_selector ): void {
		include $item_dir . '/dynamic-styles.php';
	} )();
	return [
		'desktop' => $css->build_css_structure(),
		'tablet'  => $tablet_css->build_css_structure(),
		'mobile'  => $mobile_css->build_css_structure(),
	];
};

/** 讀 options.php 回傳 $options。 */
$load_options = static function ( string $item_dir ): array {
	return ( static function () use ( $item_dir ): array {
		include $item_dir . '/options.php';
		return isset( $options ) && is_array( $options ) ? $options : [];
	} )();
};

$spacing = static function ( $top, $right, $bottom, $left ): array {
	$side = static fn ( $v ): array => '' === $v ? [ 'value' => '', 'unit' => '' ] : [ 'value' => $v, 'unit' => 'px' ];
	return [
		'state'  => 2,
		'values' => [ $side( $top ), $side( $right ), $side( $bottom ), $side( $left ) ],
		'custom' => '',
	];
};

// 其他設計選項給非預設值，確認外距不會動到它們（各元件只會讀到自己有的鍵）。
$other_atts = [
	'ysIconSize'  => 24,
	'ysIconColor' => [ 'default' => [ 'color' => '#111111' ], 'hover' => [ 'color' => '#222222' ] ],
	'ysBarHeight' => 48,
	'ysBarColor'  => [ 'text' => [ 'color' => '#333333' ], 'background' => [ 'color' => '#f5f5f5' ], 'border' => [ 'color' => '#cccccc' ] ],
];

$items = [];
foreach ( [ 'header-items', 'header-items-smart' ] as $dir ) {
	foreach ( glob( $root . '/' . $dir . '/*', GLOB_ONLYDIR ) ?: [] as $item_dir ) {
		$items[ basename( $item_dir ) ] = $item_dir;
	}
}
ksort( $items );

echo "-- header item margin (real Blocksy {$blocksy_version} CSS functions) --\n";
$check( 'm0：六個元件目錄（' . implode( ',', array_keys( $items ) ) . '）', 6 === count( $items ) );

foreach ( $items as $id => $item_dir ) {
	// (m1)
	$options = $load_options( $item_dir );
	$design  = null;
	foreach ( $options as $entry ) {
		if ( is_array( $entry ) && 'tab' === ( $entry['type'] ?? '' ) && in_array( $entry['title'] ?? '', [ 'Design', '設計' ], true ) ) {
			$design = $entry['options'] ?? null;
		}
	}
	$def = is_array( $design ) ? ( $design['ysItemMargin'] ?? null ) : null;
	$check(
		"m1 {$id}：ysItemMargin 是 Design 分頁最後一項，與原生同型",
		is_array( $design ) && 'ysItemMargin' === array_key_last( $design ) && is_array( $def )
			&& 1 === substr_count( (string) file_get_contents( $item_dir . '/options.php' ), "'ysItemMargin'" )
			&& 'ct-spacing' === ( $def['type'] ?? null )
			&& blocksy_spacing_value() === ( $def['value'] ?? null )
			&& true === ( $def['responsive'] ?? null )
			&& 'top' === ( $def['divider'] ?? null )
			&& [ 'transport' => 'postMessage' ] === ( $def['setting'] ?? null )
			&& '外距（Margin）' === ( $def['label'] ?? null )
	);

	// (m2)
	foreach ( [ 'default atts' => [], 'non-default atts' => $other_atts ] as $label => $atts ) {
		$out = $render( $item_dir, $atts );
		$check(
			"m2 {$id}（{$label}）：未設定外距 → 三個裝置都沒有 margin 宣告",
			! str_contains( $out['desktop'] . $out['tablet'] . $out['mobile'], 'margin' ),
			json_encode( $out, JSON_UNESCAPED_UNICODE ) ?: ''
		);
	}

	// (m3)
	$unset = $render( $item_dir, $other_atts );
	$default_single = $render( $item_dir, $other_atts + [ 'ysItemMargin' => blocksy_spacing_value() ] );
	$default_resp   = $render( $item_dir, $other_atts + [ 'ysItemMargin' => [
		'desktop' => blocksy_spacing_value(),
		'tablet'  => blocksy_spacing_value(),
		'mobile'  => blocksy_spacing_value(),
	] ] );
	$check(
		"m3 {$id}：未設定 ≡ 明確存成預設值（單值／三裝置）逐位元組相同",
		$unset === $default_single && $unset === $default_resp
	);

	// (m4)
	$root_selector = '[data-header*="type-1"] [data-id="' . $id . '"]';
	$with = $render( $item_dir, $other_atts + [ 'ysItemMargin' => $spacing( '', 12, '', 12 ) ] );
	$stripped = str_replace( '--margin:0px 12px !important;', '', $with['desktop'] );
	$check(
		"m4 {$id}：左右 12px → 桌機 {$root_selector} 輸出 --margin:0px 12px !important，其餘宣告不變",
		1 === preg_match( '/' . preg_quote( $root_selector, '/' ) . ' \{[^}]*--margin:0px 12px !important;[^}]*\}/', $with['desktop'] )
			&& 1 === substr_count( $with['desktop'], 'margin:' )
			&& $stripped === $unset['desktop']
			&& $with['tablet'] === $unset['tablet']
			&& $with['mobile'] === $unset['mobile'],
		$with['desktop']
	);

	// (m5)
	$resp = $render( $item_dir, [ 'ysItemMargin' => [
		'desktop' => $spacing( '', 12, '', 12 ),
		'tablet'  => $spacing( '', 8, '', 8 ),
		'mobile'  => $spacing( 4, 4, 4, 4 ),
	] ] );
	$same = $render( $item_dir, [ 'ysItemMargin' => [
		'desktop' => $spacing( '', 10, '', 10 ),
		'tablet'  => $spacing( '', 10, '', 10 ),
		'mobile'  => $spacing( '', 10, '', 10 ),
	] ] );
	$check(
		"m5 {$id}：響應式各裝置輸出（桌機 0 12／平板 0 8／手機 4）；三裝置同值只輸出桌機",
		str_contains( $resp['desktop'], '--margin:0px 12px !important' )
			&& str_contains( $resp['tablet'], '--margin:0px 8px !important' )
			&& str_contains( $resp['mobile'], '--margin:4px !important' )
			&& str_contains( $same['desktop'], '--margin:0px 10px !important' )
			&& ! str_contains( $same['tablet'] . $same['mobile'], 'margin' ),
		json_encode( [ $resp, $same ], JSON_UNESCAPED_UNICODE ) ?: ''
	);
}

echo "\nheader item margin: {$pass} PASS / {$fail} FAIL（blocksy={$theme}）\n";
exit( $fail > 0 || 0 === $pass ? 1 : 0 );
