<?php

namespace T14D3\SSLLabs\Test;

require_once __DIR__ . '/../vendor/autoload.php';
use T14D3\SSLLabs\Api;

$api = new Api();


    $info = $api->info();
    echo $info->getMessages()[0];
