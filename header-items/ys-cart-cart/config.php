<?php
/**
 * YS cart icon header item.
 *
 * @package YangSheep\CartBlocksy
 */

defined( 'ABSPATH' ) || exit;

$config = [
	'name'              => __( 'YS 購物車', 'ys-cart-blocksy' ),
	'description'       => __( 'YS CART 購物車圖示，可顯示件數與文字標籤。', 'ys-cart-blocksy' ),
	'selective_refresh' => [
		'ys_cart_click_action',
		'ys_cart_show_badge',
		'ys_cart_show_label',
		'ys_cart_label',
	],
	'translation_keys'  => [
		[ 'key' => 'ys_cart_label' ],
	],
];
