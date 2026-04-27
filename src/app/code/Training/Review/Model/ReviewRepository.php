<?php
// Model/ReviewRepository.php
namespace Training\Review\Model;

use Training\Review\Api\ReviewRepositoryInterface;
use Training\Review\Api\Data\ReviewInterface;
use Training\Review\Api\Data\ReviewInterfaceFactory;
use Training\Review\Model\ResourceModel\Review as ResourceModel;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\Api\SearchResultsInterfaceFactory;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Training\Review\Model\ResourceModel\Review\CollectionFactory;

class ReviewRepository implements ReviewRepositoryInterface
{
    protected $resourceModel;
    protected $reviewFactory;
    protected $searchResultsFactory;
    protected $searchCriteriaBuilder;
    protected $reviewCollectionFactory;

    public function __construct(
        ResourceModel $resourceModel,
        ReviewInterfaceFactory $reviewFactory,
        SearchResultsInterfaceFactory $searchResultsFactory,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        CollectionFactory $reviewCollectionFactory
    ) {
        $this->resourceModel = $resourceModel;
        $this->reviewFactory = $reviewFactory;
        $this->searchResultsFactory = $searchResultsFactory;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
        $this->reviewCollectionFactory = $reviewCollectionFactory;
    }

    public function save(ReviewInterface $review): ReviewInterface
    {
        try {
            $this->resourceModel->save($review);
        } catch (\Exception $e) {
            throw new CouldNotSaveException(__('Cannot save review: %1', $e->getMessage()));
        }
        return $review;
    }

    public function getById(int $reviewId): ReviewInterface
    {
        $review = $this->reviewFactory->create();
        $this->resourceModel->load($review, $reviewId);
        if (!$review->getReviewId()) {
            throw new NoSuchEntityException(__('Review %1 not found', $reviewId));
        }
        return $review;
    }

    public function getList(SearchCriteriaInterface $searchCriteria): \Magento\Framework\Api\SearchResultsInterface
    {
        $collection = $this->reviewCollectionFactory->create();
        $this->applySearchCriteria($collection, $searchCriteria);

        $searchResult = $this->searchResultsFactory->create();
        $searchResult->setItems($collection->getItems());
        $searchResult->setTotalCount($collection->getSize());
        $searchResult->setSearchCriteria($searchCriteria);
        return $searchResult;
    }

    private function applySearchCriteria($collection, $searchCriteria)
    {
        foreach ($searchCriteria->getFilterGroups() as $filterGroup) {
            foreach ($filterGroup->getFilters() as $filter) {
                $collection->addFieldToFilter(
                    $filter->getField(),
                    [$filter->getConditionType() => $filter->getValue()]
                );
            }
        }
    }

    public function delete(\Training\Review\Api\Data\ReviewInterface $review): bool
    {
        try {
            $this->resourceModel->delete($review);
        } catch (\Exception $e) {
            throw new \Magento\Framework\Exception\CouldNotDeleteException(
                __('Could not delete the review: %1', $e->getMessage())
            );
        }
        return true;
    }

    public function deleteById(int $reviewId): bool
    {
        return $this->delete($this->getById($reviewId));
    }
}