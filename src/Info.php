<?php

namespace T14D3\SSLLabs;

use JMS\Serializer\Annotation as Serializer;

#[Serializer\AccessType(type: "public_method")]
class Info
{
    /**
     * SSL Labs software version.
     */
    #[Serializer\Accessor(getter: "getEngineVersion", setter: "setEngineVersion")]
    #[Serializer\SerializedName("engineVersion")]
    #[Serializer\Type("string")]
    private string $engineVersion = '';

    /**
     * Rating criteria version.
     */
    #[Serializer\Accessor(getter: "getCriteriaVersion", setter: "setCriteriaVersion")]
    #[Serializer\SerializedName("criteriaVersion")]
    #[Serializer\Type("string")]
    private string $criteriaVersion = '';

    /**
     * The maximum number of concurrent assessments the client is allowed to initiate.
     */
    #[Serializer\Accessor(getter: "getMaxAssessments", setter: "setMaxAssessments")]
    #[Serializer\SerializedName("maxAssessments")]
    #[Serializer\Type("integer")]
    private int $maxAssessments = 0;

    /**
     * The number of ongoing assessments submitted by this client.
     */
    #[Serializer\Accessor(getter: "getCurrentAssessments", setter: "setCurrentAssessments")]
    #[Serializer\SerializedName("currentAssessments")]
    #[Serializer\Type("integer")]
    private int $currentAssessments = 0;

    /**
     * The cool-off period after each new assessment, in milliseconds.
     */
    #[Serializer\Accessor(getter: "getNewAssessmentCoolOff", setter: "setNewAssessmentCoolOff")]
    #[Serializer\SerializedName("newAssessmentCoolOff")]
    #[Serializer\Type("integer")]
    private int $newAssessmentCoolOff = 0;

    /**
     * A list of messages (strings). Messages can be public (sent to everyone) and private (sent only to the invoking client).
     */
    #[Serializer\Accessor(getter: "getMessages", setter: "setMessages")]
    #[Serializer\SerializedName("messages")]
    #[Serializer\Type("array<string>")]
    private array $messages = [];

    public function __construct()
    {
    }

    public function getEngineVersion(): string
    {
        return $this->engineVersion;
    }

    public function setEngineVersion(string $engineVersion): static
    {
        $this->engineVersion = $engineVersion;
        return $this;
    }

    public function getCriteriaVersion(): string
    {
        return $this->criteriaVersion;
    }

    public function setCriteriaVersion(string $criteriaVersion): static
    {
        $this->criteriaVersion = $criteriaVersion;
        return $this;
    }

    public function getMaxAssessments(): int
    {
        return $this->maxAssessments;
    }

    public function setMaxAssessments(int $maxAssessments): static
    {
        $this->maxAssessments = $maxAssessments;
        return $this;
    }

    public function getCurrentAssessments(): int
    {
        return $this->currentAssessments;
    }

    public function setCurrentAssessments(int $currentAssessments): static
    {
        $this->currentAssessments = $currentAssessments;
        return $this;
    }

    public function getNewAssessmentCoolOff(): int
    {
        return $this->newAssessmentCoolOff;
    }

    public function setNewAssessmentCoolOff(int $newAssessmentCoolOff): static
    {
        $this->newAssessmentCoolOff = $newAssessmentCoolOff;
        return $this;
    }

    public function getMessages(): array
    {
        return $this->messages;
    }

    public function setMessages(array $messages): static
    {
        $this->messages = $messages;
        return $this;
    }
}
