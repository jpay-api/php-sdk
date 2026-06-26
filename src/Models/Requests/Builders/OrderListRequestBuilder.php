<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests\Builders;

use Core\Utils\CoreHelper;
use JPayApiLib\Models\Requests\OrderListRequest;

class OrderListRequestBuilder
{
    /** @var OrderListRequest */
    private $instance;

    private function __construct(OrderListRequest $instance)
    {
        $this->instance = $instance;
    }

    public static function init(): self
    {
        return new self(new OrderListRequest());
    }

    public function payMemberid(string $payMemberid): self
    {
        $this->instance->setPayMemberid($payMemberid);
        return $this;
    }

    public function sign(string $sign): self
    {
        $this->instance->setSign($sign);
        return $this;
    }

    public function page(?string $page): self
    {
        $this->instance->setPage($page);
        return $this;
    }

    public function size(?string $size): self
    {
        $this->instance->setSize($size);
        return $this;
    }

    public function payApplydateStart(?string $payApplydateStart): self
    {
        $this->instance->setPayApplydateStart($payApplydateStart);
        return $this;
    }

    public function payApplydateEnd(?string $payApplydateEnd): self
    {
        $this->instance->setPayApplydateEnd($payApplydateEnd);
        return $this;
    }

    public function build(): OrderListRequest
    {
        return CoreHelper::clone($this->instance);
    }
}
