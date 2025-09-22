<?php


namespace T14D3\SSLLabs\Test;

use T14D3\SSLLabs\Api;

class ApiTest extends \PHPUnit_Framework_TestCase
{
    /**
     * @var \T14D3\SSLLabs\Api
     */
    protected $api = null;

    public function setUp()
    {
        $this->api = new Api();
    }

    public function tearDown()
    {
        unset($this->api);
    }

    public function testInfo()
    {
        $info = $this->api->info();
        $this->assertNotNull($info);
    }
}
