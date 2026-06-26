<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests;

class PaymentWebhookRequest implements SignableRequestInterface
{
    use SignableRequestTrait;

    /** @var string|null */
    private $memberid;

    /** @var string|null */
    private $orderid;

    /** @var string|null */
    private $amount;

    /** @var string|null */
    private $trueAmount;

    /** @var string|null */
    private $transactionId;

    /** @var string|null */
    private $returncode;

    /** @var string|null */
    private $datetime;

    /** @var string|null */
    private $sign;

    /** @var ?string|null */
    private $currency;

    /** @var ?string|null */
    private $attach;

    /** @var array<string, array{key: string, required: bool, sign?: bool}> */
    private const FIELD_MAP = [
            'memberid' => ['key' => 'memberid', 'required' => true, 'sign' => true],
            'orderid' => ['key' => 'orderid', 'required' => true, 'sign' => true],
            'amount' => ['key' => 'amount', 'required' => true, 'sign' => true],
            'trueAmount' => ['key' => 'true_amount', 'required' => true, 'sign' => true],
            'transactionId' => ['key' => 'transaction_id', 'required' => true, 'sign' => true],
            'returncode' => ['key' => 'returncode', 'required' => true, 'sign' => true],
            'datetime' => ['key' => 'datetime', 'required' => true, 'sign' => true],
            'sign' => ['key' => 'sign', 'required' => true],
            'currency' => ['key' => 'currency', 'required' => false, 'sign' => true],
            'attach' => ['key' => 'attach', 'required' => false],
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

    public function getOrderid(): string
    {
        return $this->orderid;
    }

    public function getAmount(): string
    {
        return $this->amount;
    }

    public function getTrueAmount(): string
    {
        return $this->trueAmount;
    }

    public function getTransactionId(): string
    {
        return $this->transactionId;
    }

    public function getReturncode(): string
    {
        return $this->returncode;
    }

    public function getDatetime(): string
    {
        return $this->datetime;
    }

    public function getSign(): ?string
    {
        return $this->sign;
    }

    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    public function getAttach(): ?string
    {
        return $this->attach;
    }

    public function setMemberid(string $memberid): void
    {
        $this->memberid = $memberid;
    }

    public function setOrderid(string $orderid): void
    {
        $this->orderid = $orderid;
    }

    public function setAmount(string $amount): void
    {
        $this->amount = $amount;
    }

    public function setTrueAmount(string $trueAmount): void
    {
        $this->trueAmount = $trueAmount;
    }

    public function setTransactionId(string $transactionId): void
    {
        $this->transactionId = $transactionId;
    }

    public function setReturncode(string $returncode): void
    {
        $this->returncode = $returncode;
    }

    public function setDatetime(string $datetime): void
    {
        $this->datetime = $datetime;
    }

    public function setSign(string $sign): void
    {
        $this->sign = $sign;
    }

    public function setCurrency(?string $currency): void
    {
        $this->currency = $currency;
    }

    public function setAttach(?string $attach): void
    {
        $this->attach = $attach;
    }

    public function isSuccess(): bool
    {
        return strtolower($this->returncode) === '00';
    }
}
