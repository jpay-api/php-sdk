<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests\Builders;

use Core\Utils\CoreHelper;
use JPayApiLib\Models\Requests\PersonDeleteRequest;

class PersonDeleteRequestBuilder
{
    /** @var PersonDeleteRequest */
    private $instance;

    private function __construct(PersonDeleteRequest $instance)
    {
        $this->instance = $instance;
    }

    public static function init(): self
    {
        return new self(new PersonDeleteRequest());
    }

    public function personId(string $personId): self
    {
        $this->instance->setPersonId($personId);
        return $this;
    }

    public function sign(string $sign): self
    {
        $this->instance->setSign($sign);
        return $this;
    }

    public function build(): PersonDeleteRequest
    {
        return CoreHelper::clone($this->instance);
    }
}
