<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests\Builders;

use Core\Utils\CoreHelper;
use JPayApiLib\Models\Requests\OrderUpdateRequest;

class OrderUpdateRequestBuilder
{
    /** @var OrderUpdateRequest */
    private $instance;

    private function __construct(OrderUpdateRequest $instance)
    {
        $this->instance = $instance;
    }

    public static function init(): self
    {
        return new self(new OrderUpdateRequest());
    }

    public function payMemberid(string $payMemberid): self
    {
        $this->instance->setPayMemberid($payMemberid);
        return $this;
    }

    public function proofFileId(string $proofFileId): self
    {
        $this->instance->setProofFileId($proofFileId);
        return $this;
    }

    public function sign(string $sign): self
    {
        $this->instance->setSign($sign);
        return $this;
    }

    public function payOrderid(?string $payOrderid): self
    {
        $this->instance->setPayOrderid($payOrderid);
        return $this;
    }

    public function transactionId(?string $transactionId): self
    {
        $this->instance->setTransactionId($transactionId);
        return $this;
    }

    public function build(): OrderUpdateRequest
    {
        return CoreHelper::clone($this->instance);
    }
}
