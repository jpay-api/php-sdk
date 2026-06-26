<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests\Builders;

use Core\Utils\CoreHelper;
use JPayApiLib\Models\Requests\CreatePayoutRequest;

class CreatePayoutRequestBuilder
{
    /** @var CreatePayoutRequest */
    private $instance;

    private function __construct(CreatePayoutRequest $instance)
    {
        $this->instance = $instance;
    }

    public static function init(): self
    {
        return new self(new CreatePayoutRequest());
    }

    public function orderType(string $orderType): self
    {
        $this->instance->setOrderType($orderType);
        return $this;
    }

    public function memberid(string $memberid): self
    {
        $this->instance->setMemberid($memberid);
        return $this;
    }

    public function outTradeNo(string $outTradeNo): self
    {
        $this->instance->setOutTradeNo($outTradeNo);
        return $this;
    }

    public function amount(string $amount): self
    {
        $this->instance->setAmount($amount);
        return $this;
    }

    public function currency(string $currency): self
    {
        $this->instance->setCurrency($currency);
        return $this;
    }

    public function notifyurl(string $notifyurl): self
    {
        $this->instance->setNotifyurl($notifyurl);
        return $this;
    }

    public function remark(string $remark): self
    {
        $this->instance->setRemark($remark);
        return $this;
    }

    public function sign(string $sign): self
    {
        $this->instance->setSign($sign);
        return $this;
    }

    public function firstname(string $firstname): self
    {
        $this->instance->setFirstname($firstname);
        return $this;
    }

    public function payeeCountry(string $payeeCountry): self
    {
        $this->instance->setPayeeCountry($payeeCountry);
        return $this;
    }

    public function payeeaccount(string $payeeaccount): self
    {
        $this->instance->setPayeeaccount($payeeaccount);
        return $this;
    }

    public function bankcode(string $bankcode): self
    {
        $this->instance->setBankcode($bankcode);
        return $this;
    }

    public function bankname(string $bankname): self
    {
        $this->instance->setBankname($bankname);
        return $this;
    }

    public function lastname(?string $lastname): self
    {
        $this->instance->setLastname($lastname);
        return $this;
    }

    public function build(): CreatePayoutRequest
    {
        return CoreHelper::clone($this->instance);
    }
}
