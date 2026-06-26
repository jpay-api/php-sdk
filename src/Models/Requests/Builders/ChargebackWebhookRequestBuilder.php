<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests\Builders;

use Core\Utils\CoreHelper;
use JPayApiLib\Models\Requests\ChargebackWebhookRequest;

class ChargebackWebhookRequestBuilder
{
    /** @var ChargebackWebhookRequest */
    private $instance;

    private function __construct(ChargebackWebhookRequest $instance)
    {
        $this->instance = $instance;
    }

    public static function init(): self
    {
        return new self(new ChargebackWebhookRequest());
    }

    public function memberid(?string $memberid): self
    {
        $this->instance->setMemberid($memberid);
        return $this;
    }

    public function orderid(?string $orderid): self
    {
        $this->instance->setOrderid($orderid);
        return $this;
    }

    public function transactionId(?string $transactionId): self
    {
        $this->instance->setTransactionId($transactionId);
        return $this;
    }

    public function amount(?string $amount): self
    {
        $this->instance->setAmount($amount);
        return $this;
    }

    public function refundOrderid(?string $refundOrderid): self
    {
        $this->instance->setRefundOrderid($refundOrderid);
        return $this;
    }

    public function refundAmount(?string $refundAmount): self
    {
        $this->instance->setRefundAmount($refundAmount);
        return $this;
    }

    public function alertDatetime(?string $alertDatetime): self
    {
        $this->instance->setAlertDatetime($alertDatetime);
        return $this;
    }

    public function alertType(?string $alertType): self
    {
        $this->instance->setAlertType($alertType);
        return $this;
    }

    public function alertContent(?string $alertContent): self
    {
        $this->instance->setAlertContent($alertContent);
        return $this;
    }

    public function alertStatus(?string $alertStatus): self
    {
        $this->instance->setAlertStatus($alertStatus);
        return $this;
    }

    public function sign(?string $sign): self
    {
        $this->instance->setSign($sign);
        return $this;
    }

    public function build(): ChargebackWebhookRequest
    {
        return CoreHelper::clone($this->instance);
    }
}
