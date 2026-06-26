<?php

declare(strict_types=1);

namespace JPayApiLib\Utils;

/**
 * J-Pay MD5 signature helper.
 *
 * @see https://docs.j-pay.net/docs/start#generate-signature
 */
class Md5SignatureHelper
{
    private const EXCLUDED_FIELDS = ['sign', 'pay_md5sign'];

    /**
     * Generate uppercase MD5 signature from request parameters.
     *
     * @param array<string, scalar|null> $params Parameters participating in signing
     */
    public static function generate(array $params, string $apiKey): string
    {
        $filtered = [];
        foreach ($params as $key => $value) {
            if (in_array($key, self::EXCLUDED_FIELDS, true)) {
                continue;
            }
            if ($value === null || $value === '') {
                continue;
            }
            $filtered[$key] = (string) $value;
        }

        ksort($filtered);

        $parts = [];
        foreach ($filtered as $key => $value) {
            $parts[] = $key . '=' . $value;
        }
        $parts[] = 'key=' . $apiKey;

        return strtoupper(md5(implode('&', $parts)));
    }
}
