<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests\Builders;

use Core\Utils\CoreHelper;
use JPayApiLib\Models\Requests\PaymentDetailRequest;

class PaymentDetailRequestBuilder
{
    /** @var PaymentDetailRequest */
    private $instance;

    private function __construct(PaymentDetailRequest $instance)
    {
        $this->instance = $instance;
    }

    public static function init(): self
    {
        return new self(new PaymentDetailRequest());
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

    public function payMd5Sign(string $payMd5Sign): self
    {
        $this->instance->setPayMd5Sign($payMd5Sign);
        return $this;
    }

    public function transactionId(?string $transactionId): self
    {
        $this->instance->setTransactionId($transactionId);
        return $this;
    }

    public function build(): PaymentDetailRequest
    {
        return CoreHelper::clone($this->instance);
    }
}
