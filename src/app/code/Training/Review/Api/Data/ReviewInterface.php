<?php
namespace Training\Review\Api\Data;

interface ReviewInterface
{
    public function getReviewId(): int;
    public function setReviewId(int $id): self;
    public function getProductId(): int;
    public function setProductId(int $id): self;
    public function getReviewerName(): string;
    public function setReviewerName(string $name): self;
    public function getRating(): int;
    public function setRating(int $rating): self;
    public function getReviewText(): string;
    public function setReviewText(string $text): self;
    public function getCreatedAt(): string;
    public function setCreatedAt(string $date): self;
    public function getIsVerified(): bool;
    public function setIsVerified(bool $verified): self;
}