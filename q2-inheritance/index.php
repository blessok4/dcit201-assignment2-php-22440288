<?php declare(strict_types=1);
// Okley Bless Odai | 22440288 | Question 2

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

    final public function getPrice(): float
    {
        return $this->price;
    }

    final public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price)
            . $this->getSummaryDetails();
    }

    protected function getSummaryDetails(): string
    {
        return '';
    }

    public function applyDiscount(float $percent): void
    {
        if (!is_finite($percent) || $percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be between 0 and 100 percent.');
        }

        $this->price *= (1 - $percent / 100);
    }
}

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $expiryDate);
        if ($date === false || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException('Expiry date must use Y-m-d format.');
        }
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    protected function getSummaryDetails(): string
    {
        return parent::getSummaryDetails() . ' - Expires: ' . $this->expiryDate;
    }
}

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    protected function getSummaryDetails(): string
    {
        return parent::getSummaryDetails() . ' - Warranty: ' . $this->warrantyMonths . ' months';
    }
}

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    protected function getSummaryDetails(): string
    {
        return parent::getSummaryDetails() . ' - Storage: ' . $this->storageGb . ' GB';
    }
}

$today = '2026-12-22';
$expiredFood = new FoodItem('Jasmine Rice 5kg', 120.0, 'FD-001', '2026-12-01');
$freshFood = new FoodItem('Canned Beans', 25.0, 'FD-002', '2027-05-01');
$electronics = new ElectronicItem('Bluetooth Speaker', 350.0, 'EL-001', 12);
$phone = new SmartPhone('Smartphone', 2400.0, 'EL-002', 24, 128);

foreach ([$expiredFood, $freshFood, $electronics, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

echo 'Jasmine Rice expired: ' . ($expiredFood->isExpired($today) ? 'yes' : 'no') . PHP_EOL;
echo 'Canned Beans expired: ' . ($freshFood->isExpired($today) ? 'yes' : 'no') . PHP_EOL;
$phone->applyDiscount(10.0);
echo 'Phone after 10% discount: ' . $phone->getSummary() . PHP_EOL;
echo 'SmartPhone is a Product: ' . ($phone instanceof Product ? 'yes' : 'no') . PHP_EOL;
echo 'SmartPhone parent class: ' . get_parent_class($phone) . PHP_EOL;
