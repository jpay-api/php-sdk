<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests\Builders;

use Core\Utils\CoreHelper;
use JPayApiLib\Models\Requests\MerchantQueryRequest;

class MerchantQueryRequestBuilder
{
    /** @var MerchantQueryRequest */
    private $instance;

    private function __construct(MerchantQueryRequest $instance)
    {
        $this->instance = $instance;
    }

    public static function init(): self
    {
        return new self(new MerchantQueryRequest());
    }

    public function memberid(string $memberid): self
    {
        $this->instance->setMemberid($memberid);
        return $this;
    }

    public function sign(string $sign): self
    {
        $this->instance->setSign($sign);
        return $this;
    }

    public function build(): MerchantQueryRequest
    {
        return CoreHelper::clone($this->instance);
    }
}
