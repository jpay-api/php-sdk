<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests\Builders;

use Core\Utils\CoreHelper;
use JPayApiLib\Models\Requests\MerchantCreateRequest;

class MerchantCreateRequestBuilder
{
    /** @var MerchantCreateRequest */
    private $instance;

    private function __construct(MerchantCreateRequest $instance)
    {
        $this->instance = $instance;
    }

    public static function init(): self
    {
        return new self(new MerchantCreateRequest());
    }

    public function email(string $email): self
    {
        $this->instance->setEmail($email);
        return $this;
    }

    public function country(string $country): self
    {
        $this->instance->setCountry($country);
        return $this;
    }

    public function sign(string $sign): self
    {
        $this->instance->setSign($sign);
        return $this;
    }

    public function build(): MerchantCreateRequest
    {
        return CoreHelper::clone($this->instance);
    }
}
