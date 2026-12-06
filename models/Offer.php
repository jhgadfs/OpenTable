<?php

class Offer
{
    public $offer_id;
    public $offer_name;
    public $offer_description;
    public $offer_type;
    public $offer_value;
    public $product_id;
    public $product_name;
    public $product_description;
    public $product_price;
    public $product_image;
    public $category_name;
    public $product_ids;
    public $image_name;

    public function getId(): int { return (int) $this->offer_id; }
    public function getName(): string { return (string) $this->offer_name; }
    public function getDescription(): string { return (string) ($this->offer_description ?? ''); }
    public function getType(): string { return (string) $this->offer_type; }
    public function getValue(): float { return (float) $this->offer_value; }
    public function getProductId(): int { return (int) $this->product_id; }
    public function getProductName(): string { return (string) $this->product_name; }
    public function getProductDescription(): string { return (string) ($this->product_description ?? ''); }
    public function getProductPrice(): float { return (float) $this->product_price; }
    public function getProductImage(): ?string { return $this->product_image; }
    public function getCategoryName(): string { return (string) $this->category_name; }
    public function getProductIds(): array
    {
        if (empty($this->product_ids)) {
            return $this->product_id ? [(int) $this->product_id] : [];
        }
        return array_map('intval', explode(',', (string) $this->product_ids));
    }
    public function getImageName(): string { return (string) ($this->image_name ?? $this->product_name); }
}
