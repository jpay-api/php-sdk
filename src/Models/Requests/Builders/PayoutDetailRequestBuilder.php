<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests\Builders;

use Core\Utils\CoreHelper;
use JPayApiLib\Models\Requests\PayoutDetailRequest;

class PayoutDetailRequestBuilder
{
    /** @var PayoutDetailRequest */
    private $instance;

    private function __construct(PayoutDetailRequest $instance)
    {
        $this->instance = $instance;
    }

    public static function init(): self
    {
        return new self(new PayoutDetailRequest());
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

    public function transactionId(string $transactionId): self
    {
        $this->instance->setTransactionId($transactionId);
        return $this;
    }

    public function sign(string $sign): self
    {
        $this->instance->setSign($sign);
        return $this;
    }

    public function build(): PayoutDetailRequest
    {
        return CoreHelper::clone($this->instance);
    }
}
