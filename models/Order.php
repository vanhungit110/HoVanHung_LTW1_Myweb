<?php
class Order
{
    public ?int $id = null;
    public ?int $userId = null;
    public string $customerName;
    public string $customerEmail;
    public string $customerPhone;
    public string $shippingAddress;
    public ?string $note = null;
    public float $totalAmount = 0;
    public string $status = "pending";
    public ?string $createdAt = null;
}
