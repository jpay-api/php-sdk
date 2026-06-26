<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests;

class PersonCreateRequest implements SignableRequestInterface
{
    use SignableRequestTrait;

    /** @var string|null */
    private $memberid;

    /** @var string|null */
    private $idNumber;

    /** @var string|null */
    private $firstName;

    /** @var string|null */
    private $lastName;

    /** @var string|null */
    private $birthday;

    /** @var string|null */
    private $phone;

    /** @var string|null */
    private $percentOwnership;

    /** @var string|null */
    private $certIssueDate;

    /** @var string|null */
    private $sign;

    /** @var ?string|null */
    private $certExpireDate;

    /** @var ?string|null */
    private $title;

    /** @var array<string, array{key: string, required: bool, sign?: bool}> */
    private const FIELD_MAP = [
            'memberid' => ['key' => 'memberid', 'required' => true, 'sign' => true],
            'idNumber' => ['key' => 'id_number', 'required' => true, 'sign' => true],
            'firstName' => ['key' => 'first_name', 'required' => true, 'sign' => true],
            'lastName' => ['key' => 'last_name', 'required' => true, 'sign' => true],
            'birthday' => ['key' => 'birthday', 'required' => true, 'sign' => true],
            'phone' => ['key' => 'phone', 'required' => true, 'sign' => true],
            'percentOwnership' => ['key' => 'percent_ownership', 'required' => true, 'sign' => true],
            'certIssueDate' => ['key' => 'cert_issue_date', 'required' => true, 'sign' => true],
            'sign' => ['key' => 'sign', 'required' => true],
            'certExpireDate' => ['key' => 'cert_expire_date', 'required' => false],
            'title' => ['key' => 'title', 'required' => false],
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

    public function getIdNumber(): string
    {
        return $this->idNumber;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getBirthday(): string
    {
        return $this->birthday;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function getPercentOwnership(): string
    {
        return $this->percentOwnership;
    }

    public function getCertIssueDate(): string
    {
        return $this->certIssueDate;
    }

    public function getSign(): ?string
    {
        return $this->sign;
    }

    public function getCertExpireDate(): ?string
    {
        return $this->certExpireDate;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setMemberid(string $memberid): void
    {
        $this->memberid = $memberid;
    }

    public function setIdNumber(string $idNumber): void
    {
        $this->idNumber = $idNumber;
    }

    public function setFirstName(string $firstName): void
    {
        $this->firstName = $firstName;
    }

    public function setLastName(string $lastName): void
    {
        $this->lastName = $lastName;
    }

    public function setBirthday(string $birthday): void
    {
        $this->birthday = $birthday;
    }

    public function setPhone(string $phone): void
    {
        $this->phone = $phone;
    }

    public function setPercentOwnership(string $percentOwnership): void
    {
        $this->percentOwnership = $percentOwnership;
    }

    public function setCertIssueDate(string $certIssueDate): void
    {
        $this->certIssueDate = $certIssueDate;
    }

    public function setSign(string $sign): void
    {
        $this->sign = $sign;
    }

    public function setCertExpireDate(?string $certExpireDate): void
    {
        $this->certExpireDate = $certExpireDate;
    }

    public function setTitle(?string $title): void
    {
        $this->title = $title;
    }
}
