# SSL Labs API PHP-Port
This PHP library provides basic access to the SSL Labs API.
It's build upon the official [API documentation](https://github.com/ssllabs/ssllabs-scan/blob/stable/ssllabs-api-docs.md).

## Quick start
```PHP
<?php

require_once 'vendor/autoload.php';

$api = new \T14D3\SSLLabs\Api();

try {
    $info = $api->info();
    echo $info->getStatus(); // prints service status (e.g. 'READY')
} catch (\T14D3\SSLLabs\Exception\ApiException $e) {
    // exception includes a message and the failing call
    echo $e->getMessage() . ' @ ' . $e->getCall();
}

```


## Methods
### info()
[Check SSL Labs availability](https://github.com/ssllabs/ssllabs-scan/blob/stable/ssllabs-api-docs.md#info)

### analyze()
[Invoke assessment and check progress](https://github.com/ssllabs/ssllabs-scan/blob/stable/ssllabs-api-docs.md#invoke-assessment-and-check-progress)

### getEndpointData()
[Retrieve detailed endpoint information](https://github.com/ssllabs/ssllabs-scan/blob/stable/ssllabs-api-docs.md#retrieve-detailed-endpoint-information)

### getStatusCodes()
[Retrieve known status codes](https://github.com/ssllabs/ssllabs-scan/blob/stable/ssllabs-api-docs.md#retrieve-known-status-codes)

### getRootCertsRaw()
[Retrieve root certificates](https://github.com/ssllabs/ssllabs-scan/blob/stable/ssllabs-api-docs.md#retrieve-root-certificates)
