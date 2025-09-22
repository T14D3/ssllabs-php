<?php

namespace T14D3\SSLLabs;

use JMS\Serializer\Annotation as Serializer;

#[Serializer\AccessType(type: "public_method")]
class Endpoint
{
    #[Serializer\Accessor(getter: "getIpAddress", setter: "setIpAddress")]
    #[Serializer\SerializedName("ipAddress")]
    #[Serializer\Type("string")]
    private string $ipAddress = '';

    #[Serializer\Accessor(getter: "getServerName", setter: "setServerName")]
    #[Serializer\SerializedName("serverName")]
    #[Serializer\Type("string")]
    private string $serverName = '';

    #[Serializer\Accessor(getter: "getStatusMessage", setter: "setStatusMessage")]
    #[Serializer\SerializedName("statusMessage")]
    #[Serializer\Type("string")]
    private string $statusMessage = '';

    #[Serializer\Accessor(getter: "getStatusDetails", setter: "setStatusDetails")]
    #[Serializer\SerializedName("statusDetails")]
    #[Serializer\Type("string")]
    private string $statusDetails = '';

    #[Serializer\Accessor(getter: "getStatusDetailsMessage", setter: "setStatusDetailsMessage")]
    #[Serializer\SerializedName("statusDetailsMessage")]
    #[Serializer\Type("string")]
    private string $statusDetailsMessage = '';

    #[Serializer\Accessor(getter: "getGrade", setter: "setGrade")]
    #[Serializer\SerializedName("grade")]
    #[Serializer\Type("string")]
    private string $grade = '';

    #[Serializer\Accessor(getter: "getGradeTrustIgnored", setter: "setGradeTrustIgnored")]
    #[Serializer\SerializedName("gradeTrustIgnored")]
    #[Serializer\Type("string")]
    private string $gradeTrustIgnored = '';

    #[Serializer\Accessor(getter: "getHasWarnings", setter: "setHasWarnings")]
    #[Serializer\SerializedName("hasWarnings")]
    #[Serializer\Type("boolean")]
    private bool $hasWarnings = false;

    #[Serializer\Accessor(getter: "getIsExceptional", setter: "setIsExceptional")]
    #[Serializer\SerializedName("isExceptional")]
    #[Serializer\Type("boolean")]
    private bool $isExceptional = false;

    #[Serializer\Accessor(getter: "getProgress", setter: "setProgress")]
    #[Serializer\SerializedName("progress")]
    #[Serializer\Type("integer")]
    private int $progress = 0;

    #[Serializer\Accessor(getter: "getDuration", setter: "setDuration")]
    #[Serializer\SerializedName("duration")]
    #[Serializer\Type("integer")]
    private int $duration = 0;

    #[Serializer\Accessor(getter: "getEta", setter: "setEta")]
    #[Serializer\SerializedName("eta")]
    #[Serializer\Type("integer")]
    private int $eta = 0;

    #[Serializer\Accessor(getter: "getDelegation", setter: "setDelegation")]
    #[Serializer\SerializedName("delegation")]
    #[Serializer\Type("integer")]
    private int $delegation = 0;


    public function __construct()
    {
    }

    public function getIpAddress(): string
    {
        return $this->ipAddress;
    }

    public function setIpAddress(string $ipAddress): static
    {
        $this->ipAddress = $ipAddress;
        return $this;
    }

    public function getServerName(): string
    {
        return $this->serverName;
    }

    public function setServerName(string $serverName): static
    {
        $this->serverName = $serverName;
        return $this;
    }

    public function getStatusMessage(): string
    {
        return $this->statusMessage;
    }

    public function setStatusMessage(string $statusMessage): static
    {
        $this->statusMessage = $statusMessage;
        return $this;
    }

    public function getStatusDetails(): string
    {
        return $this->statusDetails;
    }

    public function setStatusDetails(string $statusDetails): static
    {
        $this->statusDetails = $statusDetails;
        return $this;
    }

    public function getStatusDetailsMessage(): string
    {
        return $this->statusDetailsMessage;
    }

    public function setStatusDetailsMessage(string $statusDetailsMessage): static
    {
        $this->statusDetailsMessage = $statusDetailsMessage;
        return $this;
    }

    public function getGrade(): string
    {
        return $this->grade;
    }

    public function setGrade(string $grade): static
    {
        $this->grade = $grade;
        return $this;
    }

    public function getGradeTrustIgnored(): string
    {
        return $this->gradeTrustIgnored;
    }

    public function setGradeTrustIgnored(string $gradeTrustIgnored): static
    {
        $this->gradeTrustIgnored = $gradeTrustIgnored;
        return $this;
    }

    public function getHasWarnings(): bool
    {
        return $this->hasWarnings;
    }

    public function setHasWarnings(bool $hasWarnings): static
    {
        $this->hasWarnings = $hasWarnings;
        return $this;
    }

    public function getIsExceptional(): bool
    {
        return $this->isExceptional;
    }

    public function setIsExceptional(bool $isExceptional): static
    {
        $this->isExceptional = $isExceptional;
        return $this;
    }

    public function getProgress(): int
    {
        return $this->progress;
    }

    public function setProgress(int $progress): static
    {
        $this->progress = $progress;
        return $this;
    }

    public function getDuration(): int
    {
        return $this->duration;
    }

    public function setDuration(int $duration): static
    {
        $this->duration = $duration;
        return $this;
    }

    public function getEta(): int
    {
        return $this->eta;
    }

    public function setEta(int $eta): static
    {
        $this->eta = $eta;
        return $this;
    }

    public function getDelegation(): int
    {
        return $this->delegation;
    }

    public function setDelegation(int $delegation): static
    {
        $this->delegation = $delegation;
        return $this;
    }

}
