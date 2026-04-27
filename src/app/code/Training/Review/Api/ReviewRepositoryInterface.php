<?php
namespace Training\Review\Api;

use Training\Review\Api\Data\ReviewInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Api\SearchResultsInterface;

interface ReviewRepositoryInterface
{
    public function save(ReviewInterface $review): ReviewInterface;
    public function getById(int $reviewId): ReviewInterface;
    public function delete(ReviewInterface $review): bool;
    public function deleteById(int $reviewId): bool;
    public function getList(SearchCriteriaInterface $searchCriteria): SearchResultsInterface;
}