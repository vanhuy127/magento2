<?php
// Model/ResourceModel/Review/Collection.php
namespace Training\Review\Model\ResourceModel\Review;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected function _construct(): void
    {
        $this->_init(
            \Training\Review\Model\Review::class,
            \Training\Review\Model\ResourceModel\Review::class
        );
    }
}