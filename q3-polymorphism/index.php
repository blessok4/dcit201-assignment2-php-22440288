<?php declare(strict_types=1);
// Okley Bless Odai | 22440288 | Question 3

enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (preg_match('/\A0\d{9}\z/', $phone) !== 1) {
            throw new InvalidArgumentException('Phone number must be 10 digits starting with 0.');
        }
    }

    public function getName(): string
    {
        return 'Mobile Money (' . $this->network->value . ')';
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
    }

    public function getName(): string
    {
        return 'Card ending ' . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
    }

    public function getName(): string
    {
        return 'Bank Transfer (' . $this->bankName . ')';
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        '%s: GHS %.2f + fee GHS %.2f = GHS %.2f',
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

$payments = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('1234567812345678'),
    new CashPayment(),
    new BankTransfer('Ghana Commercial Bank'),
];

$totalFees = 0.0;
foreach ($payments as $payment) {
    echo checkout($payment, 200.0) . PHP_EOL;
    $totalFees += $payment->getFee(200.0);
}
echo 'Total fees: GHS ' . number_format($totalFees, 2) . PHP_EOL;

try {
    new MobileMoney(Network::Telecel, '241234567');
} catch (InvalidArgumentException $exception) {
    echo 'Invalid mobile money number rejected: ' . $exception->getMessage() . PHP_EOL;
}
