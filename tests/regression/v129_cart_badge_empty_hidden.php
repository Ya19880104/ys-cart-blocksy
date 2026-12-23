<?php
/**
 * 1.2.9 契約：購物車是空的時候，頁首購物車圖示不顯示「0」。
 *
 * view.php 在件數是 0 時給件數標籤加 `hidden`，但件數的樣式寫了 `display: inline-flex`，
 * 會蓋掉瀏覽器內建的 `[hidden] { display: none }`，所以樣式檔要自己把它寫回來。
 */

declare(strict_types=1);

$root = dirname( __DIR__, 2 );
$pass = 0; $fail = 0;
$check = static function ( string $name, bool $ok, string $detail = '' ) use ( &$pass, &$fail ): void {
	$ok ? ++$pass : ++$fail;
	echo ( $ok ? 'PASS ' : 'FAIL ' ) . $name . ( $ok || '' === $detail ? '' : " [{$detail}]" ) . "\n";
};

$css = (string) preg_replace( '#/\*.*?\*/#s', '', str_replace( "\r\n", "\n", (string) file_get_contents( $root . '/assets/css/ys-cart-blocksy.css' ) ) );

// 最內層的每一條規則（@media、@supports 裡面的也算），依出現順序。
preg_match_all( '/([^{}]+)\{([^{}]*)\}/', $css, $matches, PREG_SET_ORDER );
$base = null; $hidden = null; $others = [];
foreach ( $matches as $index => $match ) {
	$selector = trim( $match[1] );
	if ( ! str_contains( $selector, '.ys-cart-blocksy-cart-badge' ) ) {
		continue;
	}
	$display = 1 === preg_match( '/(?<![-\w])display:\s*([^;}]+)/', $match[2], $m ) ? trim( $m[1] ) : '';
	if ( '.ys-cart-blocksy-cart-badge[hidden]' === $selector && 'none' === $display ) {
		$hidden = $index;
	} elseif ( '.ys-cart-blocksy-cart-badge' === $selector && null === $base && '' !== $display ) {
		$base = $index;
	} elseif ( '' !== $display ) {
		$others[] = "{$selector} display: {$display}";
	}
}

$check( 'a1：件數標籤帶 hidden 時不顯示', null !== $hidden );
$check( 'a2：這條規則排在件數的原規則之後', null !== $base && null !== $hidden && $hidden > $base );
$check( 'a3：@media、@supports 與其他規則沒有把件數的 display 蓋回來', null !== $base && [] === $others, implode( '、', $others ) );

echo "v129 cart badge empty hidden: {$pass} PASS / {$fail} FAIL\n";
exit( $fail > 0 ? 1 : 0 );
