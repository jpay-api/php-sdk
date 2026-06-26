<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests;

class MerchantCreateRequest implements SignableRequestInterface
{
    use SignableRequestTrait;

    /** @var string|null */
    private $email;

    /** @var string|null */
    private $country;

    /** @var string|null */
    private $sign;

    /** @var array<string, array{key: string, required: bool, sign?: bool}> */
    private const FIELD_MAP = [
            'email' => ['key' => 'email', 'required' => true, 'sign' => true],
            'country' => ['key' => 'country', 'required' => true, 'sign' => true],
            'sign' => ['key' => 'sign', 'required' => true],
    ];

    /** @var array<string, string> */
    private const HEADER_MAP = [
    ];

    public function getFieldMap(): array
    {
        return self::FIELD_MAP;
    }

    public function getHeaderMap(): array
    {
        return self::HEADER_MAP;
    }

    protected static function signPropertyName(): string
    {
        return 'sign';
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getCountry(): string
    {
        return $this->country;
    }

    public function getSign(): ?string
    {
        return $this->sign;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function setCountry(string $country): void
    {
        $this->country = $country;
    }

    public function setSign(string $sign): void
    {
        $this->sign = $sign;
    }
}
