<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests\Builders;

use Core\Utils\CoreHelper;
use JPayApiLib\Models\Requests\MerchantListRequest;

class MerchantListRequestBuilder
{
    /** @var MerchantListRequest */
    private $instance;

    private function __construct(MerchantListRequest $instance)
    {
        $this->instance = $instance;
    }

    public static function init(): self
    {
        return new self(new MerchantListRequest());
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

    public function build(): MerchantListRequest
    {
        return CoreHelper::clone($this->instance);
    }
}
