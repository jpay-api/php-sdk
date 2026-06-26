<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests;

class PayoutDetailRequest implements SignableRequestInterface
{
    use SignableRequestTrait;

    /** @var string|null */
    private $memberid;

    /** @var string|null */
    private $outTradeNo;

    /** @var string|null */
    private $transactionId;

    /** @var string|null */
    private $sign;

    /** @var array<string, array{key: string, required: bool, sign?: bool}> */
    private const FIELD_MAP = [
            'memberid' => ['key' => 'memberid', 'required' => true, 'sign' => true],
            'outTradeNo' => ['key' => 'out_trade_no', 'required' => true, 'sign' => true],
            'transactionId' => ['key' => 'transaction_id', 'required' => true, 'sign' => true],
            'sign' => ['key' => 'sign', 'required' => true],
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

    public function getMemberid(): string
    {
        return $this->memberid;
    }

    public function getOutTradeNo(): string
    {
        return $this->outTradeNo;
    }

    public function getTransactionId(): string
    {
        return $this->transactionId;
    }

    public function getSign(): ?string
    {
        return $this->sign;
    }

    public function setMemberid(string $memberid): void
    {
        $this->memberid = $memberid;
    }

    public function setOutTradeNo(string $outTradeNo): void
    {
        $this->outTradeNo = $outTradeNo;
    }

    public function setTransactionId(string $transactionId): void
    {
        $this->transactionId = $transactionId;
    }

    public function setSign(string $sign): void
    {
        $this->sign = $sign;
    }
}
