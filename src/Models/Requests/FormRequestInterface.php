<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests;

/**
 * Contract for outbound API request models.
 */
interface FormRequestInterface
{
    /**
     * Maps property names to API field keys and required flags.
     *
     * @return array<string, array{key: string, required: bool}>
     */
    public function getFieldMap(): array;

    /**
     * Maps property names to HTTP header names.
     *
     * @return array<string, string>
     */
    public function getHeaderMap(): array;
}
