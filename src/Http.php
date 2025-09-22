<?php

namespace T14D3\SSLLabs;

use RuntimeException;

class Http
{
    private static array $retry = array('408', '502', '503', '504');

    private static array $def = array(
        'headers' => array(),
        'curl' => array(),
        'retries' => 3
    );

    private array $config;
    private int $retries;

    public function __construct($config)
    {
        if (!function_exists("curl_init")) {
            throw new RuntimeException("Curl not found");
        }
        
        $this->config = array_merge(self::$def, $config);
        $this->retries = $this->config['retries'];
    }

    public function execute($url): bool|string
    {
        $ch = curl_init($url);
        
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLINFO_HEADER_OUT, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $this->config['headers']);
        
        curl_setopt_array($ch, $this->config['curl']);

        $result = curl_exec($ch);
        $httpStatus = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        $retries = 0;
        if (in_array($httpStatus, self::$retry)) {
            do {
                $result = curl_exec($ch);
                $httpStatus = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            } while (in_array($httpStatus, self::$retry) && (++$retries < $this->retries));
        }

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new RuntimeException($error);
        }

        curl_close($ch);

        if (in_array($httpStatus, self::$retry)) {
            throw new RuntimeException("Got response $httpStatus on {$url}. Retried $retries times.");
        } elseif ($httpStatus < 200 || $httpStatus >= 300) {
            throw new RuntimeException("Got response $httpStatus for {$url}.");
        }

        return $result;
    }
}
