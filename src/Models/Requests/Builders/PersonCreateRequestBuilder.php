<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests\Builders;

use Core\Utils\CoreHelper;
use JPayApiLib\Models\Requests\PersonCreateRequest;

class PersonCreateRequestBuilder
{
    /** @var PersonCreateRequest */
    private $instance;

    private function __construct(PersonCreateRequest $instance)
    {
        $this->instance = $instance;
    }

    public static function init(): self
    {
        return new self(new PersonCreateRequest());
    }

    public function memberid(string $memberid): self
    {
        $this->instance->setMemberid($memberid);
        return $this;
    }

    public function idNumber(string $idNumber): self
    {
        $this->instance->setIdNumber($idNumber);
        return $this;
    }

    public function firstName(string $firstName): self
    {
        $this->instance->setFirstName($firstName);
        return $this;
    }

    public function lastName(string $lastName): self
    {
        $this->instance->setLastName($lastName);
        return $this;
    }

    public function birthday(string $birthday): self
    {
        $this->instance->setBirthday($birthday);
        return $this;
    }

    public function phone(string $phone): self
    {
        $this->instance->setPhone($phone);
        return $this;
    }

    public function percentOwnership(string $percentOwnership): self
    {
        $this->instance->setPercentOwnership($percentOwnership);
        return $this;
    }

    public function certIssueDate(string $certIssueDate): self
    {
        $this->instance->setCertIssueDate($certIssueDate);
        return $this;
    }

    public function sign(string $sign): self
    {
        $this->instance->setSign($sign);
        return $this;
    }

    public function certExpireDate(?string $certExpireDate): self
    {
        $this->instance->setCertExpireDate($certExpireDate);
        return $this;
    }

    public function title(?string $title): self
    {
        $this->instance->setTitle($title);
        return $this;
    }

    public function build(): PersonCreateRequest
    {
        return CoreHelper::clone($this->instance);
    }
}
