<?php
/** 1.2.7：實際渲染頁首與頁尾；舊核心能力以各次 CLI 呼叫隔離，不派生 PHP。 */
declare(strict_types=1);

namespace YangSheep\Ecommerce {
    final class YSEcommerce {
        public static bool $floating = false;
        public static function get_instance(): self { return new self(); }
        public function is_feature_enabled(string $feature): bool { return self::$floating; }
    }
}
namespace YangSheep\Ecommerce\Handlers {
    final class YSCartHandler {
        public static int $reads = 0;
        public static function get_instance(): self { return new self(); }
        public function get_cart_count(): int { return 3; }
        public function get_cart(): array { ++self::$reads; return ['items' => [], 'totals' => []]; }
    }
}
namespace YangSheep\Ecommerce\Services\Setup {
    final class YSPageResolver {
        public static function url(string $page, string $fallback): string { return '#' . $page; }
    }
}
namespace {
    $root = dirname(__DIR__, 2);
    define('ABSPATH', $root . '/');
    define('YS_ECOMMERCE_VERSION', '3.0.2');
    define('YS_CART_BLOCKSY_DRAWER_MIN_CORE', '2.58.2');
    define('YS_ECOMMERCE_PATH', $root . '/tests/fixtures/v127-core/');
    $mode = $argv[1] ?? 'current';
    if ('current' === $mode) {
        eval('namespace YangSheep\\Ecommerce\\Services\\Storefront; final class YSCheckoutService { public static bool $rendered = false; public static function checkout_form_rendered(): bool { return self::$rendered; } }');
    } elseif ('legacy' === $mode) {
        eval('namespace YangSheep\\Ecommerce\\Services\\Storefront; final class YSCheckoutService {}');
    } elseif ('absent' !== $mode) {
        throw new \RuntimeException('模式只能是 current、legacy、absent');
    }
    function get_template(): string { return 'blocksy'; }
    function is_admin(): bool { return false; }
    function apply_filters(string $hook, mixed $value, mixed ...$args): mixed { return $GLOBALS['ys_v127_chrome'] ?? $value; }
    function blocksy_akg(string $key, array $atts, mixed $default): mixed { return $atts[$key] ?? $default; }
    function blocksy_attr_to_html(array $attr): string { return ''; }
    function __(string $text, string $domain): string { return $text; }
    function esc_attr(string $text): string { return htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); }
    function esc_attr__(string $text, string $domain): string { return esc_attr($text); }
    function esc_url(string $text): string { return esc_attr($text); }
    function esc_html(string $text): string { return esc_attr($text); }
    require $root . '/src/YSBlocksyDetector.php';
    require $root . '/src/YSCartBlocksyPlugin.php';
    $pass = 0; $fail = 0;
    $check = static function(string $name, bool $ok) use (&$pass, &$fail): void {
        $ok ? ++$pass : ++$fail;
        echo ($ok ? 'PASS ' : 'FAIL ') . $name . "\n";
    };
    $header = static function(string $action) use ($root): string {
        $atts = ['ys_cart_click_action' => $action]; $attr = [];
        ob_start(); include $root . '/header-items/ys-cart-cart/view.php'; return (string) ob_get_clean();
    };
    $drawer = static function(): array {
        \YangSheep\Ecommerce\Handlers\YSCartHandler::$reads = 0;
        ob_start(); \YangSheep\CartBlocksy\YSCartBlocksyPlugin::maybe_render_mini_cart_drawer();
        return [(string) ob_get_clean(), \YangSheep\Ecommerce\Handlers\YSCartHandler::$reads];
    };
    $html = $header('drawer');
    $check('頁首保留購物車連結、badge 與 drawer request', str_contains($html, 'href="#cart"') && str_contains($html, 'data-ys-cart-blocksy-count') && \YangSheep\CartBlocksy\YSCartBlocksyPlugin::mini_cart_drawer_requested());
    $check('頁首渲染時不宣告尚不存在的 aria-controls', !str_contains($html, 'aria-controls='));
    $html = $header('link');
    $check('連結模式不宣告 drawer 屬性', !str_contains($html, 'aria-controls=') && !str_contains($html, 'aria-expanded='));
    [$html, $reads] = $drawer();
    $check('一般頁浮動購物車關閉時輸出核心樣板一次', str_contains($html, 'data-ys-v127-template') && 1 === $reads);
    \YangSheep\Ecommerce\YSEcommerce::$floating = true;
    $check('浮動購物車開啟不重複輸出', ['', 0] === $drawer());
    \YangSheep\Ecommerce\YSEcommerce::$floating = false;
    $GLOBALS['ys_v127_chrome'] = false;
    $check('chrome opt-out 仍不輸出', ['', 0] === $drawer());
    $GLOBALS['ys_v127_chrome'] = true;
    if ('current' === $mode) {
        \YangSheep\Ecommerce\Services\Storefront\YSCheckoutService::$rendered = true;
        $check('結帳或補付款表單已輸出時不輸出抽屜也不讀購物車', ['', 0] === $drawer());
        \YangSheep\Ecommerce\Services\Storefront\YSCheckoutService::$rendered = false;
        [$html, $reads] = $drawer();
        $check('未輸出表單的一般頁仍照常', str_contains($html, 'data-ys-v127-template') && 1 === $reads);
    } else {
        [$html, $reads] = $drawer();
        $check('舊核心沒有方法或類別時仍輸出', str_contains($html, 'data-ys-v127-template') && 1 === $reads);
    }
    echo "v127 {$mode}: {$pass} PASS / {$fail} FAIL\n";
    exit($fail ? 1 : 0);
}
