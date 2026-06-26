<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests\Builders;

use Core\Utils\CoreHelper;
use JPayApiLib\Models\Requests\PayoutWebhookRequest;

class PayoutWebhookRequestBuilder
{
    /** @var PayoutWebhookRequest */
    private $instance;

    private function __construct(PayoutWebhookRequest $instance)
    {
        $this->instance = $instance;
    }

    public static function init(): self
    {
        return new self(new PayoutWebhookRequest());
    }

    public function memberid(?string $memberid): self
    {
        $this->instance->setMemberid($memberid);
        return $this;
    }

    public function outTradeNo(?string $outTradeNo): self
    {
        $this->instance->setOutTradeNo($outTradeNo);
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

    public function actualamount(?string $actualamount): self
    {
        $this->instance->setActualamount($actualamount);
        return $this;
    }

    public function originalAmount(?string $originalAmount): self
    {
        $this->instance->setOriginalAmount($originalAmount);
        return $this;
    }

    public function datetime(?int $datetime): self
    {
        $this->instance->setDatetime($datetime);
        return $this;
    }

    public function transferMessage(?string $transferMessage): self
    {
        $this->instance->setTransferMessage($transferMessage);
        return $this;
    }

    public function status(?string $status): self
    {
        $this->instance->setStatus($status);
        return $this;
    }

    public function sign(?string $sign): self
    {
        $this->instance->setSign($sign);
        return $this;
    }

    public function build(): PayoutWebhookRequest
    {
        return CoreHelper::clone($this->instance);
    }
}
