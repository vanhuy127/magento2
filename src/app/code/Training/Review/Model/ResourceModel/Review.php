<?php
// Model/ResourceModel/Review.php
namespace Training\Review\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Review extends AbstractDb
{
    protected function _construct(): void
    {
        $this->_init('training_review', 'review_id');
    }
}