# Client Class Documentation

The following parameters are configurable for the API Client:

| Parameter              | Type                                                                     | Description                                                                                                                                            |
| ---------------------- | ------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------ |
| environment            | [`Environment`](../README.md#environments)                               | The API environment. <br> **Default: `Environment.PRODUCTION`**                                                                                        |
| timeout                | `int`                                                                    | Timeout for API calls in seconds.<br>_Default_: `30`                                                                                                   |
| enableRetries          | `bool`                                                                   | Whether to enable retries and backoff feature.<br>_Default_: `false`                                                                                   |
| numberOfRetries        | `int`                                                                    | The number of retries to make.<br>_Default_: `0`                                                                                                       |
| retryInterval          | `float`                                                                  | The retry time interval between the endpoint calls.<br>_Default_: `1`                                                                                  |
| backOffFactor          | `float`                                                                  | Exponential backoff factor to increase interval between retries.<br>_Default_: `2`                                                                     |
| maximumRetryWaitTime   | `int`                                                                    | The maximum wait time in seconds for overall retrying requests.<br>_Default_: `0`                                                                      |
| retryOnTimeout         | `bool`                                                                   | Whether to retry on request timeout.<br>_Default_: `true`                                                                                              |
| httpStatusCodesToRetry | `array`                                                                  | Http status codes to retry against.<br>_Default_: `408, 413, 429, 500, 502, 503, 504, 521, 522, 524, 408, 413, 429, 500, 502, 503, 504, 521, 522, 524` |
| httpMethodsToRetry     | `array`                                                                  | Http methods to retry against.<br>_Default_: `'GET', 'PUT', 'GET', 'PUT'`                                                                              |
| loggingConfiguration   | [`LoggingConfigurationBuilder`](../doc/logging-configuration-builder.md) | Represents the logging configurations for API calls                                                                                                    |
| proxyConfiguration     | [`ProxyConfigurationBuilder`](../doc/proxy-configuration-builder.md)     | Represents the proxy configurations for API calls                                                                                                      |
| verifyPeer             | `bool`                                                                   | Whether to verify SSL certificates.<br>_Default_: `true`                                                                                               |
| verifyHost             | `bool`                                                                   | Whether to verify SSL host names.<br>_Default_: `true`                                                                                                 |

The API client can be initialized as follows:

```php
use JPayApiLib\Logging\LoggingConfigurationBuilder;
use JPayApiLib\Logging\RequestLoggingConfigurationBuilder;
use JPayApiLib\Logging\ResponseLoggingConfigurationBuilder;
use Psr\Log\LogLevel;
use JPayApiLib\Environment;
use JPayApiLib\JPayApiClientBuilder;

$client = JPayApiClientBuilder::init()
    ->environment(Environment::PRODUCTION)
    ->loggingConfiguration(
        LoggingConfigurationBuilder::init()
            ->level(LogLevel::INFO)
            ->requestConfiguration(RequestLoggingConfigurationBuilder::init()->body(true))
            ->responseConfiguration(ResponseLoggingConfigurationBuilder::init()->headers(true))
    )
    ->build();
```

## J-Pay API Client

The gateway for the SDK. This class acts as a factory for the Apis and also holds the configuration of the SDK.

## Apis

| Name                        | Description                 |
| --------------------------- | --------------------------- |
| getAgencyApi()              | Gets AgencyApi              |
| getFilesApi()               | Gets FilesApi               |
| getPaymentsApi()            | Gets PaymentsApi            |
| getPaymentsLinkPaymentApi() | Gets PaymentsLinkPaymentApi |
| getPayoutsApi()             | Gets PayoutsApi             |
