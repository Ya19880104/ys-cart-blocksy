<?php
/**
 * 1.2.8 契約：頁首購物車的件數看得清楚、不蓋到文字標籤，前台與自訂工具的文字是中文。
 *
 * 實際顏色由 tests/e2e/cart-badge-contrast-smoke.html 在真瀏覽器裡量；本檔管瀏覽器量不到的部分：
 *   (a) 樣式：白字；瀏覽器不支援相對色彩語法時的固定底色，對白字也要 4.5:1 以上；
 *       滑過時的半透明不能落在件數上（半透明會讓字和底一起變淡）。
 *   (b) 實際渲染 view.php：報讀名稱與預設文字標籤都走翻譯、原文是「購物車」；店家自訂的標籤不動；
 *       有顯示件數才加上拉開間距用的 class（間距由 tests/e2e/cart-label-spacing-smoke.html 在真瀏覽器裡量）。
 *   (c) 實際載入 config.php／options.php：自訂工具看得到的文字都是中文；設定的鍵、型態、預設值與選項值都不變，
 *       店家存好的設定照舊有效。
 */

declare(strict_types=1);

namespace YangSheep\Ecommerce\Handlers {
	final class YSCartHandler {
		public static function get_instance(): self { return new self(); }
		public function get_cart_count(): int { return 3; }
	}
}

namespace YangSheep\Ecommerce\Services\Setup {
	final class YSPageResolver {
		public static function url( string $page, string $fallback ): string { return '#' . $page; }
	}
}

namespace {
	$root = dirname( __DIR__, 2 );
	define( 'ABSPATH', $root . '/' );
	define( 'YS_CART_BLOCKSY_DRAWER_MIN_CORE', '2.58.2' );

	/** 譯文表：空＝沒有語言包，原文照出。 */
	$GLOBALS['ys_v128_translations'] = [];
	function __( string $text, string $domain ): string { return $GLOBALS['ys_v128_translations'][ $domain ][ $text ] ?? $text; }
	function esc_attr( string $text ): string { return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' ); }
	function esc_attr__( string $text, string $domain ): string { return esc_attr( __( $text, $domain ) ); }
	function esc_html( string $text ): string { return esc_attr( $text ); }
	function esc_url( string $text ): string { return esc_attr( $text ); }
	function get_template(): string { return 'blocksy'; }
	function blocksy_akg( string $key, array $atts, mixed $default ): mixed { return $atts[ $key ] ?? $default; }
	function blocksy_attr_to_html( array $attr ): string { return ''; }
	function blocksy_rand_md5(): string { return md5( (string) random_int( 0, PHP_INT_MAX ) ); }
	function blocksy_spacing_value(): string { return 'BLOCKSY_SPACING_DEFAULT'; }
	final class Blocksy_Css_Injector {
		public static function get_skip_rule_keyword( string $suffix = '' ): string { return 'CT_CSS_SKIP_RULE' . $suffix; }
	}
	require $root . '/src/YSBlocksyDetector.php';
	require $root . '/src/YSCartBlocksyPlugin.php';

	$pass = 0; $fail = 0;
	$check = static function ( string $name, bool $ok, string $detail = '' ) use ( &$pass, &$fail ): void {
		$ok ? ++$pass : ++$fail;
		echo ( $ok ? 'PASS ' : 'FAIL ' ) . $name . ( $ok || '' === $detail ? '' : " [{$detail}]" ) . "\n";
	};

	// ---- (a) 樣式 ----
	$css  = (string) preg_replace( '#/\*.*?\*/#s', '', str_replace( "\r\n", "\n", (string) file_get_contents( $root . '/assets/css/ys-cart-blocksy.css' ) ) );
	$rule = static function ( string $selector ) use ( $css ): string {
		return 1 === preg_match( '/(?:^|[}\n])' . preg_quote( $selector, '/' ) . '\s*\{([^}]*)\}/', $css, $m ) ? $m[1] : '';
	};
	$luminance = static function ( string $hex ): float {
		$hex    = ltrim( $hex, '#' );
		$hex    = 3 === strlen( $hex ) ? $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2] : $hex;
		$linear = array_map( static function ( string $pair ): float {
			$c = hexdec( $pair ) / 255;
			return $c <= 0.04045 ? $c / 12.92 : ( ( $c + 0.055 ) / 1.055 ) ** 2.4;
		}, str_split( $hex, 2 ) );
		return 0.2126 * $linear[0] + 0.7152 * $linear[1] + 0.0722 * $linear[2];
	};
	$badge = $rule( '.ys-cart-blocksy-cart-badge' );
	$check( 'a1：件數是白字', 1 === preg_match( '/(?<![-\w])color:\s*#fff(?:fff)?;/i', $badge ) );
	$fixed = 1 === preg_match( '/background:\s*(#[0-9a-f]{3}|#[0-9a-f]{6});/i', $badge, $m ) ? $m[1] : '';
	$ratio = '' === $fixed ? 0.0 : 1.05 / ( $luminance( $fixed ) + 0.05 );
	$check( 'a2：不支援相對色彩語法的瀏覽器用固定底色，白字對比 4.5:1 以上', $ratio >= 4.5, $fixed . ' ' . round( $ratio, 2 ) );
	$check( 'a3：支援的瀏覽器跟著店家在 Blocksy 設定的主色', 1 === preg_match( '/@supports \(color: color\(from [^{]*\{\s*\.ys-cart-blocksy-cart-badge \{\s*background: color\(\s*from var\(--theme-palette-color-1/', $css ) );
	$check( 'a4：滑過時半透明不落在件數上',
		'' !== $rule( 'a.ys-cart-blocksy-cart:hover' ) && ! str_contains( $rule( 'a.ys-cart-blocksy-cart:hover' ), 'opacity' )
			&& 1 === preg_match( '/a\.ys-cart-blocksy-cart:hover \.ys-cart-blocksy-icon,\s*a\.ys-cart-blocksy-cart:hover \.ys-cart-blocksy-label \{[^}]*opacity: 0\.85;/', $css ) );

	// ---- (b) 報讀名稱與預設標籤 ----
	$render = static function ( array $atts = [] ) use ( $root ): string {
		$attr = [];
		ob_start();
		include $root . '/header-items/ys-cart-cart/view.php';
		return (string) ob_get_clean();
	};
	$name = static fn ( string $html ): string => 1 === preg_match( '/<a\b[^>]*\saria-label="([^"]*)"/s', $html, $m ) ? $m[1] : '';
	$text = static fn ( string $html ): string => 1 === preg_match( '/<span class="ys-cart-blocksy-label">([^<]*)<\/span>/', $html, $m ) ? $m[1] : '';

	$check( 'b1：報讀名稱是「購物車」', '購物車' === $name( $render() ), $name( $render() ) );
	$check( 'b2：預設不顯示文字標籤', '' === $text( $render() ) );
	$shown = $render( [ 'ys_cart_show_label' => 'yes' ] );
	$check( 'b3：打開文字標籤而沒有自訂時，畫面上的字和報讀名稱相同', '購物車' === $text( $shown ) && $name( $shown ) === $text( $shown ), $text( $shown ) );
	$check( 'b4：店家自訂的標籤照店家寫的', '購物袋' === $text( $render( [ 'ys_cart_show_label' => 'yes', 'ys_cart_label' => '購物袋' ] ) ) );
	$GLOBALS['ys_v128_translations'] = [ 'ys-cart-blocksy' => [ '購物車' => 'Shopping cart' ] ];
	$check( 'b5：有譯文時報讀名稱用譯文', 'Shopping cart' === $name( $render() ), $name( $render() ) );
	$GLOBALS['ys_v128_translations'] = [];
	$spaced = static fn ( string $html ): bool => 1 === preg_match( '/<a\b[^>]*\sclass="[^"]*\bys-cart-blocksy-cart--with-badge\b[^"]*"/s', $html );
	$check( 'b6：有顯示件數時加上拉開間距的 class', $spaced( $render() ) && $spaced( $shown ) );
	$check( 'b7：店家關掉件數時不加，間距照舊', ! $spaced( $render( [ 'ys_cart_show_badge' => 'no', 'ys_cart_show_label' => 'yes' ] ) ) );

	// ---- (c) 自訂工具的文字與設定鍵 ----
	$load = static function ( string $file, string $variable ) use ( $root ): array {
		include $root . '/header-items/ys-cart-cart/' . $file;
		return $$variable;
	};
	$config  = $load( 'config.php', 'config' );
	$texts   = [ $config['name'], $config['description'] ];
	$labels  = [];
	$saved   = [];
	$collect = static function ( array $entries ) use ( &$collect, &$texts, &$labels, &$saved ): void {
		foreach ( $entries as $key => $entry ) {
			foreach ( [ 'label', 'title', 'desc' ] as $field ) {
				if ( isset( $entry[ $field ] ) ) { $texts[] = $entry[ $field ]; }
			}
			foreach ( $entry['choices'] ?? [] as $choice ) { $texts[] = $choice; }
			foreach ( $entry['pickers'] ?? [] as $picker ) { $texts[] = $picker['title']; }
			if ( str_starts_with( (string) $key, 'ys' ) ) {
				$labels[ $key ] = $entry['label'];
				$saved[ $key ]  = [
					$entry['type'],
					is_array( $entry['value'] ) ? array_keys( $entry['value'] ) : $entry['value'],
					array_keys( $entry['choices'] ?? [] ),
					array_column( $entry['pickers'] ?? [], 'id' ),
				];
			}
			$collect( $entry['options'] ?? [] );
		}
	};
	$collect( $load( 'options.php', 'options' ) );
	// 「外距（Margin）」是六個頁首元件共用的寫法，與 Blocksy 的 Margin 對照用；YS CART 是產品名。
	$latin = array_values( array_filter( $texts, static fn ( string $t ): bool => 1 === preg_match( '/[A-Za-z]/', str_replace( [ 'YS CART', 'YS ', '（Margin）' ], '', $t ) ) ) );
	$check( 'c1：自訂工具裡這個元件看得到的文字都是中文', count( $texts ) >= 15 && [] === $latin, implode( '、', $latin ) );
	$check( 'c2：元件名稱是「YS 購物車」', 'YS 購物車' === $config['name'], $config['name'] );
	$check( 'c3：選項名稱', [
		'ysIconSize'           => '圖示大小',
		'ys_cart_click_action' => '點擊動作',
		'ys_cart_show_badge'   => '顯示件數',
		'ys_cart_show_label'   => '顯示文字標籤',
		'ys_cart_label'        => '標籤文字',
		'ysIconColor'          => '圖示顏色',
		'ysItemMargin'         => '外距（Margin）',
	] === $labels, json_encode( $labels, JSON_UNESCAPED_UNICODE ) );
	$check( 'c4：設定的鍵、型態、預設值與選項值不變', [
		'ysIconSize'           => [ 'ct-slider', 18, [], [] ],
		'ys_cart_click_action' => [ 'ct-radio', 'drawer', [ 'drawer', 'link' ], [] ],
		'ys_cart_show_badge'   => [ 'ct-switch', 'yes', [], [] ],
		'ys_cart_show_label'   => [ 'ct-switch', 'no', [], [] ],
		'ys_cart_label'        => [ 'text', '購物車', [], [] ],
		'ysIconColor'          => [ 'ct-color-picker', [ 'default', 'hover' ], [], [ 'default', 'hover' ] ],
		'ysItemMargin'         => [ 'ct-spacing', 'BLOCKSY_SPACING_DEFAULT', [], [] ],
	] === $saved, json_encode( $saved, JSON_UNESCAPED_UNICODE ) );
	$check( 'c5：改了會重繪元件的設定清單不變', [ 'ys_cart_click_action', 'ys_cart_show_badge', 'ys_cart_show_label', 'ys_cart_label' ] === $config['selective_refresh'] );

	echo "v128 cart badge and label: {$pass} PASS / {$fail} FAIL\n";
	exit( $fail > 0 ? 1 : 0 );
}
