<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests;

class MerchantListRequest implements SignableRequestInterface
{
    use SignableRequestTrait;

    /** @var string|null */
    private $sign;

    /** @var ?string|null */
    private $page;

    /** @var ?string|null */
    private $size;

    /** @var array<string, array{key: string, required: bool, sign?: bool}> */
    private const FIELD_MAP = [
            'sign' => ['key' => 'sign', 'required' => true],
            'page' => ['key' => 'page', 'required' => false, 'sign' => true],
            'size' => ['key' => 'size', 'required' => false, 'sign' => true],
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

    public function getSign(): ?string
    {
        return $this->sign;
    }

    public function getPage(): ?string
    {
        return $this->page;
    }

    public function getSize(): ?string
    {
        return $this->size;
    }

    public function setSign(string $sign): void
    {
        $this->sign = $sign;
    }

    public function setPage(?string $page): void
    {
        $this->page = $page;
    }

    public function setSize(?string $size): void
    {
        $this->size = $size;
    }
}
