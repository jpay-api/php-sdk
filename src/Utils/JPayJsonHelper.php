<?php

declare(strict_types=1);

namespace JPayApiLib\Utils;

use Core\Utils\JsonHelper;

/**
 * JSON helper that tolerates double-encoded JSON response bodies from the API.
 */
class JPayJsonHelper extends JsonHelper
{
    /**
     * @param mixed $value
     *
     * @return mixed
     */
    public function mapClass($value, string $classname, int $dimension = 0)
    {
        return parent::mapClass(self::normalizeDecodedBody($value), $classname, $dimension);
    }

    /**
     * @param mixed $value
     *
     * @return mixed
     */
    public function mapTypes($value, string $typeGroup, array $deserializers = [])
    {
        return parent::mapTypes(self::normalizeDecodedBody($value), $typeGroup, $deserializers);
    }

    /**
     * Decode JSON strings until an object or array is reached.
     *
     * Some J-Pay endpoints return JSON objects wrapped in an extra JSON string layer.
     *
     * @param mixed $value
     *
     * @return mixed
     */
    public static function normalizeDecodedBody($value)
    {
        while (is_string($value)) {
            $trimmed = trim($value);
            if ($trimmed === '') {
                break;
            }

            $decoded = json_decode($trimmed);
            if (json_last_error() !== JSON_ERROR_NONE) {
                break;
            }

            if (!is_string($decoded) && !is_object($decoded) && !is_array($decoded)) {
                break;
            }

            $value = $decoded;
        }

        return $value;
    }
}
