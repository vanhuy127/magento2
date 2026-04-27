<?php
use Magento\Framework\App\Bootstrap;
use Magento\Framework\Autoload\AutoloaderRegistry;

// 1. Định nghĩa hằng số gốc
define('BP', '/var/www/html');

// 2. Nạp Autoload của Composer
require_once BP . '/vendor/autoload.php';

// 3. Gọi bootstrap.php
require_once BP . '/bootstrap.php';

// 4. Khởi tạo Magento
$bootstrap = \Magento\Framework\App\Bootstrap::create(BP, $_SERVER);
$om = $bootstrap->getObjectManager();

// 6. Thiết lập Area Code
$state = $om->get(\Magento\Framework\App\State::class);
try {
    $state->setAreaCode(\Magento\Framework\App\Area::AREA_FRONTEND);
} catch (\Exception $e) {}

echo "=== Topic 5: Repository & SearchCriteria Demo ===\n\n";

try {
    $reviewRepository = $om->get(\Training\Review\Api\ReviewRepositoryInterface::class);
    $searchCriteriaBuilder = $om->get(\Magento\Framework\Api\SearchCriteriaBuilder::class);

    // Thử lấy Alice (ID 1)
    $review = $reviewRepository->getById(1); 
    echo "Thành công! Reviewer: " . $review->getReviewerName() . "\n";

    // Thử lưu mới một bản ghi
    $newReview = $om->create(\Training\Review\Api\Data\ReviewInterface::class);
    $newReview->setProductId(1)->setReviewerName('Huy Van')->setRating(5)->setReviewText('Perfect!');
    $reviewRepository->save($newReview);
    echo "Đã lưu bản ghi mới thành công!\n";

} catch (\Exception $e) {
    echo "Lỗi: " . $e->getMessage() . "\n";
}