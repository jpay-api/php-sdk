<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests;

class ChargebackWebhookRequest implements SignableRequestInterface
{
    use SignableRequestTrait;

    /** @var ?string|null */
    private $memberid;

    /** @var ?string|null */
    private $orderid;

    /** @var ?string|null */
    private $transactionId;

    /** @var ?string|null */
    private $amount;

    /** @var ?string|null */
    private $refundOrderid;

    /** @var ?string|null */
    private $refundAmount;

    /** @var ?string|null */
    private $alertDatetime;

    /** @var ?string|null */
    private $alertType;

    /** @var ?string|null */
    private $alertContent;

    /** @var ?string|null */
    private $alertStatus;

    /** @var ?string|null */
    private $sign;

    /** @var array<string, array{key: string, required: bool, sign?: bool}> */
    private const FIELD_MAP = [
            'memberid' => ['key' => 'memberid', 'required' => false, 'sign' => true],
            'orderid' => ['key' => 'orderid', 'required' => false, 'sign' => true],
            'transactionId' => ['key' => 'transaction_id', 'required' => false, 'sign' => true],
            'amount' => ['key' => 'amount', 'required' => false, 'sign' => true],
            'refundOrderid' => ['key' => 'refund_orderid', 'required' => false, 'sign' => true],
            'refundAmount' => ['key' => 'refund_amount', 'required' => false, 'sign' => true],
            'alertDatetime' => ['key' => 'alert_datetime', 'required' => false, 'sign' => true],
            'alertType' => ['key' => 'alert_type', 'required' => false, 'sign' => true],
            'alertContent' => ['key' => 'alert_content', 'required' => false, 'sign' => true],
            'alertStatus' => ['key' => 'alert_status', 'required' => false, 'sign' => true],
            'sign' => ['key' => 'sign', 'required' => false],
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

    protected static function signPropertyName(): string
    {
        return 'sign';
    }

    public function getMemberid(): ?string
    {
        return $this->memberid;
    }

    public function getOrderid(): ?string
    {
        return $this->orderid;
    }

    public function getTransactionId(): ?string
    {
        return $this->transactionId;
    }

    public function getAmount(): ?string
    {
        return $this->amount;
    }

    public function getRefundOrderid(): ?string
    {
        return $this->refundOrderid;
    }

    public function getRefundAmount(): ?string
    {
        return $this->refundAmount;
    }

    public function getAlertDatetime(): ?string
    {
        return $this->alertDatetime;
    }

    public function getAlertType(): ?string
    {
        return $this->alertType;
    }

    public function getAlertContent(): ?string
    {
        return $this->alertContent;
    }

    public function getAlertStatus(): ?string
    {
        return $this->alertStatus;
    }

    public function getSign(): ?string
    {
        return $this->sign;
    }

    public function setMemberid(?string $memberid): void
    {
        $this->memberid = $memberid;
    }

    public function setOrderid(?string $orderid): void
    {
        $this->orderid = $orderid;
    }

    public function setTransactionId(?string $transactionId): void
    {
        $this->transactionId = $transactionId;
    }

    public function setAmount(?string $amount): void
    {
        $this->amount = $amount;
    }

    public function setRefundOrderid(?string $refundOrderid): void
    {
        $this->refundOrderid = $refundOrderid;
    }

    public function setRefundAmount(?string $refundAmount): void
    {
        $this->refundAmount = $refundAmount;
    }

    public function setAlertDatetime(?string $alertDatetime): void
    {
        $this->alertDatetime = $alertDatetime;
    }

    public function setAlertType(?string $alertType): void
    {
        $this->alertType = $alertType;
    }

    public function setAlertContent(?string $alertContent): void
    {
        $this->alertContent = $alertContent;
    }

    public function setAlertStatus(?string $alertStatus): void
    {
        $this->alertStatus = $alertStatus;
    }

    public function setSign(?string $sign): void
    {
        $this->sign = $sign;
    }

    public function isSuccess(): bool
    {
        return $this->alertStatus === '00';
    }
}
