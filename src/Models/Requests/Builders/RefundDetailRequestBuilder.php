<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests\Builders;

use Core\Utils\CoreHelper;
use JPayApiLib\Models\Requests\RefundDetailRequest;

class RefundDetailRequestBuilder
{
    /** @var RefundDetailRequest */
    private $instance;

    private function __construct(RefundDetailRequest $instance)
    {
        $this->instance = $instance;
    }

    public static function init(): self
    {
        return new self(new RefundDetailRequest());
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

    public function refundOrderid(?string $refundOrderid): self
    {
        $this->instance->setRefundOrderid($refundOrderid);
        return $this;
    }

    public function build(): RefundDetailRequest
    {
        return CoreHelper::clone($this->instance);
    }
}
