<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests\Builders;

use Core\Utils\CoreHelper;
use JPayApiLib\Models\Requests\BankUpdateRequest;

class BankUpdateRequestBuilder
{
    /** @var BankUpdateRequest */
    private $instance;

    private function __construct(BankUpdateRequest $instance)
    {
        $this->instance = $instance;
    }

    public static function init(): self
    {
        return new self(new BankUpdateRequest());
    }

    public function memberid(string $memberid): self
    {
        $this->instance->setMemberid($memberid);
        return $this;
    }

    public function id(string $id): self
    {
        $this->instance->setId($id);
        return $this;
    }

    public function sign(string $sign): self
    {
        $this->instance->setSign($sign);
        return $this;
    }

    public function bankName(?string $bankName): self
    {
        $this->instance->setBankName($bankName);
        return $this;
    }

    public function account(?string $account): self
    {
        $this->instance->setAccount($account);
        return $this;
    }

    public function subbranch(?string $subbranch): self
    {
        $this->instance->setSubbranch($subbranch);
        return $this;
    }

    public function address(?string $address): self
    {
        $this->instance->setAddress($address);
        return $this;
    }

    public function swiftCode(?string $swiftCode): self
    {
        $this->instance->setSwiftCode($swiftCode);
        return $this;
    }

    public function remark(?string $remark): self
    {
        $this->instance->setRemark($remark);
        return $this;
    }

    public function build(): BankUpdateRequest
    {
        return CoreHelper::clone($this->instance);
    }
}
