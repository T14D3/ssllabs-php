<?php


namespace T14D3\SSLLabs\Exception;

class ApiException extends \RuntimeException
{
    private string $call;

    public function __construct($message, $call = null, $code = 0, \Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
        $this->call = $call;
    }

    /**
     * Get the call that caused the exception
     */
    public function getCall(): ?string
    {
        return $this->call;
    }
}
