<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests\Builders;

use Core\Utils\CoreHelper;
use JPayApiLib\Models\Requests\PaymentWebhookRequest;

class PaymentWebhookRequestBuilder
{
    /** @var PaymentWebhookRequest */
    private $instance;

    private function __construct(PaymentWebhookRequest $instance)
    {
        $this->instance = $instance;
    }

    public static function init(): self
    {
        return new self(new PaymentWebhookRequest());
    }

    public function memberid(string $memberid): self
    {
        $this->instance->setMemberid($memberid);
        return $this;
    }

    public function orderid(string $orderid): self
    {
        $this->instance->setOrderid($orderid);
        return $this;
    }

    public function amount(string $amount): self
    {
        $this->instance->setAmount($amount);
        return $this;
    }

    public function trueAmount(string $trueAmount): self
    {
        $this->instance->setTrueAmount($trueAmount);
        return $this;
    }

    public function transactionId(string $transactionId): self
    {
        $this->instance->setTransactionId($transactionId);
        return $this;
    }

    public function returncode(string $returncode): self
    {
        $this->instance->setReturncode($returncode);
        return $this;
    }

    public function datetime(string $datetime): self
    {
        $this->instance->setDatetime($datetime);
        return $this;
    }

    public function sign(string $sign): self
    {
        $this->instance->setSign($sign);
        return $this;
    }

    public function currency(?string $currency): self
    {
        $this->instance->setCurrency($currency);
        return $this;
    }

    public function attach(?string $attach): self
    {
        $this->instance->setAttach($attach);
        return $this;
    }

    public function build(): PaymentWebhookRequest
    {
        return CoreHelper::clone($this->instance);
    }
}
