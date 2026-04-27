<?php
/**
 * Magento 2 Bootstrap File
 */

use Magento\Framework\Autoload\AutoloaderRegistry;
use Magento\Framework\Autoload\ClassLoaderWrapper;

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!defined('BP')) {
    define('BP', __DIR__); 
}

set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    if (strpos($errstr, 'headers already sent') !== false) {
        return true;
    }
    return false;
}, E_WARNING);

// Register composer autoloader
if (file_exists(BP . '/vendor/autoload.php')) {
    $composerAutoloader = require BP . '/vendor/autoload.php';
    AutoloaderRegistry::registerAutoloader(new ClassLoaderWrapper($composerAutoloader));
}

// Populate Magento autoloader
\Magento\Framework\App\Bootstrap::populateAutoloader(BP, []);



