# Payouts

```php
$payoutsApi = $client->getPayoutsApi();
```

## Class Name

`PayoutsApi`

All methods accept a **Request Model** built with the corresponding `*RequestBuilder`.

## Methods

| Method | Endpoint | Request | Response |
| --- | --- | --- | --- |
| [`create()`](#create) | `POST /api/v1/payment/createOrder` | `CreatePayoutRequest` | `ApiV1PaymentCreateOrderResponse` |
| [`detail()`](#detail) | `POST /api/v1/payment/getOrder` | `PayoutDetailRequest` | `ApiV1PaymentGetOrderResponse` |
| [`webhook()`](#webhook) | `POST /payout/notify` | `PayoutWebhookRequest` | Parse `$_POST`, verify signature |

> Inbound webhooks are handled on the merchant server by calling SDK parse methods directly.


# Create

Submit a payout order to transfer funds to a payee account.

:information_source: **Note** This endpoint does not require authentication.

```php
function create(CreatePayoutRequest $request): ApiResponse
```

## Parameters

| Property | API Field | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `orderType` | `orderType` | `string` | ✓ | Payout type (see payout type reference) |
| `memberid` | `memberid` | `string` | ✓ | Merchant ID |
| `outTradeNo` | `out_trade_no` | `string` | ✓ | Unique merchant payout order ID |
| `amount` | `amount` | `string` | ✓ | Payout amount |
| `currency` | `currency` | `string` | ✓ | Currency code (USD, JPY, etc.) |
| `notifyurl` | `notifyurl` | `string` | ✓ | Webhook URL for payout completion |
| `remark` | `remark` | `string` | ✓ | Payout remark (cannot be empty) |
| `sign` | `sign` | `string` | ✓ | MD5 signature (auto-generated when `apiKey` is configured) |
| `firstname` | `firstname` | `string` | ✓ | Payee first name |
| `payeeCountry` | `payeeCountry` | `string` | ✓ | Payee country (ISO 3166-1 alpha-2) |
| `payeeaccount` | `payeeaccount` | `string` | ✓ | Bank card or wallet account number |
| `bankcode` | `bankcode` | `string` | ✓ | Local bank code |
| `bankname` | `bankname` | `string` | ✓ | Bank name (Short code when country is VN) |
| `lastname` | `lastname` | `string` | — | Payee last name (omitted from signing when blank) |

When `apiKey` is configured, `sign` is computed automatically from all non-empty fields above (excluding `sign` itself). Optional fields such as `lastname` are included only when set.

## Response Type

**200** — `ApiV1PaymentCreateOrderResponse` via `getResult()`.

## Example Usage

```php
use JPayApiLib\Models\Requests\Builders\CreatePayoutRequestBuilder;

$request = CreatePayoutRequestBuilder::init()
    ->orderType('BANK')
    ->memberid('10153')
    ->outTradeNo('PAYOUT20260101001')
    ->amount('100.00')
    ->currency('USD')
    ->notifyurl('https://yourdomain.com/payout/notify')
    ->remark('Salary payout')
    ->firstname('John')
    ->payeeCountry('VN')
    ->payeeaccount('1234567890')
    ->bankcode('970448')
    ->bankname('OCB')
    ->lastname('Doe')
    ->build();

$apiResponse = $client->getPayoutsApi()->create($request);

if ($apiResponse->isSuccess()) {
    /** @var \JPayApiLib\Models\ApiV1PaymentCreateOrderResponse $result */
    $result = $apiResponse->getResult();
    var_dump($result);
}
```


# Detail

Query the status and details of a payout order.

:information_source: **Note** This endpoint does not require authentication.

```php
function detail(PayoutDetailRequest $request): ApiResponse
```

## Parameters

| Property | API Field | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `memberid` | `memberid` | `string` | ✓ | Merchant ID |
| `outTradeNo` | `out_trade_no` | `string` | ✓ | Merchant payout order ID |
| `transactionId` | `transaction_id` | `string` | ✓ | Platform transaction ID |
| `sign` | `sign` | `string` | ✓ | MD5 signature (auto-generated when `apiKey` is configured) |

Signed fields: `memberid`, `out_trade_no`, `transaction_id`.

## Response Type

**200** — `ApiV1PaymentGetOrderResponse` via `getResult()`.

## Example Usage

```php
use JPayApiLib\Models\Requests\Builders\PayoutDetailRequestBuilder;

$request = PayoutDetailRequestBuilder::init()
    ->memberid('10153')
    ->outTradeNo('PAYOUT20260101001')
    ->transactionId('346874883747')
    ->build();

$apiResponse = $client->getPayoutsApi()->detail($request);

if ($apiResponse->isSuccess()) {
    /** @var \JPayApiLib\Models\ApiV1PaymentGetOrderResponse $result */
    $result = $apiResponse->getResult();
    var_dump($result);
}
```


# Webhook

Asynchronous notification sent to the `notifyurl` submitted in the create payout request. The SDK parses `$_POST`, verifies the MD5 signature, and returns a `PayoutWebhookRequest`. Call `webhookRespondOk()` after processing.

```php
function webhook(?array $input = null): PayoutWebhookRequest
```

## Parameters

| Property | API Field | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `memberid` | `memberid` | `string` | — | Merchant ID |
| `outTradeNo` | `out_trade_no` | `string` | — | Merchant payout order ID |
| `transactionId` | `transaction_id` | `string` | — | Platform transaction ID |
| `amount` | `amount` | `string` | — | Requested payout amount |
| `actualamount` | `actualamount` | `string` | — | Actual transferred amount |
| `originalAmount` | `original_amount` | `string` | — | Original amount before fees |
| `datetime` | `datetime` | `int` | — | Transaction timestamp (Unix seconds) |
| `transferMessage` | `transferMessage` | `string` | — | Transfer result message |
| `status` | `status` | `string` | — | `SUCCESS` or `FAIL` |
| `sign` | `sign` | `string` | — | MD5 signature |

## Example Usage

```php
// payout/notify.php
try {
    $webhook = $client->getPayoutsApi()->webhook();

    if ($webhook->isSuccess()) {
        // Update payout order status
        echo 'Merchant Order Id:' . $webhook->getOutTradeNo();
    }

    $client->getPayoutsApi()->webhookRespondOk();
} catch (\JPayApiLib\Exceptions\SignatureVerificationException $e) {
    http_response_code(400);
    echo 'Invalid signature';
}
```
