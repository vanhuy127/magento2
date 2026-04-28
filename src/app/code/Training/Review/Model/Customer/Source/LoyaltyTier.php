<?php
// Model/Customer/Source/LoyaltyTier.php
namespace Training\Review\Model\Customer\Source;

use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;

class LoyaltyTier extends AbstractSource
{
    public function getAllOptions(): array
    {
        if ($this->_options === null) {
            $this->_options = [
                ['value' => 0, 'label' => __('Standard')],
                ['value' => 1, 'label' => __('Silver')],
                ['value' => 2, 'label' => __('Gold')],
                ['value' => 3, 'label' => __('Platinum')],
            ];
        }
        return $this->_options;
    }
}