<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests\Builders;

use Core\Utils\CoreHelper;
use JPayApiLib\Models\Requests\RefundRequest;

class RefundRequestBuilder
{
    /** @var RefundRequest */
    private $instance;

    private function __construct(RefundRequest $instance)
    {
        $this->instance = $instance;
    }

    public static function init(): self
    {
        return new self(new RefundRequest());
    }

    public function payMemberid(string $payMemberid): self
    {
        $this->instance->setPayMemberid($payMemberid);
        return $this;
    }

    public function transactionId(string $transactionId): self
    {
        $this->instance->setTransactionId($transactionId);
        return $this;
    }

    public function payOrderid(string $payOrderid): self
    {
        $this->instance->setPayOrderid($payOrderid);
        return $this;
    }

    public function currency(string $currency): self
    {
        $this->instance->setCurrency($currency);
        return $this;
    }

    public function payAmount(string $payAmount): self
    {
        $this->instance->setPayAmount($payAmount);
        return $this;
    }

    public function refundAmount(string $refundAmount): self
    {
        $this->instance->setRefundAmount($refundAmount);
        return $this;
    }

    public function refundReason(string $refundReason): self
    {
        $this->instance->setRefundReason($refundReason);
        return $this;
    }

    public function payMd5Sign(string $payMd5Sign): self
    {
        $this->instance->setPayMd5Sign($payMd5Sign);
        return $this;
    }

    public function build(): RefundRequest
    {
        return CoreHelper::clone($this->instance);
    }
}
