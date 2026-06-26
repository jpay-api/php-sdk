<?php

declare(strict_types=1);

namespace JPayApiLib\Utils;

use Core\Request\Parameters\FormParam;
use Core\Request\Parameters\HeaderParam;
use Core\Request\Parameters\QueryParam;
use JPayApiLib\Models\Requests\FormRequestInterface;
use JPayApiLib\Models\Requests\DynamicSignableRequestInterface;
use JPayApiLib\Models\Requests\SignableRequestInterface;

/**
 * Converts request models into APIMatic parameter objects.
 */
class FormRequestHelper
{
    /**
     * @return array<int, FormParam>
     */
    public static function toFormParams(FormRequestInterface $request): array
    {
        $params = [];
        foreach ($request->getFieldMap() as $property => $meta) {
            $getter = 'get' . ucfirst($property);
            if (!method_exists($request, $getter)) {
                continue;
            }
            $value = $request->$getter();

            if (!empty($meta['expand']) && is_array($value)) {
                foreach ($meta['expand'] as $subKey => $apiKey) {
                    $subValue = $value[$subKey] ?? null;
                    if ($subValue === null || $subValue === '') {
                        continue;
                    }
                    $params[] = FormParam::init($apiKey, (string) $subValue);
                }
                continue;
            }

            if (($meta['transform'] ?? null) === 'json' && is_array($value)) {
                if ($value === []) {
                    continue;
                }
                $value = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }

            if ($value === null || $value === '') {
                continue;
            }

            $param = FormParam::init($meta['key'], $value);
            if ($meta['required']) {
                $param->required();
            }
            $params[] = $param;
        }
        return $params;
    }

    /**
     * Auto-fill MD5 signature when not already provided.
     */
    public static function applyAutoSignature(SignableRequestInterface $request, string $apiKey): void
    {
        $current = $request->getSignatureValue();
        if ($current !== null && $current !== '') {
            return;
        }

        $signParams = self::collectSignParams($request);
        $request->setSignatureValue(Md5SignatureHelper::generate($signParams, $apiKey));
    }

    /**
     * @return array<string, string>
     */
    private static function collectSignParams(SignableRequestInterface $request): array
    {
        $signParams = [];
        $signProperty = $request->getSignPropertyName();
        $useAllNonEmptyFields = $request instanceof DynamicSignableRequestInterface;

        foreach ($request->getFieldMap() as $property => $meta) {
            if ($property === $signProperty) {
                continue;
            }
            if (!$useAllNonEmptyFields && empty($meta['sign'])) {
                continue;
            }

            $getter = 'get' . ucfirst($property);
            if (!method_exists($request, $getter)) {
                continue;
            }
            $value = $request->$getter();
            if ($value !== null && $value !== '') {
                $signParams[$meta['key']] = (string) $value;
            }
        }

        return $signParams;
    }

    /**
     * Build a request model from inbound query/form parameters.
     *
     * @param class-string<FormRequestInterface> $className
     * @param array<string, scalar|null>         $input
     */
    public static function createFromInput(string $className, array $input): FormRequestInterface
    {
        if (!is_subclass_of($className, FormRequestInterface::class)) {
            throw new \InvalidArgumentException(
                sprintf('Class %s must implement %s.', $className, FormRequestInterface::class)
            );
        }

        /** @var FormRequestInterface $instance */
        $instance = new $className();

        foreach ($instance->getFieldMap() as $property => $meta) {
            $key = $meta['key'];
            if (!array_key_exists($key, $input)) {
                continue;
            }

            $value = $input[$key];
            if ($value === null || $value === '') {
                continue;
            }

            $setter = 'set' . ucfirst($property);
            if (!method_exists($instance, $setter)) {
                continue;
            }

            $instance->$setter(is_scalar($value) ? (string) $value : $value);
        }

        return $instance;
    }

    /**
     * Verify inbound MD5 signature on a signable request model.
     */
    public static function verifySignature(SignableRequestInterface $request, string $apiKey): void
    {
        $provided = $request->getSignatureValue();
        if ($provided === null || $provided === '') {
            throw new \JPayApiLib\Exceptions\SignatureVerificationException('Missing webhook signature.');
        }

        $signParams = self::collectSignParams($request);
        $expected = Md5SignatureHelper::generate($signParams, $apiKey);
        if (!hash_equals($expected, strtoupper($provided))) {
            throw new \JPayApiLib\Exceptions\SignatureVerificationException('Invalid webhook signature.');
        }
    }

    /**
     * @return array<int, HeaderParam>
     */
    public static function toHeaderParams(FormRequestInterface $request): array
    {
        $params = [];
        foreach ($request->getHeaderMap() as $property => $headerName) {
            $getter = 'get' . ucfirst($property);
            if (!method_exists($request, $getter)) {
                continue;
            }
            $value = $request->$getter();
            if ($value !== null) {
                $params[] = HeaderParam::init($headerName, $value)->required();
            }
        }
        return $params;
    }

    /**
     * @return array<int, QueryParam>
     */
    public static function toQueryParams(FormRequestInterface $request): array
    {
        $params = [];
        foreach ($request->getFieldMap() as $property => $meta) {
            $getter = 'get' . ucfirst($property);
            if (!method_exists($request, $getter)) {
                continue;
            }
            $value = $request->$getter();
            $param = QueryParam::init($meta['key'], $value);
            if ($meta['required']) {
                $param->required();
            }
            $params[] = $param;
        }
        return $params;
    }
}
