<?php
/**
 * Public alias for the application entry point
 */

use Magento\Framework\App\Bootstrap;

// 1. Nạp Autoload (Thư mục vendor nằm cùng cấp với file bootstrap.php)
$vendorAutoload = __DIR__ . '/../vendor/autoload.php';

if (file_exists($vendorAutoload)) {
    require $vendorAutoload;
}

try {
    // 2. Vì index.php nằm trong folder 'pub', nên ta lùi 1 cấp để ra 'src'
    // Sau đó gọi trực tiếp bootstrap.php
    require __DIR__ . '/../bootstrap.php'; 
} catch (\Exception $e) {
    echo <<<HTML
<div style="font:12px/1.35em arial, helvetica, sans-serif;">
    <div style="margin:0 0 25px 0; border-bottom:1px solid #ccc;">
        <h3 style="margin:0;font-size:1.7em;font-weight:normal;text-transform:none;text-align:left;color:#2f2f2f;">
        Autoload error</h3>
    </div>
    <p>{$e->getMessage()}</p>
</div>
HTML;
    http_response_code(500);
    exit(1);
}

$bootstrap = Bootstrap::create(BP, $_SERVER);
/** @var \Magento\Framework\App\Http $app */
$app = $bootstrap->createApplication(\Magento\Framework\App\Http::class);
$bootstrap->run($app);