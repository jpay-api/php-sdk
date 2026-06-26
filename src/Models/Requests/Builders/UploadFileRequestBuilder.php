<?php

declare(strict_types=1);

namespace JPayApiLib\Models\Requests\Builders;

use Core\Utils\CoreHelper;
use JPayApiLib\Models\Requests\UploadFileRequest;
use JPayApiLib\Utils\FileWrapper;

class UploadFileRequestBuilder
{
    /** @var UploadFileRequest */
    private $instance;

    private function __construct(UploadFileRequest $instance)
    {
        $this->instance = $instance;
    }

    public static function init(): self
    {
        return new self(new UploadFileRequest());
    }

    public function memberid(string $memberid): self
    {
        $this->instance->setMemberid($memberid);
        return $this;
    }

    public function file(FileWrapper $file): self
    {
        $this->instance->setFile($file);
        return $this;
    }

    public function sign(string $sign): self
    {
        $this->instance->setSign($sign);
        return $this;
    }

    public function build(): UploadFileRequest
    {
        return CoreHelper::clone($this->instance);
    }
}
