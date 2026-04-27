<?php

namespace Training\Review\Model;

use Magento\Framework\Model\AbstractModel;
use Training\Review\Api\Data\ReviewInterface;

class Review extends AbstractModel implements ReviewInterface
{
    protected function _construct(): void
    {
        $this->_init(\Training\Review\Model\ResourceModel\Review::class);
    }

    public function getReviewId(): int
    {
        return (int) $this->getData('review_id');
    }

    public function setReviewId(int $id): self
    {
        return $this->setData('review_id', $id);
    }

    public function getProductId(): int
    {
        return (int) $this->getData('product_id');
    }

    public function setProductId(int $id): self
    {
        return $this->setData('product_id', $id);
    }

    public function getReviewerName(): string
    {
        return (string) $this->getData('reviewer_name');
    }

    public function setReviewerName(string $name): self
    {
        return $this->setData('reviewer_name', $name);
    }

    public function getRating(): int
    {
        return (int) $this->getData('rating');
    }

    public function setRating(int $rating): self
    {
        return $this->setData('rating', $rating);
    }

    public function getReviewText(): string
    {
        return (string) $this->getData('review_text');
    }

    public function setReviewText(string $text): self
    {
        return $this->setData('review_text', $text);
    }

    public function getCreatedAt(): string
    {
        return (string) $this->getData('created_at');
    }

    public function setCreatedAt(string $date): self
    {
        return $this->setData('created_at', $date);
    }

    public function getIsVerified(): bool
    {
        return (bool) $this->getData('is_verified');
    }

    public function setIsVerified(bool $verified): self
    {
        return $this->setData('is_verified', $verified);
    }
}