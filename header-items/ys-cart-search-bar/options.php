<?php
/**
 * YS 搜尋框 — Customizer 選項（General／Design 雙 tab）。
 *
 * @package YangSheep\CartBlocksy
 */

defined( 'ABSPATH' ) || exit;

$options = [
	blocksy_rand_md5() => [
		'title'   => __( 'General', 'ys-cart-blocksy' ),
		'type'    => 'tab',
		'options' => [

			'ys_search_bar_placeholder' => [
				'label'  => __( '提示文字（placeholder）', 'ys-cart-blocksy' ),
				'type'   => 'text',
				'value'  => '',
				'design' => 'block',
				'desc'   => __( '留空使用 YS CART 商店設定中的預設提示文字。', 'ys-cart-blocksy' ),
			],

			'ys_search_bar_width' => [
				'label'   => __( '寬度', 'ys-cart-blocksy' ),
				'type'    => 'ct-select',
				'value'   => 'md',
				'design'  => 'block',
				'choices' => blocksy_ordered_keys( [
					'sm'   => __( '窄（200px）', 'ys-cart-blocksy' ),
					'md'   => __( '中（280px）', 'ys-cart-blocksy' ),
					'lg'   => __( '寬（360px）', 'ys-cart-blocksy' ),
					'full' => __( '填滿可用空間', 'ys-cart-blocksy' ),
				] ),
			],

			'ysBarHeight' => [
				'label'      => __( '輸入框高度', 'ys-cart-blocksy' ),
				'type'       => 'ct-slider',
				'min'        => 32,
				'max'        => 64,
				'value'      => 40,
				'responsive' => true,
			],
		],
	],

	blocksy_rand_md5() => [
		'title'   => __( 'Design', 'ys-cart-blocksy' ),
		'type'    => 'tab',
		'options' => [

			'ysBarColor' => [
				'label'      => __( '搜尋框顏色', 'ys-cart-blocksy' ),
				'type'       => 'ct-color-picker',
				'design'     => 'block:right',
				'responsive' => true,

				'value'      => [
					'text'       => [ 'color' => Blocksy_Css_Injector::get_skip_rule_keyword( 'DEFAULT' ) ],
					'background' => [ 'color' => Blocksy_Css_Injector::get_skip_rule_keyword( 'DEFAULT' ) ],
					'border'     => [ 'color' => Blocksy_Css_Injector::get_skip_rule_keyword( 'DEFAULT' ) ],
				],

				'pickers'    => [
					[
						'title'   => __( '文字', 'ys-cart-blocksy' ),
						'id'      => 'text',
						'inherit' => 'var(--theme-text-color)',
					],
					[
						'title'   => __( '背景', 'ys-cart-blocksy' ),
						'id'      => 'background',
						'inherit' => '#ffffff',
					],
					[
						'title'   => __( '邊框', 'ys-cart-blocksy' ),
						'id'      => 'border',
						'inherit' => 'rgba(0,0,0,0.12)',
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
