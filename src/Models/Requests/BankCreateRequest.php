<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests;

class BankCreateRequest implements SignableRequestInterface
{
    use SignableRequestTrait;

    /** @var string|null */
    private $memberid;

    /** @var string|null */
    private $type;

    /** @var string|null */
    private $bankName;

    /** @var string|null */
    private $account;

    /** @var string|null */
    private $sign;

    /** @var ?string|null */
    private $subbranch;

    /** @var ?string|null */
    private $address;

    /** @var ?string|null */
    private $swiftCode;

    /** @var ?string|null */
    private $remark;

    /** @var array<string, array{key: string, required: bool, sign?: bool}> */
    private const FIELD_MAP = [
            'memberid' => ['key' => 'memberid', 'required' => true, 'sign' => true],
            'type' => ['key' => 'type', 'required' => true, 'sign' => true],
            'bankName' => ['key' => 'bank_name', 'required' => true, 'sign' => true],
            'account' => ['key' => 'account', 'required' => true, 'sign' => true],
            'sign' => ['key' => 'sign', 'required' => true],
            'subbranch' => ['key' => 'subbranch', 'required' => false],
            'address' => ['key' => 'address', 'required' => false],
            'swiftCode' => ['key' => 'swift_code', 'required' => false],
            'remark' => ['key' => 'remark', 'required' => false],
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

    public function getType(): string
    {
        return $this->type;
    }

    public function getBankName(): string
    {
        return $this->bankName;
    }

    public function getAccount(): string
    {
        return $this->account;
    }

    public function getSign(): ?string
    {
        return $this->sign;
    }

    public function getSubbranch(): ?string
    {
        return $this->subbranch;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function getSwiftCode(): ?string
    {
        return $this->swiftCode;
    }

    public function getRemark(): ?string
    {
        return $this->remark;
    }

    public function setMemberid(string $memberid): void
    {
        $this->memberid = $memberid;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function setBankName(string $bankName): void
    {
        $this->bankName = $bankName;
    }

    public function setAccount(string $account): void
    {
        $this->account = $account;
    }

    public function setSign(string $sign): void
    {
        $this->sign = $sign;
    }

    public function setSubbranch(?string $subbranch): void
    {
        $this->subbranch = $subbranch;
    }

    public function setAddress(?string $address): void
    {
        $this->address = $address;
    }

    public function setSwiftCode(?string $swiftCode): void
    {
        $this->swiftCode = $swiftCode;
    }

    public function setRemark(?string $remark): void
    {
        $this->remark = $remark;
    }
}
