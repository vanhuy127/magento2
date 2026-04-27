<?php
// Setup/Patch/Data/AddSampleReviews.php
namespace Training\Review\Setup\Patch\Data;

use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;

class AddSampleReviews implements DataPatchInterface
{
    private $moduleDataSetup;

    public function __construct(ModuleDataSetupInterface $moduleDataSetup)
    {
        $this->moduleDataSetup = $moduleDataSetup;
    }

    public function apply(): void
    {
        $this->moduleDataSetup->getConnection()->insertMultiple('training_review', [
            ['product_id' => 1, 'reviewer_name' => 'Alice', 'rating' => 5, 'review_text' => 'Great product!'],
            ['product_id' => 1, 'reviewer_name' => 'Bob',   'rating' => 4, 'review_text' => 'Good value'],
            ['product_id' => 2, 'reviewer_name' => 'Carol', 'rating' => 3, 'review_text' => 'Average'],
        ]);
    }

    public function getAliases(): array { return []; }
    public static function getDependencies(): array { return []; }
}