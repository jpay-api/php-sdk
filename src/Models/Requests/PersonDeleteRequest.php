<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests;

class PersonDeleteRequest implements SignableRequestInterface
{
    use SignableRequestTrait;

    /** @var string|null */
    private $personId;

    /** @var string|null */
    private $sign;

    /** @var array<string, array{key: string, required: bool, sign?: bool}> */
    private const FIELD_MAP = [
            'personId' => ['key' => 'person_id', 'required' => true, 'sign' => true],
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

    public function getPersonId(): string
    {
        return $this->personId;
    }

    public function getSign(): ?string
    {
        return $this->sign;
    }

    public function setPersonId(string $personId): void
    {
        $this->personId = $personId;
    }

    public function setSign(string $sign): void
    {
        $this->sign = $sign;
    }
}
