<?php
namespace Training\Review\Setup\Patch\Data;

use Magento\Customer\Model\Customer;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Eav\Model\Config;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

class AddCustomerLoyaltyTier implements DataPatchInterface
{
    protected $moduleDataSetup;
    protected $eavSetupFactory;
    protected $eavConfig;

    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        EavSetupFactory $eavSetupFactory,
        Config $eavConfig
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->eavSetupFactory = $eavSetupFactory;
        $this->eavConfig = $eavConfig;
    }

    public function apply(): void
    {
        $eavSetup = $this->eavSetupFactory->create(['setup' => $this->moduleDataSetup]);

        // 1. Tạo thuộc tính Loyalty Tier
        $eavSetup->addAttribute(
            Customer::ENTITY,
            'loyalty_tier',
            [
                'type' => 'int',
                'label' => 'Loyalty Tier',
                'input' => 'select',
                'source' => \Training\Review\Model\Customer\Source\LoyaltyTier::class,
                'required' => false,
                'visible' => true,
                'user_defined' => true,
                'system' => false,
                'default' => 0,
                'position' => 100,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => true,
            ]
        );

        // 2. PHẦN QUAN TRỌNG: Gán thuộc tính vào Form để cho phép lưu dữ liệu
        // Chúng ta lấy thuộc tính thông qua EavConfig để đảm bảo an toàn
        $attribute = $this->eavConfig->getAttribute(Customer::ENTITY, 'loyalty_tier');
        
        $attribute->setData('used_in_forms', [
            'adminhtml_customer',
            'customer_account_create',
            'customer_account_edit'
        ]);

        $attribute->save();
    }

    public function getAliases(): array { return []; }
    public static function getDependencies(): array { return []; }
}