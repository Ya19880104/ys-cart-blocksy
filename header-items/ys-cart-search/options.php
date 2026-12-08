<?php
/**
 * YS 搜尋 Icon — Customizer 選項（General／Design 雙 tab，對齊 Blocksy 慣例）。
 *
 * 尺寸/顏色選項刻意「不設 transport」（= refresh 模式）：免 sync.js，
 * Customizer 重載預覽時 dynamic-styles.php 於 server 端重跑即生效。
 * 外距（ysItemMargin）比照 Blocksy 原生，由 assets/js/ys-cart-blocksy-customizer-sync.js 註冊 sync 描述即時預覽。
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
				'value'      => 18,
				'responsive' => true,
			],

			'ys_search_show_label' => [
				'label' => __( '顯示文字標籤', 'ys-cart-blocksy' ),
				'type'  => 'ct-switch',
				'value' => 'no',
			],

			blocksy_rand_md5() => [
				'type'      => 'ct-condition',
				'condition' => [ 'ys_search_show_label' => 'yes' ],
				'options'   => [
					'ys_search_label' => [
						'label'  => __( '標籤文字', 'ys-cart-blocksy' ),
						'type'   => 'text',
						'value'  => __( '搜尋', 'ys-cart-blocksy' ),
						'design' => 'block',
					],
				],
			],

			blocksy_rand_md5() => [
				'type'  => 'ct-title',
				'label' => __( '提示', 'ys-cart-blocksy' ),
				'desc'  => __( '本元件使用 YS CART「商品即時搜尋」功能（商店設定 → 功能模組）。功能關閉時前台不會輸出。', 'ys-cart-blocksy' ),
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
