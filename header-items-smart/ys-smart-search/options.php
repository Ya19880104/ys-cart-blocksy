<?php
/**
 * YS 進階搜尋 Icon — Customizer 選項。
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
				'label'      => __( 'Icon 尺寸', 'ys-cart-blocksy' ),
				'type'       => 'ct-slider',
				'min'        => 10,
				'max'        => 50,
				'value'      => 20,
				'responsive' => true,
			],

			blocksy_rand_md5() => [
				'type'  => 'ct-title',
				'label' => __( '提示', 'ys-cart-blocksy' ),
				'desc'  => __( '彈窗內容（熱門關鍵字數量、搜尋內容與呈現）請至「YS CART → 進階搜尋」設定。', 'ys-cart-blocksy' ),
			],
		],
	],

	blocksy_rand_md5() => [
		'title'   => __( 'Design', 'ys-cart-blocksy' ),
		'type'    => 'tab',
		'options' => [

			'ysIconColor' => [
				'label'      => __( 'Icon 顏色', 'ys-cart-blocksy' ),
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
