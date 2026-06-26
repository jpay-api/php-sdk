<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests\Builders;

use Core\Utils\CoreHelper;
use JPayApiLib\Models\Requests\PaymentRequest;

class PaymentRequestBuilder
{
    /** @var PaymentRequest */
    private $instance;

    private function __construct(PaymentRequest $instance)
    {
        $this->instance = $instance;
    }

    public static function init(): self
    {
        return new self(new PaymentRequest());
    }

    public function payMethod(string $payMethod): self
    {
        $this->instance->setPayMethod($payMethod);
        return $this;
    }

    public function payMemberid(string $payMemberid): self
    {
        $this->instance->setPayMemberid($payMemberid);
        return $this;
    }

    public function payOrderid(string $payOrderid): self
    {
        $this->instance->setPayOrderid($payOrderid);
        return $this;
    }

    public function payApplydate(string $payApplydate): self
    {
        $this->instance->setPayApplydate($payApplydate);
        return $this;
    }

    public function payBankcode(string $payBankcode): self
    {
        $this->instance->setPayBankcode($payBankcode);
        return $this;
    }

    public function payNotifyurl(string $payNotifyurl): self
    {
        $this->instance->setPayNotifyurl($payNotifyurl);
        return $this;
    }

    public function payCallbackurl(string $payCallbackurl): self
    {
        $this->instance->setPayCallbackurl($payCallbackurl);
        return $this;
    }

    public function payAmount(string $payAmount): self
    {
        $this->instance->setPayAmount($payAmount);
        return $this;
    }

    public function payMd5Sign(string $payMd5Sign): self
    {
        $this->instance->setPayMd5Sign($payMd5Sign);
        return $this;
    }

    public function payCurrency(string $payCurrency): self
    {
        $this->instance->setPayCurrency($payCurrency);
        return $this;
    }

    public function payUrl(string $payUrl): self
    {
        $this->instance->setPayUrl($payUrl);
        return $this;
    }

    public function payFirstname(string $payFirstname): self
    {
        $this->instance->setPayFirstname($payFirstname);
        return $this;
    }

    public function payLastname(string $payLastname): self
    {
        $this->instance->setPayLastname($payLastname);
        return $this;
    }

    public function payCountryIsoCode2(string $payCountryIsoCode2): self
    {
        $this->instance->setPayCountryIsoCode2($payCountryIsoCode2);
        return $this;
    }

    public function payEmailAddress(string $payEmailAddress): self
    {
        $this->instance->setPayEmailAddress($payEmailAddress);
        return $this;
    }

    public function payTelephone(string $payTelephone): self
    {
        $this->instance->setPayTelephone($payTelephone);
        return $this;
    }

    public function payType(string $payType): self
    {
        $this->instance->setPayType($payType);
        return $this;
    }

    public function payIp(string $payIp): self
    {
        $this->instance->setPayIp($payIp);
        return $this;
    }

    public function payUseragent(string $payUseragent): self
    {
        $this->instance->setPayUseragent($payUseragent);
        return $this;
    }

    public function payCardno(?string $payCardno): self
    {
        $this->instance->setPayCardno($payCardno);
        return $this;
    }

    public function payCardmonth(?string $payCardmonth): self
    {
        $this->instance->setPayCardmonth($payCardmonth);
        return $this;
    }

    public function payCardyear(?string $payCardyear): self
    {
        $this->instance->setPayCardyear($payCardyear);
        return $this;
    }

    public function payCardcvv(?string $payCardcvv): self
    {
        $this->instance->setPayCardcvv($payCardcvv);
        return $this;
    }

    public function payStreetAddress1(?string $payStreetAddress1): self
    {
        $this->instance->setPayStreetAddress1($payStreetAddress1);
        return $this;
    }

    public function payStreetAddress2(?string $payStreetAddress2): self
    {
        $this->instance->setPayStreetAddress2($payStreetAddress2);
        return $this;
    }

    public function payCity(?string $payCity): self
    {
        $this->instance->setPayCity($payCity);
        return $this;
    }

    public function payPostcode(?string $payPostcode): self
    {
        $this->instance->setPayPostcode($payPostcode);
        return $this;
    }

    public function payState(?string $payState): self
    {
        $this->instance->setPayState($payState);
        return $this;
    }

    public function payLanguage(?string $payLanguage): self
    {
        $this->instance->setPayLanguage($payLanguage);
        return $this;
    }

    public function system(?string $system): self
    {
        $this->instance->setSystem($system);
        return $this;
    }

    /**
     * @param array<int, array<string, mixed>> $products
     */
    public function products(array $products): self
    {
        $this->instance->setProducts($products);
        return $this;
    }

    /**
     * @param array<string, mixed> $subscriptionPlan
     */
    public function subscriptionPlan(array $subscriptionPlan): self
    {
        $this->instance->setSubscriptionPlan($subscriptionPlan);
        return $this;
    }

    /**
     * @param array<string, string> $shipping
     */
    public function shipping(array $shipping): self
    {
        $this->instance->setShipping($shipping);
        return $this;
    }

    private function generatePayOrderid(): string
    {
        $uuid = '';
        $str = md5(uniqid((string)mt_rand(), true));
        $uuid  = substr($str, 0, 8) . '-';
        $uuid .= substr($str, 8, 4) . '-';
        $uuid .= substr($str, 12, 4) . '-';
        $uuid .= substr($str, 16, 4) . '-';
        $uuid .= substr($str, 20, 12);

        return $uuid;
    }

    public function build(): PaymentRequest
    {
        if (empty($this->instance->getPayOrderid())) {
            $this->instance->setPayOrderid($this->generatePayOrderid());
        }
        if (empty($this->instance->getPayApplydate())) {
            $this->instance->setPayApplydate(date('Y-m-d H:i:s'));
        }
        if (empty($this->instance->getPayBankcode())) {
            $this->instance->setPayBankcode('901');
        }
        if (empty($this->instance->getPayIp())) {
            $this->instance->setPayIp($_SERVER['REMOTE_ADDR'] ?? '');
        }
        if (empty($this->instance->getPayUseragent())) {
            $this->instance->setPayUseragent($_SERVER['HTTP_USER_AGENT'] ?? '');
        }
        return CoreHelper::clone($this->instance);
    }
}
