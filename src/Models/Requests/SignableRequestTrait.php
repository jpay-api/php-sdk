<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests;

/**
 * Shared signature accessors for SignableRequestInterface implementations.
 */
trait SignableRequestTrait
{
    abstract protected static function signPropertyName(): string;

    public function getSignPropertyName(): string
    {
        return static::signPropertyName();
    }

    public function getSignatureValue(): ?string
    {
        $getter = 'get' . ucfirst(static::signPropertyName());

        return $this->$getter();
    }

    public function setSignatureValue(string $signature): void
    {
        $setter = 'set' . ucfirst(static::signPropertyName());
        $this->$setter($signature);
    }
}
