<?php

namespace T14D3\SSLLabs;

/**
 * SSLLabs-PHP.
 * 
 * This PHP library provides basic access to the SSL Labs API
 * and is build upon the official API documentation at
 * https://github.com/ssllabs/ssllabs-scan/blob/master/ssllabs-api-docs.md
 * 
 * @author T14D3
 * @license MIT
 */
final class Api
{
    private Request $request;

    public function __construct()
    {
        $this->request = new Request();
    }

    /**
     * @see https://github.com/ssllabs/ssllabs-scan/blob/stable/ssllabs-api-docs.md#check-ssl-labs-availability
     */
    public function info(): \T14D3\SSLLabs\Info
    {
        return $this->request->json('info', 'T14D3\SSLLabs\Info');
    }

    /**
     * @see https://github.com/ssllabs/ssllabs-scan/blob/stable/ssllabs-api-docs.md#invoke-assessment-and-check-progress
     */
    public function analyze(string $host, bool $publish = false, bool $startNew = false, bool $fromCache = false, int $maxAge = null, string $all = null, bool $ignoreMismatch = false): \T14D3\SSLLabs\Host
    {
        return $this->request->json(
            'analyze',
            'T14D3\SSLLabs\Host',
            [
                'host' => $host,
                'publish' => $publish ? 'on' : 'off',
                'startNew' => $startNew ? 'on' : 'off',
                'fromCache' => $fromCache ? 'on' : 'off',
                'maxAge' => $maxAge,
                'all' => $all,
                'ignoreMismatch' => $ignoreMismatch ? 'on' : 'off',
            ]
        );
    }

    public function getEndpointData(string $host, string $s, false|string $fromCache = false): \T14D3\SSLLabs\Endpoint
    {
        return $this->request->json(
            'getEndpointData',
            'T14D3\SSLLabs\Endpoint',
            [
                'host' => $host,
                's' => $s,
                'fromCache' => $fromCache,
            ]
        );
    }

    public function getRootCertsRaw(): string
    {
        return (string) $this->request->plain('getRootCertsRaw');
    }
}
