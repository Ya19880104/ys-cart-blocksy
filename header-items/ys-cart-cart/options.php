<?php
/**
 * YS cart icon options.
 *
 * @package YangSheep\CartBlocksy
 */

defined( 'ABSPATH' ) || exit;

$options = [
	blocksy_rand_md5() => [
		'title'   => __( 'General', 'ys-cart-blocksy' ),
		'type'    => 'tab',
		'options' => [
			'ysIconSize' => [
				'label'      => __( 'Icon size', 'ys-cart-blocksy' ),
				'type'       => 'ct-slider',
				'min'        => 10,
				'max'        => 50,
				'value'      => 18,
				'responsive' => true,
			],

			// v1.2.0：點擊行為。drawer＝在頁首直接開啟核心的迷你購物車（與核心右下角浮動購物車
			// 功能相同：品項／數量／移除／小計／促銷提示／前往結帳），可搭配核心「右下角浮動購物車」
			// 關閉使用；link＝前往購物車頁（v1.1.x 的行為）。
			'ys_cart_click_action' => [
				'label'   => __( 'Click action', 'ys-cart-blocksy' ),
				'type'    => 'ct-radio',
				'value'   => 'drawer',
				'view'    => 'text',
				'design'  => 'block',
				'choices' => [
					'drawer' => __( 'Open mini cart drawer', 'ys-cart-blocksy' ),
					'link'   => __( 'Go to cart page', 'ys-cart-blocksy' ),
				],
			],

			'ys_cart_show_badge' => [
				'label' => __( 'Show count badge', 'ys-cart-blocksy' ),
				'type'  => 'ct-switch',
				'value' => 'yes',
			],

			'ys_cart_show_label' => [
				'label' => __( 'Show label', 'ys-cart-blocksy' ),
				'type'  => 'ct-switch',
				'value' => 'no',
			],

			blocksy_rand_md5() => [
				'type'      => 'ct-condition',
				'condition' => [ 'ys_cart_show_label' => 'yes' ],
				'options'   => [
					'ys_cart_label' => [
						'label'  => __( 'Label', 'ys-cart-blocksy' ),
						'type'   => 'text',
						'value'  => __( 'Cart', 'ys-cart-blocksy' ),
						'design' => 'block',
					],
				],
			],
		],
	],

	blocksy_rand_md5() => [
		'title'   => __( 'Design', 'ys-cart-blocksy' ),
		'type'    => 'tab',
		'options' => [
			'ysIconColor' => [
				'label'      => __( 'Icon color', 'ys-cart-blocksy' ),
				'type'       => 'ct-color-picker',
				'design'     => 'block:right',
				'responsive' => true,

				'value'      => [
					'default' => [ 'color' => Blocksy_Css_Injector::get_skip_rule_keyword( 'DEFAULT' ) ],
					'hover'   => [ 'color' => Blocksy_Css_Injector::get_skip_rule_keyword( 'DEFAULT' ) ],
				],

				'pickers'    => [
					[
						'title'   => __( 'Initial', 'ys-cart-blocksy' ),
						'id'      => 'default',
						'inherit' => 'var(--theme-text-color)',
					],
					[
						'title'   => __( 'Hover', 'ys-cart-blocksy' ),
						'id'      => 'hover',
						'inherit' => 'var(--theme-palette-color-2)',
					],
				],
			],

			// 外距：與 Blocksy 原生頁首元件同型（search headerSearchMargin／cart headerCartMargin：ct-spacing、
			// 預設 blocksy_spacing_value() 四邊全空、響應式、Design 分頁最後一項）。未設定時 dynamic-styles.php
			// 不輸出任何 CSS；自訂工具即時預覽由 assets/js/ys-cart-blocksy-customizer-sync.js 註冊 sync 描述。
			'ysItemMargin' => [
				'label'      => __( '外距（Margin）', 'ys-cart-blocksy' ),
				'type'       => 'ct-spacing',
				'divider'    => 'top',
				'setting'    => [ 'transport' => 'postMessage' ],
				'value'      => blocksy_spacing_value(),
				'responsive' => true,
			],
		],
	],
];
