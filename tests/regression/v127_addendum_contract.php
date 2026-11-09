<?php
/** ADD-1：保護審查要求的版本條件、載入邊界與真實 fixture 標記。 */
declare(strict_types=1);
$root = dirname(__DIR__, 2);
$read = static fn(string $file): string => (string) file_get_contents($root . '/' . $file);
$pass = 0; $fail = 0;
$check = static function(string $name, bool $ok) use (&$pass, &$fail): void {
    $ok ? ++$pass : ++$fail; echo ($ok ? 'PASS ' : 'FAIL ') . $name . "\n";
};
$plugin = $read('src/YSCartBlocksyPlugin.php');
$check('能力守門不觸發autoload，且只呼叫可公開靜態呼叫的方法',
    str_contains($plugin, 'class_exists( $checkout, false )') && str_contains($plugin, "is_callable( [ \$checkout, 'checkout_form_rendered' ] )"));
$log = explode('## [1.2.6]', $read('CHANGELOG.md'))[0];
$check('CHANGELOG帶核心版本條件及舊核心退路', str_contains($log, '搭配 YS CART 3.0.2 以上') && str_contains($log, '較舊的核心照舊輸出'));
$check('CHANGELOG明列JS處理三個無障礙屬性', str_contains($log, 'aria-haspopup') && str_contains($log, 'aria-expanded') && str_contains($log, 'aria-controls'));
$check('新增兩個stub先守class_exists再宣告',
    str_contains($read('tests/e2e/support/wp-stubs.php'), 'if ( ! class_exists( YSSubscriptionTrialTerms::class, false ) )')
    && str_contains($read('tests/e2e/support/wp-stubs.php'), 'if ( ! class_exists( YSGiftSelectionService::class, false ) )'));
$check('v127不用eval宣告替身', !preg_match('/\beval\s*\(/', $read('tests/regression/v127_checkout_drawer.php')));
foreach (['controls-present-smoke', 'controls-absent-smoke', 'drawer-checkout-smoke', 'drawer-host-smoke', 'floating-mode-smoke', 'inert-fallback-smoke'] as $name) {
    $html = $read('tests/e2e/' . $name . '.html');
    preg_match_all('/<a\b[^>]*class="[^"]*ys-cart-blocksy-cart[^"]*"[^>]*>/s', $html, $links);
    $ok = [] !== $links[0];
    foreach ($links[0] as $link) {
        $ok = $ok && str_contains($link, 'aria-haspopup="dialog"') && str_contains($link, 'aria-expanded="false"')
            && str_contains($link, 'aria-label="Cart"') && !str_contains($link, 'aria-controls=');
    }
    $check($name . '頁首標記與PHP view一致', $ok);
}
$html = $read('tests/e2e/controls-present-smoke.html');
$check('present的host與遮罩標記和PHP一致', str_contains($html, 'class="ys-cart-blocksy-drawer-host" data-ys-cart-blocksy-drawer-host')
    && str_contains($html, 'class="ys-cart-blocksy-drawer-backdrop" data-ys-cart-blocksy-drawer-backdrop aria-hidden="true"'));
echo "v127 ADD-1: {$pass} PASS / {$fail} FAIL\n";
exit($fail ? 1 : 0);
