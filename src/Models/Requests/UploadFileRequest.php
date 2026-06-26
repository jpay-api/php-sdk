<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests;

use JPayApiLib\Utils\FileWrapper;

class UploadFileRequest implements SignableRequestInterface
{
    use SignableRequestTrait;

    /** @var string|null */
    private $memberid;

    /** @var FileWrapper|null */
    private $file;

    /** @var string|null */
    private $sign;

    /** @var array<string, array{key: string, required: bool, sign?: bool}> */
    private const FIELD_MAP = [
            'memberid' => ['key' => 'memberid', 'required' => true, 'sign' => true],
            'file' => ['key' => 'file', 'required' => true],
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

    public function getMemberid(): string
    {
        return $this->memberid;
    }

    public function getFile(): FileWrapper
    {
        return $this->file;
    }

    public function getSign(): ?string
    {
        return $this->sign;
    }

    public function setMemberid(string $memberid): void
    {
        $this->memberid = $memberid;
    }

    public function setFile(FileWrapper $file): void
    {
        $this->file = $file;
    }

    public function setSign(string $sign): void
    {
        $this->sign = $sign;
    }
}
