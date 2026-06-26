<?php

declare(strict_types=1);

namespace JPayApiLib\Exceptions;

/**
 * Thrown when an inbound webhook signature fails verification.
 */
class SignatureVerificationException extends \RuntimeException
{
}
