<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests;

class OrderUpdateRequest implements FormRequestInterface
{
    /** @var string|null */
    private $payMemberid;

    /** @var string|null */
    private $proofFileId;

    /** @var string|null */
    private $sign;

    /** @var ?string|null */
    private $payOrderid;

    /** @var ?string|null */
    private $transactionId;

    /** @var array<string, array{key: string, required: bool}> */
    private const FIELD_MAP = [
            'payMemberid' => ['key' => 'pay_memberid', 'required' => true],
            'proofFileId' => ['key' => 'proof_file_id', 'required' => true],
            'sign' => ['key' => 'sign', 'required' => true],
            'payOrderid' => ['key' => 'pay_orderid', 'required' => false],
            'transactionId' => ['key' => 'transaction_id', 'required' => false],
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

    public function getPayMemberid(): string
    {
        return $this->payMemberid;
    }

    public function getProofFileId(): string
    {
        return $this->proofFileId;
    }

    public function getSign(): string
    {
        return $this->sign;
    }

    public function getPayOrderid(): ?string
    {
        return $this->payOrderid;
    }

    public function getTransactionId(): ?string
    {
        return $this->transactionId;
    }

    public function setPayMemberid(string $payMemberid): void
    {
        $this->payMemberid = $payMemberid;
    }

    public function setProofFileId(string $proofFileId): void
    {
        $this->proofFileId = $proofFileId;
    }

    public function setSign(string $sign): void
    {
        $this->sign = $sign;
    }

    public function setPayOrderid(?string $payOrderid): void
    {
        $this->payOrderid = $payOrderid;
    }

    public function setTransactionId(?string $transactionId): void
    {
        $this->transactionId = $transactionId;
    }
}
