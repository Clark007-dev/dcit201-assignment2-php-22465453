<?php
// Name: Benn Clark Bentil | Student ID: 22465453 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName) {}

    public function getName(): string
    {
        return $this->bankName . ' Bank Transfer';
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
