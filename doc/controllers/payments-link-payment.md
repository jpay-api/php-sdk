# Payments Link Payment

```php
$paymentsLinkPaymentApi = $client->getPaymentsLinkPaymentApi();
```

## Class Name

`PaymentsLinkPaymentApi`

## Methods

| Method | Endpoint | Request | Response |
| --- | --- | --- | --- |
| [`update()`](#update) | `POST /pay/order/update` | `OrderUpdateRequest` | — |

### Creating a Link Payment

Link Payment **creation** is handled by [`PaymentsApi::create()`](../../doc/controllers/payments-api.md#alternative-payment-methods). Set `payType=link`:

```php
use JPayApiLib\Models\Requests\Builders\PaymentRequestBuilder;

$request = PaymentRequestBuilder::init()
    ->payMethod('link')
    ->payType('link')
    ->payMemberid('10010')
    ->payOrderid('O20260101003')
    // ... see Payments API documentation for other required fields
    ->build();

$client->getPaymentsApi()->create($request);
```


# Update

Upload proof documents and update order information.

:information_source: **Note** This endpoint does not require authentication.

```php
function update(OrderUpdateRequest $request): ApiResponse
```

## Parameters

| Property | API Field | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `payMemberid` | `pay_memberid` | `string` | ✓ | Merchant ID |
| `proofFileId` | `proof_file_id` | `string` | ✓ | Proof document ID (from file upload) |
| `sign` | `sign` | `string` | ✓ | MD5 signature |
| `payOrderid` | `pay_orderid` | `string` | — | Merchant order ID (required if `transactionId` is omitted) |
| `transactionId` | `transaction_id` | `string` | — | Platform transaction ID (required if `payOrderid` is omitted) |

> Either `payOrderid` or `transactionId` must be provided.

## Example Usage

```php
use JPayApiLib\Models\Requests\Builders\OrderUpdateRequestBuilder;

$request = OrderUpdateRequestBuilder::init()
    ->payMemberid('10010')
    ->proofFileId('12345')
    ->payOrderid('O20260101003')
    ->build();

$apiResponse = $client->getPaymentsLinkPaymentApi()->update($request);

if ($apiResponse->isSuccess()) {
    var_dump($apiResponse->getResult());
}
```
