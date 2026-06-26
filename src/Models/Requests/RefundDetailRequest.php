<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests;

class RefundDetailRequest implements SignableRequestInterface
{
    use SignableRequestTrait;

    /** @var string|null */
    private $payMemberid;

    /** @var string|null */
    private $payOrderid;

    /** @var string|null */
    private $payMd5Sign;

    /** @var ?string|null */
    private $transactionId;

    /** @var ?string|null */
    private $refundOrderid;

    /** @var array<string, array{key: string, required: bool, sign?: bool}> */
    private const FIELD_MAP = [
            'payMemberid' => ['key' => 'pay_memberid', 'required' => true, 'sign' => true],
            'payOrderid' => ['key' => 'pay_orderid', 'required' => true, 'sign' => true],
            'payMd5Sign' => ['key' => 'pay_md5sign', 'required' => true],
            'transactionId' => ['key' => 'transaction_id', 'required' => false],
            'refundOrderid' => ['key' => 'refund_orderid', 'required' => false],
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

    public function getPayOrderid(): string
    {
        return $this->payOrderid;
    }

    public function getPayMd5Sign(): ?string
    {
        return $this->payMd5Sign;
    }

    public function getTransactionId(): ?string
    {
        return $this->transactionId;
    }

    public function getRefundOrderid(): ?string
    {
        return $this->refundOrderid;
    }

    public function setPayMemberid(string $payMemberid): void
    {
        $this->payMemberid = $payMemberid;
    }

    public function setPayOrderid(string $payOrderid): void
    {
        $this->payOrderid = $payOrderid;
    }

    public function setPayMd5Sign(string $payMd5Sign): void
    {
        $this->payMd5Sign = $payMd5Sign;
    }

    public function setTransactionId(?string $transactionId): void
    {
        $this->transactionId = $transactionId;
    }

    public function setRefundOrderid(?string $refundOrderid): void
    {
        $this->refundOrderid = $refundOrderid;
    }
}
