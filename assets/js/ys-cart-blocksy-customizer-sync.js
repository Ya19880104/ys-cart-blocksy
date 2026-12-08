/**
 * YS CART Blocksy 整合 — 自訂工具預覽：頁首元件「外距」即時預覽。
 *
 * 只在自訂工具的預覽框載入（customize_preview_init），前台不載入；發布後的 CSS 由各元件
 * dynamic-styles.php 在伺服器端輸出。
 *
 * 做法與 Blocksy 原生頁首元件、Blocksy Companion 的 account 元件相同：在
 * ct:header:sync:collect-variable-descriptors 註冊變數描述。之後在頁首建構器調整元件選項時，Blocksy 會把
 * 新值送進預覽框（ct:header:receive-value-update），依描述直接改預覽框裡的 CSS，不重新整理頁面。
 * 描述內容對齊原生 headerSearchMargin／headerCartMargin：元件根 selector、type spacing、variable margin、
 * responsive、important。variable margin 即 CSS 變數 --margin，與伺服器端 blocksy_output_spacing 的輸出相同，
 * 由主題 CSS `#header [data-items] > * { margin: var(--margin, 0 10px); }` 套到元件根元素。
 */
(function () {
	'use strict';

	var events = window.ctEvents;
	var sync = window.blocksyCustomizerSync;

	if (!events || typeof events.on !== 'function' || !sync
		|| typeof sync.assembleSelector !== 'function'
		|| typeof sync.getRootSelectorFor !== 'function') {
		return;
	}

	// 與 header-items／header-items-smart 的目錄名（Blocksy 元件 id）一致。
	var ITEM_IDS = [
		'ys-cart-account',
		'ys-cart-cart',
		'ys-cart-search',
		'ys-cart-search-bar',
		'ys-smart-search',
		'ys-smart-search-bar'
	];

	function itemDescriptors(args) {
		return {
			ysItemMargin: {
				selector: sync.assembleSelector(sync.getRootSelectorFor({ itemId: args.itemId })),
				type: 'spacing',
				variable: 'margin',
				responsive: true,
				important: true
			}
		};
	}

	events.on('ct:header:sync:collect-variable-descriptors', function (variableDescriptors) {
		ITEM_IDS.forEach(function (id) {
			variableDescriptors[id] = itemDescriptors;
		});
	});
})();
