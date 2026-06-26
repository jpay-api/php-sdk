<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests;

class PayoutWebhookRequest implements SignableRequestInterface
{
    use SignableRequestTrait;

    /** @var ?string|null */
    private $memberid;

    /** @var ?string|null */
    private $outTradeNo;

    /** @var ?string|null */
    private $transactionId;

    /** @var ?string|null */
    private $amount;

    /** @var ?string|null */
    private $actualamount;

    /** @var ?string|null */
    private $originalAmount;

    /** @var ?int|null */
    private $datetime;

    /** @var ?string|null */
    private $transferMessage;

    /** @var ?string|null */
    private $status;

    /** @var ?string|null */
    private $sign;

    /** @var array<string, array{key: string, required: bool, sign?: bool}> */
    private const FIELD_MAP = [
            'memberid' => ['key' => 'memberid', 'required' => false, 'sign' => true],
            'outTradeNo' => ['key' => 'out_trade_no', 'required' => false, 'sign' => true],
            'transactionId' => ['key' => 'transaction_id', 'required' => false, 'sign' => true],
            'amount' => ['key' => 'amount', 'required' => false, 'sign' => true],
            'actualamount' => ['key' => 'actualamount', 'required' => false, 'sign' => true],
            'originalAmount' => ['key' => 'original_amount', 'required' => false, 'sign' => true],
            'datetime' => ['key' => 'datetime', 'required' => false, 'sign' => true],
            'transferMessage' => ['key' => 'transferMessage', 'required' => false, 'sign' => true],
            'status' => ['key' => 'status', 'required' => false, 'sign' => true],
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

    public function getOutTradeNo(): ?string
    {
        return $this->outTradeNo;
    }

    public function getTransactionId(): ?string
    {
        return $this->transactionId;
    }

    public function getAmount(): ?string
    {
        return $this->amount;
    }

    public function getActualamount(): ?string
    {
        return $this->actualamount;
    }

    public function getOriginalAmount(): ?string
    {
        return $this->originalAmount;
    }

    public function getDatetime(): ?int
    {
        return $this->datetime;
    }

    public function getTransferMessage(): ?string
    {
        return $this->transferMessage;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getSign(): ?string
    {
        return $this->sign;
    }

    public function setMemberid(?string $memberid): void
    {
        $this->memberid = $memberid;
    }

    public function setOutTradeNo(?string $outTradeNo): void
    {
        $this->outTradeNo = $outTradeNo;
    }

    public function setTransactionId(?string $transactionId): void
    {
        $this->transactionId = $transactionId;
    }

    public function setAmount(?string $amount): void
    {
        $this->amount = $amount;
    }

    public function setActualamount(?string $actualamount): void
    {
        $this->actualamount = $actualamount;
    }

    public function setOriginalAmount(?string $originalAmount): void
    {
        $this->originalAmount = $originalAmount;
    }

    public function setDatetime($datetime): void
    {
        $this->datetime = $datetime === null || $datetime === '' ? null : (int) $datetime;
    }

    public function setTransferMessage(?string $transferMessage): void
    {
        $this->transferMessage = $transferMessage;
    }

    public function setStatus(?string $status): void
    {
        $this->status = $status;
    }

    public function setSign(?string $sign): void
    {
        $this->sign = $sign;
    }

    public function isSuccess(): bool
    {
        return strtolower($this->status) === 'success';
    }
}
