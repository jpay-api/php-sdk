<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests;

class RefundRequest implements SignableRequestInterface
{
    use SignableRequestTrait;

    /** @var string|null */
    private $payMemberid;

    /** @var string|null */
    private $transactionId;

    /** @var string|null */
    private $payOrderid;

    /** @var string|null */
    private $currency;

    /** @var string|null */
    private $payAmount;

    /** @var string|null */
    private $refundAmount;

    /** @var string|null */
    private $refundReason;

    /** @var string|null */
    private $payMd5Sign;

    /** @var array<string, array{key: string, required: bool, sign?: bool}> */
    private const FIELD_MAP = [
            'payMemberid' => ['key' => 'pay_memberid', 'required' => true, 'sign' => true],
            'transactionId' => ['key' => 'transaction_id', 'required' => true, 'sign' => true],
            'payOrderid' => ['key' => 'pay_orderid', 'required' => true, 'sign' => true],
            'currency' => ['key' => 'currency', 'required' => true],
            'payAmount' => ['key' => 'pay_amount', 'required' => true],
            'refundAmount' => ['key' => 'refund_amount', 'required' => true],
            'refundReason' => ['key' => 'refund_reason', 'required' => true],
            'payMd5Sign' => ['key' => 'pay_md5sign', 'required' => true],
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
        return 'payMd5Sign';
    }

    public function getPayMemberid(): string
    {
        return $this->payMemberid;
    }

    public function getTransactionId(): string
    {
        return $this->transactionId;
    }

    public function getPayOrderid(): string
    {
        return $this->payOrderid;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function getPayAmount(): string
    {
        return $this->payAmount;
    }

    public function getRefundAmount(): string
    {
        return $this->refundAmount;
    }

    public function getRefundReason(): string
    {
        return $this->refundReason;
    }

    public function getPayMd5Sign(): ?string
    {
        return $this->payMd5Sign;
    }

    public function setPayMemberid(string $payMemberid): void
    {
        $this->payMemberid = $payMemberid;
    }

    public function setTransactionId(string $transactionId): void
    {
        $this->transactionId = $transactionId;
    }

    public function setPayOrderid(string $payOrderid): void
    {
        $this->payOrderid = $payOrderid;
    }

    public function setCurrency(string $currency): void
    {
        $this->currency = $currency;
    }

    public function setPayAmount(string $payAmount): void
    {
        $this->payAmount = $payAmount;
    }

    public function setRefundAmount(string $refundAmount): void
    {
        $this->refundAmount = $refundAmount;
    }

    public function setRefundReason(string $refundReason): void
    {
        $this->refundReason = $refundReason;
    }

    public function setPayMd5Sign(string $payMd5Sign): void
    {
        $this->payMd5Sign = $payMd5Sign;
    }
}
