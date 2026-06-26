# Payments API

```php
$paymentsApi = $client->getPaymentsApi();
```

## Class Name

`PaymentsApi`

All methods accept a **Request Model** parameter and use the corresponding `*RequestBuilder` to construct the request. Card payments and local payments (APM) both use `create()` with different `PaymentRequest` fields.

## Methods

| Method | Endpoint | Request | Response |
| --- | --- | --- | --- |
| [`create()`](#card-payment) | `POST /pay_index` | `PaymentRequest` | `PaymentResponse` |
| [`detail()`](#detail) | `POST /pay/trade/query` | `PaymentDetailRequest` | `PayTradeQueryResponse` |
| [`refund()`](#refund) | `POST /pay/trade/refund` | `RefundRequest` | `PayTradeRefundResponse` |
| [`refundDetail()`](#refund-detail) | `POST /pay/trade/refundQuery` | `RefundDetailRequest` | `PayTradeRefundQueryResponse` |
| [`subscriptionsCancel()`](#subscriptions-cancel) | `POST /pay/trade/subscribeCancel` | `SubscriptionsCancelRequest` | `PayTradeSubscribeCancelResponse` |
| [`callback()`](#callback) | `GET /callback` | `CallbackRequest` | Parses `$_GET`, no signature verification |
| [`webhook()`](#webhook) | `POST /notify` | `PaymentWebhookRequest` | Parses `$_POST` and verifies signature |
| [`chargeback()`](#chargeback) | `POST /webhook/chargeback` | `ChargebackWebhookRequest` | Parse `$_POST`, verify signature |
| [`refundNotify()`](#refund-notify) | `POST /webhook/refund` | `RefundNotifyRequest` | Parse `$_POST`, verify signature |

### Payment Scenario Comparison

| Scenario | SDK Method | Key Fields |
| --- | --- | --- |
| **Card Payment** | `create()` | `payCardno`, `payCardmonth`, `payCardyear`, `payCardcvv` |
| **Local Payment (APM)** | `create()` | `payMethod` (e.g. `alipay`), `payType=apm`, no card details |
| **Link Payment** | `create()` | `payType=link`, no card details; order updates see [Payments Link Payment](payments-link-payment.md) |

> Webhook / Callback are merchant-side inbound endpoints: call the SDK inside the merchant server route to parse parameters rather than making an HTTP request.


# Callback

Synchronous redirect callback after payment completion (`GET /callback`). **Signature is not verified**, and the SDK automatically parses parameters from `$_GET`.

```php
function callback(?array $input = null): CallbackRequest
```

## Parameters

| Property | API Field | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `paymentStatus` | `paymentStatus` | `string` | — | `Succeeded` / `Fail` / `Processing` |
| `orderId` | `orderID` | `string` | — | Merchant order ID |

## Example Usage

```php
// callback.php or callback route
$callback = $client->getPaymentsApi()->callback();

if ($callback->isSuccess()) {
    // Display the success page
    echo 'Order ID:' . $callback->getOrderId();
}
```

A custom array can also be provided for testing:

```php
$callback = $client->getPaymentsApi()->callback([
    'paymentStatus' => 'Succeeded',
    'orderID' => 'O20260101001',
]);
```


# Webhook

Asynchronous notification sent to `pay_notifyurl`. The SDK automatically parses parameters from `$_POST` and **verifies the MD5 signature**. After verification succeeds, it returns a `PaymentWebhookRequest`. Once processing is complete, call `webhookRespondOk()` to respond with `OK`.

```php
function webhook(?array $input = null): PaymentWebhookRequest
function webhookRespondOk(): void
```

## Parameters

| Property | API Field | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `memberid` | `memberid` | `string` | ✓ | Merchant ID |
| `orderid` | `orderid` | `string` | ✓ | Merchant order ID |
| `amount` | `amount` | `string` | ✓ | Submitted order amount |
| `trueAmount` | `true_amount` | `string` | ✓ | Amount actually paid |
| `transactionId` | `transaction_id` | `string` | ✓ | Platform transaction ID |
| `returncode` | `returncode` | `string` | ✓ | `00` success; `2` failed |
| `datetime` | `datetime` | `string` | ✓ | Transaction time |
| `sign` | `sign` | `string` | ✓ | MD5 signature |
| `currency` | `currency` | `string` | — | Payment currency |
| `attach` | `attach` | `string` | — | Additional notes |

## Example Usage

```php
// notify.php
try {
    $webhook = $client->getPaymentsApi()->webhook();

    if ($webhook->isSuccess()) {
        // Payment succeeded, update the order
        echo 'Order ID:' . $webhook->getOrderid();
    }

    $client->getPaymentsApi()->webhookRespondOk();
} catch (\JPayApiLib\Exceptions\SignatureVerificationException $e) {
    http_response_code(400);
    echo 'Invalid signature';
}
```


# Card Payment

Initiate a card payment transaction via `POST /pay_index`.

Card payments are initiated through `create()`. **Card number, expiration date, and CVV are required**. The endpoint returns `PaymentResponse`:

| status | Meaning |
| --- | --- |
| `0` | Payment succeeded |
| `1` | 3DS verification required, `url` is the redirect URL |
| `2` | Payment failed |

:information_source: **Note** This endpoint does not require authentication.

```php
function create(PaymentRequest $request): ApiResponse
```

## Card Payment Parameters

| Property (Builder) | API Field | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `payMemberid` | `pay_memberid` | `string` | ✓ | Merchant ID |
| `payOrderid` | `pay_orderid` | `string` | ✓ | Unique merchant order ID |
| `payApplydate` | `pay_applydate` | `string` | ✓ | Order submission timestamp |
| `payBankcode` | `pay_bankcode` | `string` | ✓ | Payment bank code (card: typically `901`) |
| `payNotifyurl` | `pay_notifyurl` | `string` | ✓ | Server-side webhook URL (POST) |
| `payCallbackurl` | `pay_callbackurl` | `string` | ✓ | Customer redirect URL after payment (GET) |
| `payAmount` | `pay_amount` | `string` | ✓ | Transaction amount |
| `payMd5Sign` | `pay_md5sign` | `string` | ✓ | MD5 signature |
| `payCurrency` | `pay_currency` | `string` | ✓ | ISO 4217 currency code (e.g. `USD`) |
| `payUrl` | `pay_url` | `string` | ✓ | Merchant website URL |
| `payMethod` | `pay_method` | `string` | ✓ | Payment method name (see payment methods reference) |
| `payCardno` | `pay_cardno` | `string` | ✓ * | Card number (PAN) |
| `payCardmonth` | `pay_cardmonth` | `string` | ✓ * | Expiration month (e.g. `12`) |
| `payCardyear` | `pay_cardyear` | `string` | ✓ * | Expiration year (e.g. `2027`) |
| `payCardcvv` | `pay_cardcvv` | `string` | ✓ * | CVV |
| `payFirstname` | `pay_firstname` | `string` | ✓ | Cardholder first name |
| `payLastname` | `pay_lastname` | `string` | ✓ | Cardholder last name |
| `payCountryIsoCode2` | `pay_country_iso_code_2` | `string` | ✓ | Billing country (ISO 3166-1 alpha-2) |
| `payEmailAddress` | `pay_email_address` | `string` | ✓ | Billing email |
| `payTelephone` | `pay_telephone` | `string` | ✓ | Billing phone |
| `payIp` | `pay_ip` | `string` | ✓ | Customer IP address |
| `payUseragent` | `pay_useragent` | `string` | ✓ | Browser User-Agent |
| `payType` | `pay_type` | `string` | — | Billing type (card payments do not use `apm`) |
| `payStreetAddress1` | `pay_street_address1` | `string` | — | Billing address line 1 |
| `payStreetAddress2` | `pay_street_address2` | `string` | — | Billing address line 2 |
| `payCity` | `pay_city` | `string` | — | Billing city |
| `payPostcode` | `pay_postcode` | `string` | — | Billing postal code |
| `payState` | `pay_state` | `string` | — | Billing state or province |
| `payLanguage` | `pay_language` | `string` | — | Preferred language |
| `system` | `system` | `string` | — | E-commerce platform name |

\* Required for card payment business, but marked optional at the SDK layer.

## Response Type

**200**: Successful response — [`PaymentResponse`](../../doc/api-response.md) via `getResult()`.

## Example Usage

```php
use JPayApiLib\Models\Requests\Builders\PaymentRequestBuilder;

$request = PaymentRequestBuilder::init()
        ->payMemberid('10153')
        ->payOrderid('O' . time())
        ->payNotifyurl('https://yourdomain.com/notify')
        ->payCallbackurl('https://yourdomain.com/callback')
        ->payAmount('100.00')
        ->payCurrency('USD')
        ->payUrl('https://yourdomain.com')
        ->payFirstname('John')
        ->payLastname('Doe')
        ->payCountryIsoCode2('US')
        ->payEmailAddress('john@example.com')
        ->payTelephone('1234567890')
        ->build();

$apiResponse = $client->getPaymentsApi()->create($request);

if ($apiResponse->isSuccess()) {
    /** @var \JPayApiLib\Models\PaymentResponse $result */
    $result = $apiResponse->getResult();

    switch ($result->getStatus()) {
        case 0:
            echo 'Payment succeeded: ' . $result->getMsg();
            break;
        case 1:
            // Redirect customer to 3DS page
            header('Location: ' . $result->getUrl());
            break;
        default:
            echo 'Payment failed: ' . $result->getMsg();
    }
}
```


# Alternative Payment Methods (APM)

JPay API for alternative payment methods (Alipay, Pay by Bank, etc.) uses the same `create()` method. Set `payType` to `apm` and specify `payMethod` — **do not** pass card fields.

:information_source: **Note** This endpoint does not require authentication.

```php
function create(PaymentRequest $request): ApiResponse
```

## APM Parameters

Uses the same `PaymentRequest` as card payments. The differences are:

| Property | Card Payment | Local Payment (APM) |
| --- | --- | --- |
| `payMethod` | See payment method reference | e.g. `alipay` |
| `payType` | Do not set to `apm` | Set to `apm` |
| `payCardno` / `payCardmonth` / `payCardyear` / `payCardcvv` | Required | Omit |

The remaining required fields are the same as the [Card Payment parameter table](#card-payment-parameters).

## Example Usage

```php
use JPayApiLib\Models\Requests\Builders\PaymentRequestBuilder;

$request = PaymentRequestBuilder::init()
    ->payMethod('alipay')
    ->payType('apm')
    ->payMemberid('10153')
    ->payOrderid('O20260101002')
    ->payNotifyurl('https://yourdomain.com/notify')
    ->payCallbackurl('https://yourdomain.com/callback')
    ->payAmount('100.00')
    ->payCurrency('USD')
    ->payUrl('https://yourdomain.com')
    ->payFirstname('John')
    ->payLastname('Doe')
    ->payCountryIsoCode2('US')
    ->payEmailAddress('john@example.com')
    ->payTelephone('1234567890')
    ->build();

$apiResponse = $client->getPaymentsApi()->create($request);

if ($apiResponse->isSuccess()) {
    /** @var \JPayApiLib\Models\PaymentResponse $result */
    $result = $apiResponse->getResult();
    var_dump($result);
}
```


# Detail

Query the payment status of a single order.

:information_source: **Note** This endpoint does not require authentication.

```php
function detail(PaymentDetailRequest $request): ApiResponse
```

## Parameters

| Property | API Field | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `payMemberid` | `pay_memberid` | `string` | ✓ | Merchant ID |
| `payOrderid` | `pay_orderid` | `string` | ✓ | Merchant order number |
| `payMd5Sign` | `pay_md5sign` | `string` | ✓ | MD5 signature |
| `transactionId` | `transaction_id` | `string` | — | Platform transaction ID |

## Response Type

**200** — `PayTradeQueryResponse` via `getResult()`.

## Example Usage

```php
use JPayApiLib\Models\Requests\Builders\PaymentDetailRequestBuilder;

$request = PaymentDetailRequestBuilder::init()
    ->payMemberid('10010')
    ->payOrderid('O20260101001')
    ->build();

$apiResponse = $client->getPaymentsApi()->detail($request);

if ($apiResponse->isSuccess()) {
    /** @var \JPayApiLib\Models\PayTradeQueryResponse $result */
    $result = $apiResponse->getResult();
    var_dump($result);
}
```


# Refund

Submit a full or partial refund request for a paid order.

:information_source: **Note** This endpoint does not require authentication.

```php
function refund(RefundRequest $request): ApiResponse
```

## Parameters

| Property | API Field | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `payMemberid` | `pay_memberid` | `string` | ✓ | Merchant ID |
| `transactionId` | `transaction_id` | `string` | ✓ | Platform transaction ID |
| `payOrderid` | `pay_orderid` | `string` | ✓ | Merchant order number |
| `currency` | `currency` | `string` | ✓ | Order currency |
| `payAmount` | `pay_amount` | `string` | ✓ | Original order amount |
| `refundAmount` | `refund_amount` | `string` | ✓ | Refund amount (partial supported) |
| `refundReason` | `refund_reason` | `string` | ✓ | Refund reason |
| `payMd5Sign` | `pay_md5sign` | `string` | ✓ | MD5 signature |

## Response Type

**200** — `PayTradeRefundResponse` via `getResult()`.

## Example Usage

```php
use JPayApiLib\Models\Requests\Builders\RefundRequestBuilder;

$request = RefundRequestBuilder::init()
    ->payMemberid('10153')
    ->transactionId('346874883747')
    ->payOrderid('O20260101001')
    ->currency('USD')
    ->refundAmount('10.00')
    ->refundReason('Customer request')
    ->payMd5Sign('YOUR_MD5_SIGN')
    ->build();

$apiResponse = $client->getPaymentsApi()->refund($request);

if ($apiResponse->isSuccess()) {
    /** @var \JPayApiLib\Models\PayTradeRefundResponse $result */
    $result = $apiResponse->getResult();
    var_dump($result);
}
```


# Refund Detail

Query the refund status of an order.

:information_source: **Note** This endpoint does not require authentication.

```php
function refundDetail(RefundDetailRequest $request): ApiResponse
```

## Parameters

| Property | API Field | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `payMemberid` | `pay_memberid` | `string` | ✓ | Merchant ID |
| `payOrderid` | `pay_orderid` | `string` | ✓ | Merchant order ID |
| `payMd5Sign` | `pay_md5sign` | `string` | ✓ | MD5 signature |
| `transactionId` | `transaction_id` | `string` | — | Platform transaction ID |
| `refundOrderid` | `refund_orderid` | `string` | — | Refund order ID |

## Response Type

**200** — `PayTradeRefundQueryResponse` via `getResult()`.

## Example Usage

```php
use JPayApiLib\Models\Requests\Builders\RefundDetailRequestBuilder;

$request = RefundDetailRequestBuilder::init()
    ->payMemberid('10153')
    ->payOrderid('O20260101001')
    ->build();

$apiResponse = $client->getPaymentsApi()->refundDetail($request);

if ($apiResponse->isSuccess()) {
    /** @var \JPayApiLib\Models\PayTradeRefundQueryResponse $result */
    $result = $apiResponse->getResult();
    var_dump($result);
}
```


# Subscriptions Cancel

Cancel an active subscription.

:information_source: **Note** This endpoint does not require authentication.

```php
function subscriptionsCancel(SubscriptionsCancelRequest $request): ApiResponse
```

## Parameters

| Property | API Field | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `payMemberid` | `pay_memberid` | `string` | ✓ | Merchant ID |
| `payOrderid` | `pay_orderid` | `string` | ✓ | Merchant order number |
| `payMd5Sign` | `pay_md5sign` | `string` | ✓ | MD5 signature |

## Response Type

**200** — `PayTradeSubscribeCancelResponse` via `getResult()`.

## Example Usage

```php
use JPayApiLib\Models\Requests\Builders\SubscriptionsCancelRequestBuilder;

$request = SubscriptionsCancelRequestBuilder::init()
    ->payMemberid('10153')
    ->payOrderid('O20260101001')
    ->build();

$apiResponse = $client->getPaymentsApi()->subscriptionsCancel($request);

if ($apiResponse->isSuccess()) {
    /** @var \JPayApiLib\Models\PayTradeSubscribeCancelResponse $result */
    $result = $apiResponse->getResult();
    var_dump($result);
}
```


# Chargeback

Webhook notification sent when a chargeback or dispute alert is triggered. The SDK parses `$_POST`, verifies the MD5 signature, and returns a `ChargebackWebhookRequest`. Call `webhookRespondOk()` after processing.

```php
function chargeback(?array $input = null): ChargebackWebhookRequest
```

## Parameters

| Property | API Field | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `memberid` | `memberid` | `string` | — | Merchant ID |
| `orderid` | `orderid` | `string` | — | Merchant order ID |
| `transactionId` | `transaction_id` | `string` | — | Platform transaction ID |
| `amount` | `amount` | `string` | — | Original order amount |
| `refundOrderid` | `refund_orderid` | `string` | — | Refund order ID |
| `refundAmount` | `refund_amount` | `string` | — | Refunded amount |
| `alertDatetime` | `alert_datetime` | `string` | — | Notification timestamp |
| `alertType` | `alert_type` | `string` | — | Ethoca / RDR / Chargebacks / Refund |
| `alertContent` | `alert_content` | `string` | — | Alert details |
| `alertStatus` | `alert_status` | `string` | — | `00` success; `11` failed |
| `sign` | `sign` | `string` | — | MD5 signature |

## Example Usage

```php
// webhook/chargeback.php
try {
    $chargeback = $client->getPaymentsApi()->chargeback();

    // Handle chargeback alert using $chargeback->getOrderid(), etc.

    $client->getPaymentsApi()->webhookRespondOk();
} catch (\JPayApiLib\Exceptions\SignatureVerificationException $e) {
    http_response_code(400);
    echo 'Invalid signature';
}
```


# Refund Notify

Webhook notification sent when a refund is processed or fails. The SDK parses `$_POST`, verifies the MD5 signature, and returns a `RefundNotifyRequest`. Call `webhookRespondOk()` after processing.

```php
function refundNotify(?array $input = null): RefundNotifyRequest
```

## Parameters

| Property | API Field | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `memberid` | `memberid` | `string` | — | Merchant ID |
| `orderid` | `orderid` | `string` | — | Merchant order ID |
| `transactionId` | `transaction_id` | `string` | — | Platform transaction ID |
| `amount` | `amount` | `string` | — | Original order amount |
| `refundOrderid` | `refund_orderid` | `string` | — | Refund order ID |
| `refundAmount` | `refund_amount` | `string` | — | Refunded amount |
| `alertDatetime` | `alert_datetime` | `string` | — | Notification timestamp |
| `alertContent` | `alert_content` | `string` | — | Refund reason or failure description |
| `alertType` | `alert_type` | `string` | — | Alert type |
| `alertStatus` | `alert_status` | `string` | — | `00` success; `11` failed |
| `sign` | `sign` | `string` | — | MD5 signature |

## Example Usage

```php
// webhook/refund.php
try {
    $refundNotify = $client->getPaymentsApi()->refundNotify();

    // Handle refund notification

    $client->getPaymentsApi()->webhookRespondOk();
} catch (\JPayApiLib\Exceptions\SignatureVerificationException $e) {
    http_response_code(400);
    echo 'Invalid signature';
}
```
