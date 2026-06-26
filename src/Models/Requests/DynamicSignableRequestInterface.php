<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests;

/**
 * Request models whose signature includes all non-empty fields except the signature field.
 *
 * Used when the set of request fields varies by scenario (e.g. payout orderType).
 */
interface DynamicSignableRequestInterface extends SignableRequestInterface
{
}
