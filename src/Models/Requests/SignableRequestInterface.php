<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests;

/**
 * Request models that support automatic MD5 signature generation.
 */
interface SignableRequestInterface extends FormRequestInterface
{
    /**
     * Request model property name holding the signature (e.g. payMd5Sign, sign).
     */
    public function getSignPropertyName(): string;

    public function getSignatureValue(): ?string;

    public function setSignatureValue(string $signature): void;
}
