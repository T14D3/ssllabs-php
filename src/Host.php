<?php

namespace T14D3\SSLLabs;

use JMS\Serializer\Annotation as Serializer;

#[Serializer\AccessType(type: "public_method")]
class Host
{
    #[Serializer\Accessor(getter: "getHost", setter: "setHost")]
    #[Serializer\SerializedName("host")]
    #[Serializer\Type("string")]
    private string $host = '';

    #[Serializer\Accessor(getter: "getPort", setter: "setPort")]
    #[Serializer\SerializedName("port")]
    #[Serializer\Type("integer")]
    private int $port = 0;

    #[Serializer\Accessor(getter: "getProtocol", setter: "setProtocol")]
    #[Serializer\SerializedName("protocol")]
    #[Serializer\Type("string")]
    private string $protocol = '';

    #[Serializer\Accessor(getter: "getIsPublic", setter: "setIsPublic")]
    #[Serializer\SerializedName("isPublic")]
    #[Serializer\Type("boolean")]
    private bool $isPublic = false;

    #[Serializer\Accessor(getter: "getStatus", setter: "setStatus")]
    #[Serializer\SerializedName("status")]
    #[Serializer\Type("string")]
    private string $status = '';

    #[Serializer\Accessor(getter: "getStatusMessage", setter: "setStatusMessage")]
    #[Serializer\SerializedName("statusMessage")]
    #[Serializer\Type("string")]
    private string $statusMessage = '';

    #[Serializer\Accessor(getter: "getStartTime", setter: "setStartTime")]
    #[Serializer\SerializedName("startTime")]
    #[Serializer\Type("integer")]
    private int $startTime = 0;

    #[Serializer\Accessor(getter: "getTestTime", setter: "setTestTime")]
    #[Serializer\SerializedName("testTime")]
    #[Serializer\Type("integer")]
    private int $testTime = 0;

    #[Serializer\Accessor(getter: "getEngineVersion", setter: "setEngineVersion")]
    #[Serializer\SerializedName("engineVersion")]
    #[Serializer\Type("string")]
    private string $engineVersion = '';

    #[Serializer\Accessor(getter: "getCriteriaVersion", setter: "setCriteriaVersion")]
    #[Serializer\SerializedName("criteriaVersion")]
    #[Serializer\Type("string")]
    private string $criteriaVersion = '';

    #[Serializer\Accessor(getter: "getCacheExpiryTime", setter: "setCacheExpiryTime")]
    #[Serializer\SerializedName("cacheExpiryTime")]
    #[Serializer\Type("integer")]
    private int $cacheExpiryTime = 0;

    #[Serializer\Accessor(getter: "getEndpoints", setter: "setEndpoints")]
    #[Serializer\SerializedName("endpoints")]
    #[Serializer\Type("array<T14D3\SSLLabs\Endpoint>")]
    private array $endpoints = [];

    #[Serializer\Accessor(getter: "getCertHostnames", setter: "setCertHostnames")]
    #[Serializer\SerializedName("certHostnames")]
    #[Serializer\Type("array<string>")]
    private array $certHostnames = [];

    public function __construct() {}

    public function getHost(): string { return $this->host; }
    public function setHost(string $host): static { $this->host = $host; return $this; }

    public function getPort(): int { return $this->port; }
    public function setPort(int $port): static { $this->port = $port; return $this; }

    public function getProtocol(): string { return $this->protocol; }
    public function setProtocol(string $protocol): static { $this->protocol = $protocol; return $this; }

    public function getIsPublic(): bool { return $this->isPublic; }
    public function setIsPublic(bool $isPublic): static { $this->isPublic = $isPublic; return $this; }

    public function getStatus(): string { return $this->status; }
    public function setStatus(string $status): static { $this->status = $status; return $this; }

    public function getStatusMessage(): string { return $this->statusMessage; }
    public function setStatusMessage(string $statusMessage): static { $this->statusMessage = $statusMessage; return $this; }

    public function getStartTime(): int { return $this->startTime; }
    public function setStartTime(int $startTime): static { $this->startTime = $startTime; return $this; }

    public function getTestTime(): int { return $this->testTime; }
    public function setTestTime(int $testTime): static { $this->testTime = $testTime; return $this; }

    public function getEngineVersion(): string { return $this->engineVersion; }
    public function setEngineVersion(string $engineVersion): static { $this->engineVersion = $engineVersion; return $this; }

    public function getCriteriaVersion(): string { return $this->criteriaVersion; }
    public function setCriteriaVersion(string $criteriaVersion): static { $this->criteriaVersion = $criteriaVersion; return $this; }

    public function getCacheExpiryTime(): int { return $this->cacheExpiryTime; }
    public function setCacheExpiryTime(int $cacheExpiryTime): static { $this->cacheExpiryTime = $cacheExpiryTime; return $this; }

    public function getEndpoints(): array { return $this->endpoints; }
    public function setEndpoints(array $endpoints): static { $this->endpoints = $endpoints; return $this; }

    public function getCertHostnames(): array { return $this->certHostnames; }
    public function setCertHostnames(array $certHostnames): static { $this->certHostnames = $certHostnames; return $this; }
}
