<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests;

class CreatePayoutRequest implements DynamicSignableRequestInterface
{
    use SignableRequestTrait;

    /** @var string|null */
    private $orderType;

    /** @var string|null */
    private $memberid;

    /** @var string|null */
    private $outTradeNo;

    /** @var string|null */
    private $amount;

    /** @var string|null */
    private $currency;

    /** @var string|null */
    private $notifyurl;

    /** @var string|null */
    private $remark;

    /** @var string|null */
    private $sign;

    /** @var string|null */
    private $firstname;

    /** @var string|null */
    private $payeeCountry;

    /** @var string|null */
    private $payeeaccount;

    /** @var string|null */
    private $bankcode;

    /** @var string|null */
    private $bankname;

    /** @var ?string|null */
    private $lastname;

    /** @var array<string, array{key: string, required: bool}> */
    private const FIELD_MAP = [
            'orderType' => ['key' => 'orderType', 'required' => true],
            'memberid' => ['key' => 'memberid', 'required' => true],
            'outTradeNo' => ['key' => 'out_trade_no', 'required' => true],
            'amount' => ['key' => 'amount', 'required' => true],
            'currency' => ['key' => 'currency', 'required' => true],
            'notifyurl' => ['key' => 'notifyurl', 'required' => true],
            'remark' => ['key' => 'remark', 'required' => true],
            'sign' => ['key' => 'sign', 'required' => true],
            'firstname' => ['key' => 'firstname', 'required' => true],
            'payeeCountry' => ['key' => 'payeeCountry', 'required' => true],
            'payeeaccount' => ['key' => 'payeeaccount', 'required' => true],
            'bankcode' => ['key' => 'bankcode', 'required' => true],
            'bankname' => ['key' => 'bankname', 'required' => true],
            'lastname' => ['key' => 'lastname', 'required' => false],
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

    public function getOrderType(): string
    {
        return $this->orderType;
    }

    public function getMemberid(): string
    {
        return $this->memberid;
    }

    public function getOutTradeNo(): string
    {
        return $this->outTradeNo;
    }

    public function getAmount(): string
    {
        return $this->amount;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function getNotifyurl(): string
    {
        return $this->notifyurl;
    }

    public function getRemark(): string
    {
        return $this->remark;
    }

    public function getSign(): ?string
    {
        return $this->sign;
    }

    public function getFirstname(): string
    {
        return $this->firstname;
    }

    public function getPayeeCountry(): string
    {
        return $this->payeeCountry;
    }

    public function getPayeeaccount(): string
    {
        return $this->payeeaccount;
    }

    public function getBankcode(): string
    {
        return $this->bankcode;
    }

    public function getBankname(): string
    {
        return $this->bankname;
    }

    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    public function setOrderType(string $orderType): void
    {
        $this->orderType = $orderType;
    }

    public function setMemberid(string $memberid): void
    {
        $this->memberid = $memberid;
    }

    public function setOutTradeNo(string $outTradeNo): void
    {
        $this->outTradeNo = $outTradeNo;
    }

    public function setAmount(string $amount): void
    {
        $this->amount = $amount;
    }

    public function setCurrency(string $currency): void
    {
        $this->currency = $currency;
    }

    public function setNotifyurl(string $notifyurl): void
    {
        $this->notifyurl = $notifyurl;
    }

    public function setRemark(string $remark): void
    {
        $this->remark = $remark;
    }

    public function setSign(string $sign): void
    {
        $this->sign = $sign;
    }

    public function setFirstname(string $firstname): void
    {
        $this->firstname = $firstname;
    }

    public function setPayeeCountry(string $payeeCountry): void
    {
        $this->payeeCountry = $payeeCountry;
    }

    public function setPayeeaccount(string $payeeaccount): void
    {
        $this->payeeaccount = $payeeaccount;
    }

    public function setBankcode(string $bankcode): void
    {
        $this->bankcode = $bankcode;
    }

    public function setBankname(string $bankname): void
    {
        $this->bankname = $bankname;
    }

    public function setLastname(?string $lastname): void
    {
        $this->lastname = $lastname;
    }
}
