<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests;

class PaymentRequest implements SignableRequestInterface
{
    use SignableRequestTrait;

    /** @var string|null */
    private $payMethod;

    /** @var string|null */
    private $payMemberid;

    /** @var string|null */
    private $payOrderid;

    /** @var string|null */
    private $payApplydate;

    /** @var string|null */
    private $payBankcode;

    /** @var string|null */
    private $payNotifyurl;

    /** @var string|null */
    private $payCallbackurl;

    /** @var string|null */
    private $payAmount;

    /** @var string|null */
    private $payMd5Sign;

    /** @var string|null */
    private $payCurrency;

    /** @var string|null */
    private $payUrl;

    /** @var string|null */
    private $payFirstname;

    /** @var string|null */
    private $payLastname;

    /** @var string|null */
    private $payCountryIsoCode2;

    /** @var string|null */
    private $payEmailAddress;

    /** @var string|null */
    private $payTelephone;

    /** @var string|null */
    private $payType;

    /** @var string|null */
    private $payIp;

    /** @var string|null */
    private $payUseragent;

    /** @var ?string|null */
    private $payCardno;

    /** @var ?string|null */
    private $payCardmonth;

    /** @var ?string|null */
    private $payCardyear;

    /** @var ?string|null */
    private $payCardcvv;

    /** @var ?string|null */
    private $payStreetAddress1;

    /** @var ?string|null */
    private $payStreetAddress2;

    /** @var ?string|null */
    private $payCity;

    /** @var ?string|null */
    private $payPostcode;

    /** @var ?string|null */
    private $payState;

    /** @var ?string|null */
    private $payLanguage;

    /** @var ?string|null */
    private $system;

    /** @var array<int, array<string, mixed>>|null */
    private $products;

    /** @var array<string, mixed>|null */
    private $subscriptionPlan;

    /** @var array<string, string>|null */
    private $shipping;

    /** @var array<string, string> */
    private const SHIPPING_EXPAND_MAP = [
        'firstname' => 'shipping_firstname',
        'lastname' => 'shipping_lastname',
        'countryIsoCode2' => 'shipping_country_iso_code_2',
        'telephone' => 'shipping_telephone',
        'streetAddress1' => 'shipping_street_address1',
        'streetAddress2' => 'shipping_street_address2',
        'city' => 'shipping_city',
        'state' => 'shipping_state',
        'postcode' => 'shipping_postcode',
    ];

    /** @var array<string, array{key: string, required: bool, sign?: bool, transform?: string, expand?: array<string, string>}> */
    private const FIELD_MAP = [
            'payMethod' => ['key' => 'pay_method', 'required' => false],
            'payMemberid' => ['key' => 'pay_memberid', 'required' => true, 'sign' => true],
            'payOrderid' => ['key' => 'pay_orderid', 'required' => true, 'sign' => true],
            'payApplydate' => ['key' => 'pay_applydate', 'required' => true, 'sign' => true],
            'payBankcode' => ['key' => 'pay_bankcode', 'required' => true, 'sign' => true],
            'payNotifyurl' => ['key' => 'pay_notifyurl', 'required' => true, 'sign' => true],
            'payCallbackurl' => ['key' => 'pay_callbackurl', 'required' => true, 'sign' => true],
            'payAmount' => ['key' => 'pay_amount', 'required' => true, 'sign' => true],
            'payMd5Sign' => ['key' => 'pay_md5sign', 'required' => true],
            'payCurrency' => ['key' => 'pay_currency', 'required' => true],
            'payUrl' => ['key' => 'pay_url', 'required' => true],
            'payFirstname' => ['key' => 'pay_firstname', 'required' => true],
            'payLastname' => ['key' => 'pay_lastname', 'required' => true],
            'payCountryIsoCode2' => ['key' => 'pay_country_iso_code_2', 'required' => true],
            'payEmailAddress' => ['key' => 'pay_email_address', 'required' => true],
            'payTelephone' => ['key' => 'pay_telephone', 'required' => true],
            'payType' => ['key' => 'pay_type', 'required' => false],
            'payIp' => ['key' => 'pay_ip', 'required' => true],
            'payUseragent' => ['key' => 'pay_useragent', 'required' => true],
            'payCardno' => ['key' => 'pay_cardno', 'required' => false],
            'payCardmonth' => ['key' => 'pay_cardmonth', 'required' => false],
            'payCardyear' => ['key' => 'pay_cardyear', 'required' => false],
            'payCardcvv' => ['key' => 'pay_cardcvv', 'required' => false],
            'payStreetAddress1' => ['key' => 'pay_street_address1', 'required' => false],
            'payStreetAddress2' => ['key' => 'pay_street_address2', 'required' => false],
            'payCity' => ['key' => 'pay_city', 'required' => false],
            'payPostcode' => ['key' => 'pay_postcode', 'required' => false],
            'payState' => ['key' => 'pay_state', 'required' => false],
            'payLanguage' => ['key' => 'pay_language', 'required' => false],
            'system' => ['key' => 'system', 'required' => false],
            'products' => ['key' => 'pay_productname', 'required' => false, 'transform' => 'json'],
            'shipping' => ['key' => '', 'required' => false, 'expand' => self::SHIPPING_EXPAND_MAP],
            'subscriptionPlan' => ['key' => 'subscription_plan', 'required' => false, 'transform' => 'json'],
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

    public function getPayMethod(): ?string
    {
        return $this->payMethod;
    }

    public function getPayMemberid(): string
    {
        return $this->payMemberid;
    }

    public function getPayOrderid(): ?string
    {
        return $this->payOrderid;
    }

    public function getPayApplydate(): ?string
    {
        return $this->payApplydate;
    }

    public function getPayBankcode(): ?string
    {
        return $this->payBankcode;
    }

    public function getPayNotifyurl(): string
    {
        return $this->payNotifyurl;
    }

    public function getPayCallbackurl(): string
    {
        return $this->payCallbackurl;
    }

    public function getPayAmount(): string
    {
        return $this->payAmount;
    }

    public function getPayMd5Sign(): ?string
    {
        return $this->payMd5Sign;
    }

    public function getPayCurrency(): string
    {
        return $this->payCurrency;
    }

    public function getPayUrl(): ?string
    {
        return $this->payUrl;
    }

    public function getPayFirstname(): string
    {
        return $this->payFirstname;
    }

    public function getPayLastname(): string
    {
        return $this->payLastname;
    }

    public function getPayCountryIsoCode2(): string
    {
        return $this->payCountryIsoCode2;
    }

    public function getPayEmailAddress(): string
    {
        return $this->payEmailAddress;
    }

    public function getPayTelephone(): string
    {
        return $this->payTelephone;
    }

    public function getPayType(): ?string
    {
        return $this->payType;
    }

    public function getPayIp(): ?string
    {
        return $this->payIp;
    }

    public function getPayUseragent(): ?string
    {
        return $this->payUseragent;
    }

    public function getPayCardno(): ?string
    {
        return $this->payCardno;
    }

    public function getPayCardmonth(): ?string
    {
        return $this->payCardmonth;
    }

    public function getPayCardyear(): ?string
    {
        return $this->payCardyear;
    }

    public function getPayCardcvv(): ?string
    {
        return $this->payCardcvv;
    }

    public function getPayStreetAddress1(): ?string
    {
        return $this->payStreetAddress1;
    }

    public function getPayStreetAddress2(): ?string
    {
        return $this->payStreetAddress2;
    }

    public function getPayCity(): ?string
    {
        return $this->payCity;
    }

    public function getPayPostcode(): ?string
    {
        return $this->payPostcode;
    }

    public function getPayState(): ?string
    {
        return $this->payState;
    }

    public function getPayLanguage(): ?string
    {
        return $this->payLanguage;
    }

    public function getSystem(): ?string
    {
        return $this->system;
    }

    /**
     * @return array<int, array<string, mixed>>|null
     */
    public function getProducts(): ?array
    {
        return $this->products;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getSubscriptionPlan(): ?array
    {
        return $this->subscriptionPlan;
    }

    /**
     * @return array<string, string>|null
     */
    public function getShipping(): ?array
    {
        return $this->shipping;
    }

    public function setPayMethod(string $payMethod): void
    {
        $this->payMethod = $payMethod;
    }

    public function setPayMemberid(string $payMemberid): void
    {
        $this->payMemberid = $payMemberid;
    }

    public function setPayOrderid(string $payOrderid): void
    {
        $this->payOrderid = $payOrderid;
    }

    public function setPayApplydate(string $payApplydate): void
    {
        $this->payApplydate = $payApplydate;
    }

    public function setPayBankcode(string $payBankcode): void
    {
        $this->payBankcode = $payBankcode;
    }

    public function setPayNotifyurl(string $payNotifyurl): void
    {
        $this->payNotifyurl = $payNotifyurl;
    }

    public function setPayCallbackurl(string $payCallbackurl): void
    {
        $this->payCallbackurl = $payCallbackurl;
    }

    public function setPayAmount(string $payAmount): void
    {
        $this->payAmount = $payAmount;
    }

    public function setPayMd5Sign(string $payMd5Sign): void
    {
        $this->payMd5Sign = $payMd5Sign;
    }

    public function setPayCurrency(string $payCurrency): void
    {
        $this->payCurrency = $payCurrency;
    }

    public function setPayUrl(string $payUrl): void
    {
        $this->payUrl = $payUrl;
    }

    public function setPayFirstname(string $payFirstname): void
    {
        $this->payFirstname = $payFirstname;
    }

    public function setPayLastname(string $payLastname): void
    {
        $this->payLastname = $payLastname;
    }

    public function setPayCountryIsoCode2(string $payCountryIsoCode2): void
    {
        $this->payCountryIsoCode2 = $payCountryIsoCode2;
    }

    public function setPayEmailAddress(string $payEmailAddress): void
    {
        $this->payEmailAddress = $payEmailAddress;
    }

    public function setPayTelephone(string $payTelephone): void
    {
        $this->payTelephone = $payTelephone;
    }

    public function setPayType(string $payType): void
    {
        $this->payType = $payType;
    }

    public function setPayIp(string $payIp): void
    {
        $this->payIp = $payIp;
    }

    public function setPayUseragent(string $payUseragent): void
    {
        $this->payUseragent = $payUseragent;
    }

    public function setPayCardno(?string $payCardno): void
    {
        $this->payCardno = $payCardno;
    }

    public function setPayCardmonth(?string $payCardmonth): void
    {
        $this->payCardmonth = $payCardmonth;
    }

    public function setPayCardyear(?string $payCardyear): void
    {
        $this->payCardyear = $payCardyear;
    }

    public function setPayCardcvv(?string $payCardcvv): void
    {
        $this->payCardcvv = $payCardcvv;
    }

    public function setPayStreetAddress1(?string $payStreetAddress1): void
    {
        $this->payStreetAddress1 = $payStreetAddress1;
    }

    public function setPayStreetAddress2(?string $payStreetAddress2): void
    {
        $this->payStreetAddress2 = $payStreetAddress2;
    }

    public function setPayCity(?string $payCity): void
    {
        $this->payCity = $payCity;
    }

    public function setPayPostcode(?string $payPostcode): void
    {
        $this->payPostcode = $payPostcode;
    }

    public function setPayState(?string $payState): void
    {
        $this->payState = $payState;
    }

    public function setPayLanguage(?string $payLanguage): void
    {
        $this->payLanguage = $payLanguage;
    }

    public function setSystem(?string $system): void
    {
        $this->system = $system;
    }

    /**
     * @param array<int, array<string, mixed>>|null $products
     */
    public function setProducts(?array $products): void
    {
        $this->products = $products;
    }

    /**
     * @param array<string, mixed>|null $subscriptionPlan
     */
    public function setSubscriptionPlan(?array $subscriptionPlan): void
    {
        $this->subscriptionPlan = $subscriptionPlan;
    }

    /**
     * @param array<string, string>|null $shipping
     */
    public function setShipping(?array $shipping): void
    {
        $this->shipping = $shipping;
    }
}
