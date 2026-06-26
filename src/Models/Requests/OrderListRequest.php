<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests;

class OrderListRequest implements SignableRequestInterface
{
    use SignableRequestTrait;

    /** @var string|null */
    private $payMemberid;

    /** @var string|null */
    private $sign;

    /** @var ?string|null */
    private $page;

    /** @var ?string|null */
    private $size;

    /** @var ?string|null */
    private $payApplydateStart;

    /** @var ?string|null */
    private $payApplydateEnd;

    /** @var array<string, array{key: string, required: bool, sign?: bool}> */
    private const FIELD_MAP = [
            'payMemberid' => ['key' => 'pay_memberid', 'required' => true, 'sign' => true],
            'sign' => ['key' => 'sign', 'required' => true],
            'page' => ['key' => 'page', 'required' => false, 'sign' => true],
            'size' => ['key' => 'size', 'required' => false, 'sign' => true],
            'payApplydateStart' => ['key' => 'pay_applydate_start', 'required' => false, 'sign' => true],
            'payApplydateEnd' => ['key' => 'pay_applydate_end', 'required' => false, 'sign' => true],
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

    public function getPayMemberid(): string
    {
        return $this->payMemberid;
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

    public function getPayApplydateStart(): ?string
    {
        return $this->payApplydateStart;
    }

    public function getPayApplydateEnd(): ?string
    {
        return $this->payApplydateEnd;
    }

    public function setPayMemberid(string $payMemberid): void
    {
        $this->payMemberid = $payMemberid;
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

    public function setPayApplydateStart(?string $payApplydateStart): void
    {
        $this->payApplydateStart = $payApplydateStart;
    }

    public function setPayApplydateEnd(?string $payApplydateEnd): void
    {
        $this->payApplydateEnd = $payApplydateEnd;
    }
}
