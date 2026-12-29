<?php
declare(strict_types=1);

// Name: Vern Arthur
// Student ID: 22465573
// Question 2: Inheritance

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return $this->name . " (" . $this->sku . ") - GHS " . number_format($this->price, 2);
    }

    public function applyDiscount(float $percent): void
    {
        $this->price = $this->price - ($this->price * $percent / 100);
    }
}

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(string $name, float $price, string $sku, string $expiryDate)
    {
        parent::__construct($name, $price, $sku);
        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " - Expires: " . $this->expiryDate;
    }
}

class ElectronicItem extends Product
{
    protected int $warrantyMonths;

    public function __construct(string $name, float $price, string $sku, int $warrantyMonths)
    {
        parent::__construct($name, $price, $sku);
        $this->warrantyMonths = $warrantyMonths;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " - Warranty: " . $this->warrantyMonths . " months";
    }
}

class SmartPhone extends ElectronicItem
{
    private int $storageGb;

    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, int $storageGb)
    {
        parent::__construct($name, $price, $sku, $warrantyMonths);
        $this->storageGb = $storageGb;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " - Storage: " . $this->storageGb . "GB";
    }
}