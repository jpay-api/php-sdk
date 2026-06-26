<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests;

class CallbackRequest implements FormRequestInterface
{
    /** @var ?string|null */
    private $paymentStatus;

    /** @var ?string|null */
    private $orderId;

    /** @var array<string, array{key: string, required: bool}> */
    private const FIELD_MAP = [
            'paymentStatus' => ['key' => 'paymentStatus', 'required' => false],
            'orderId' => ['key' => 'orderID', 'required' => false],
    ];

    /** @var array<string, string> */
    private const HEADER_MAP = [
    ];

    public function getFieldMap(): array
    {
        return self::FIELD_MAP;
    }

    public function getHeaderMap(): array
    {
        return self::HEADER_MAP;
    }

    public function getPaymentStatus(): ?string
    {
        return $this->paymentStatus;
    }

    public function getOrderId(): ?string
    {
        return $this->orderId;
    }

    public function setPaymentStatus(?string $paymentStatus): void
    {
        $this->paymentStatus = $paymentStatus;
    }

    public function setOrderId(?string $orderId): void
    {
        $this->orderId = $orderId;
    }

    public function isSuccess(): bool
    {
        return strtolower($this->paymentStatus) === 'succeeded';
    }
}
