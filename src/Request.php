<?php

namespace T14D3\SSLLabs;

use JMS\Serializer\SerializerBuilder;

final class Request
{
    private string $API_URL;

    private Http $http;

    private SerializerBuilder|\JMS\Serializer\Serializer $serializer;

    public function __construct(string $API_URL = 'https://api.ssllabs.com/api/v2')
    {
        $this->serializer = SerializerBuilder::create()->build();
        $this->http = new Http(array(
            'headers' => array('user-agent' => 'SSLLabs-PHP')
        ));
        $this->API_URL = $API_URL;
    }

    public function plain(string $call, array $parameters = []): bool|string
    {
        try {
            $query = http_build_query(array_filter($parameters), '', '&');
            $url = sprintf('%s/%s?%s', $this->API_URL, $call, $query);

            return $this->http->execute($url);
        } catch (\Exception $e) {
            throw new Exception\ApiException($e->getMessage(), $url);
        }
    }

    public function json(string $call, string $type, array $parameters = []): mixed
    {
        try {
            $content = $this->plain($call, $parameters);

            return $this->serializer->deserialize($content, $type, 'json');
        } catch (\Exception $e) {
            throw new Exception\ApiException($e->getMessage(), $call);
        }
    }
}
