<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests\Builders;

use Core\Utils\CoreHelper;
use JPayApiLib\Models\Requests\SubscriptionsCancelRequest;

class SubscriptionsCancelRequestBuilder
{
    /** @var SubscriptionsCancelRequest */
    private $instance;

    private function __construct(SubscriptionsCancelRequest $instance)
    {
        $this->instance = $instance;
    }

    public static function init(): self
    {
        return new self(new SubscriptionsCancelRequest());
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

    public function build(): SubscriptionsCancelRequest
    {
        return CoreHelper::clone($this->instance);
    }
}
