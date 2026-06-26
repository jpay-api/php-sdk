<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests\Builders;

use Core\Utils\CoreHelper;
use JPayApiLib\Models\Requests\CallbackRequest;

class CallbackRequestBuilder
{
    /** @var CallbackRequest */
    private $instance;

    private function __construct(CallbackRequest $instance)
    {
        $this->instance = $instance;
    }

    public static function init(): self
    {
        return new self(new CallbackRequest());
    }

    public function paymentStatus(?string $paymentStatus): self
    {
        $this->instance->setPaymentStatus($paymentStatus);
        return $this;
    }

    public function orderId(?string $orderId): self
    {
        $this->instance->setOrderId($orderId);
        return $this;
    }

    public function build(): CallbackRequest
    {
        return CoreHelper::clone($this->instance);
    }
}
