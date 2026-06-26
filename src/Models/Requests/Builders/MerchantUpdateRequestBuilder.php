<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests\Builders;

use Core\Utils\CoreHelper;
use JPayApiLib\Models\Requests\MerchantUpdateRequest;

class MerchantUpdateRequestBuilder
{
    /** @var MerchantUpdateRequest */
    private $instance;

    private function __construct(MerchantUpdateRequest $instance)
    {
        $this->instance = $instance;
    }

    public static function init(): self
    {
        return new self(new MerchantUpdateRequest());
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

    public function build(): MerchantUpdateRequest
    {
        return CoreHelper::clone($this->instance);
    }
}
