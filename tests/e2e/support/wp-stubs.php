<?php
/**
 * e2e runner 渲染核心 `templates/cart/mini-cart.php` 所需的最小 WP 函式／核心類 stub。
 * 只給 tests/run-e2e.php 用；不進發布套件。
 */

declare(strict_types=1);

namespace {
	if ( ! defined( 'ABSPATH' ) ) {
		define( 'ABSPATH', __DIR__ . '/' );
	}
	if ( ! function_exists( 'esc_attr' ) ) {
		function esc_attr( $text ): string { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
	}
	if ( ! function_exists( 'esc_html' ) ) {
		function esc_html( $text ): string { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
	}
	if ( ! function_exists( 'esc_url' ) ) {
		function esc_url( $url ): string { return htmlspecialchars( (string) $url, ENT_QUOTES, 'UTF-8' ); }
	}
	if ( ! function_exists( '__' ) ) {
		function __( $text, $domain = 'default' ): string { return (string) $text; }
	}
	if ( ! function_exists( 'esc_attr__' ) ) {
		function esc_attr__( $text, $domain = 'default' ): string { return esc_attr( $text ); }
	}
	if ( ! function_exists( 'esc_html__' ) ) {
		function esc_html__( $text, $domain = 'default' ): string { return esc_html( $text ); }
	}
	if ( ! function_exists( 'wp_create_nonce' ) ) {
		function wp_create_nonce( $action = -1 ): string { return 'e2e-nonce'; }
	}
	if ( ! function_exists( 'remove_query_arg' ) ) {
		function remove_query_arg( $key, $url = '' ): string {
			unset( $key );
			return is_string( $url ) ? $url : '';
		}
	}
	if ( ! function_exists( 'wp_json_encode' ) ) {
		function wp_json_encode( $value, int $flags = 0 ): string|false { return json_encode( $value, $flags ); }
	}
}

namespace YangSheep\Ecommerce\Services\Subscription {
	/** 一般實體商品快照沒有試用資料；3.0.2 樣板仍需此顯示介面。 */
	if ( ! class_exists( YSSubscriptionTrialTerms::class, false ) ) {
		final class YSSubscriptionTrialTerms {
			public static function cart_line_sentence( array $item ): string { return ''; }
		}
	}
}

namespace YangSheep\Ecommerce\Services\ProductContent {
	/** 快照的商品圖都是空字串；3.0.5 起樣板用它濾掉影片網址。 */
	if ( ! class_exists( YSProductGalleryMedia::class, false ) ) {
		final class YSProductGalleryMedia {
			public static function image_or_empty( string $url ): string { return $url; }
		}
	}
}

namespace YangSheep\Ecommerce\Services\Order {
	/** 新版樣板的金額格式；快照只有整數元。 */
	if ( ! class_exists( YSOrderAmountDisplay::class, false ) ) {
		final class YSOrderAmountDisplay {
			public static function format_amount( mixed $amount ): string { return number_format( (float) $amount ); }
		}
	}
}

namespace YangSheep\Ecommerce\Services\Gift {
	/** 無贈品的受控快照，僅供本地抽屜互動驗證。 */
	if ( ! class_exists( YSGiftSelectionService::class, false ) ) {
		final class YSGiftSelectionService {
			public static function get_instance(): self { return new self(); }
			public function offers( array $params ): array { return [ 'generation' => null, 'gift_offers' => [] ]; }
		}
	}
}

namespace YangSheep\Ecommerce\Services\Storefront {
	if ( ! class_exists( YSCartService::class, false ) ) {
		/** 分區導覽：e2e 快照沒有分區政策，回空字串，不載入核心類別。 */
		final class YSCartService {
			public static function render_partition_navigation( array $cart, string $surface, string $base_url, string $scope = 'default' ): string {
				unset( $cart, $surface, $base_url, $scope );
				return '';
			}
		}
	}
}

namespace YangSheep\Ecommerce\Handlers {
	if ( ! class_exists( YSDiscountEngine::class ) ) {
		/** 促銷提示：回一筆未達標提示，讓樣板的提示區塊（含 inline style 進度條）也渲染出來。 */
		final class YSDiscountEngine {
			public static function get_best_promotion_hint( float $subtotal, int $qty, string $surface = '' ): ?array {
				return [ 'message' => '再買 $220 即享免運', 'percent' => 85, 'met' => false ];
			}
		}
	}
}
