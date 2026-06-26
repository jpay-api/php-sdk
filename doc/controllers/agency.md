# Agency

```php
$agencyApi = $client->getAgencyApi();
```

## Class Name

`AgencyApi`

All methods accept a **Request Model** built with the corresponding `*RequestBuilder`. Agency endpoints require the `Agent-Merchant-Id` header; configure it once on the client via `JPayApiClientBuilder::header('Agent-Merchant-Id', '...')`. When `apiKey` is configured, the SDK auto-generates the `sign` field for outbound requests.

## Methods

| Method | Endpoint | Request | Response |
| --- | --- | --- | --- |
| [`bankCreate()`](#bank-create) | `POST /pay/bank/create` | `BankCreateRequest` | `PayBankCreateResponse` |
| [`bankUpdate()`](#bank-update) | `POST /pay/bank/update` | `BankUpdateRequest` | `PayBankUpdateResponse` |
| [`merchantCreate()`](#merchant-create) | `POST /pay/merchant/create` | `MerchantCreateRequest` | `PayMerchantCreateResponse` |
| [`merchantList()`](#merchant-list) | `POST /pay/merchant/list` | `MerchantListRequest` | `PayMerchantListResponse` |
| [`merchantQuery()`](#merchant-query) | `POST /pay/merchant/query` | `MerchantQueryRequest` | `PayMerchantQueryResponse` |
| [`merchantUpdate()`](#merchant-update) | `POST /pay/merchant/update` | `MerchantUpdateRequest` | `PayMerchantUpdateResponse` |
| [`personCreate()`](#person-create) | `POST /pay/merchant_person/create` | `PersonCreateRequest` | `PayMerchantPersonCreateResponse` |
| [`personDelete()`](#person-delete) | `POST /pay/merchant_person/delete` | `PersonDeleteRequest` | `PayMerchantPersonDeleteResponse` |
| [`personUpdate()`](#person-update) | `POST /pay/merchant_person/update` | `PersonUpdateRequest` | `PayMerchantPersonUpdateResponse` |
| [`orderList()`](#order-list) | `POST /pay/order/list` | `OrderListRequest` | `PayOrderListResponse` |


# Bank Create

Add a bank account to an existing merchant under the agent account.

:information_source: **Note** Requires the `Agent-Merchant-Id` header (set on the client).

```php
function bankCreate(BankCreateRequest $request): ApiResponse
```

## Parameters

| Property | API Field / Header | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `memberid` | `memberid` | `string` | ✓ | Merchant ID |
| `type` | `type` | `string` | ✓ | `china` (CNY only) or `other` |
| `bankName` | `bank_name` | `string` | ✓ | Bank name |
| `account` | `account` | `string` | ✓ | Account number |
| `sign` | `sign` | `string` | ✓ | MD5 signature (auto-generated when `apiKey` is configured) |
| `subbranch` | `subbranch` | `string` | — | Branch name |
| `address` | `address` | `string` | — | Bank address |
| `swiftCode` | `swift_code` | `string` | — | SWIFT code (required for `other` type) |
| `remark` | `remark` | `string` | — | Remark |

## Response Type

**200** — `PayBankCreateResponse` via `getResult()`.

## Example Usage

```php
use JPayApiLib\Models\Requests\Builders\BankCreateRequestBuilder;

$request = BankCreateRequestBuilder::init()
    ->memberid('10153')
    ->type('other')
    ->bankName('Test Bank')
    ->account('1234567890')
    ->swiftCode('TESTUS33')
    ->build();

$apiResponse = $client->getAgencyApi()->bankCreate($request);
```


# Bank Update

Update an existing bank account under the agent account.

```php
function bankUpdate(BankUpdateRequest $request): ApiResponse
```

## Parameters

| Property | API Field / Header | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `memberid` | `memberid` | `string` | ✓ | Merchant ID |
| `id` | `id` | `string` | ✓ | Bank account ID to update |
| `sign` | `sign` | `string` | ✓ | MD5 signature (auto-generated when `apiKey` is configured) |
| `bankName` | `bank_name` | `string` | — | Bank name |
| `account` | `account` | `string` | — | Account number |
| `subbranch` | `subbranch` | `string` | — | Branch name |
| `address` | `address` | `string` | — | Bank address |
| `swiftCode` | `swift_code` | `string` | — | SWIFT code |
| `remark` | `remark` | `string` | — | Remark |

## Response Type

**200** — `PayBankUpdateResponse` via `getResult()`.

## Example Usage

```php
use JPayApiLib\Models\Requests\Builders\BankUpdateRequestBuilder;

$request = BankUpdateRequestBuilder::init()
    ->memberid('10011')
    ->id('bank_account_id')
    ->bankName('Updated Bank')
    ->build();

$apiResponse = $client->getAgencyApi()->bankUpdate($request);
```


# Merchant Create

Create a new merchant under the agent account.

```php
function merchantCreate(MerchantCreateRequest $request): ApiResponse
```

## Parameters

| Property | API Field / Header | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `email` | `email` | `string` | ✓ | Merchant email |
| `country` | `country` | `string` | ✓ | Merchant country code |
| `sign` | `sign` | `string` | ✓ | MD5 signature (auto-generated when `apiKey` is configured) |

## Response Type

**200** — `PayMerchantCreateResponse` via `getResult()`.

## Example Usage

```php
use JPayApiLib\Models\Requests\Builders\MerchantCreateRequestBuilder;

$request = MerchantCreateRequestBuilder::init()
    ->email('merchant@example.com')
    ->country('US')
    ->build();

$apiResponse = $client->getAgencyApi()->merchantCreate($request);
```


# Merchant List

Retrieve a paginated list of merchants under the agent account.

```php
function merchantList(MerchantListRequest $request): ApiResponse
```

## Parameters

| Property | API Field / Header | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `sign` | `sign` | `string` | ✓ | MD5 signature (auto-generated when `apiKey` is configured) |
| `page` | `page` | `string` | — | Page number (default: 1) |
| `size` | `size` | `string` | — | Page size (default: 20) |

## Response Type

**200** — `PayMerchantListResponse` via `getResult()`.

## Example Usage

```php
use JPayApiLib\Models\Requests\Builders\MerchantListRequestBuilder;

$request = MerchantListRequestBuilder::init()
    ->page('1')
    ->size('20')
    ->build();

$apiResponse = $client->getAgencyApi()->merchantList($request);
```


# Merchant Query

Retrieve detailed information for a single merchant.

```php
function merchantQuery(MerchantQueryRequest $request): ApiResponse
```

## Parameters

| Property | API Field / Header | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `memberid` | `memberid` | `string` | ✓ | Merchant ID |
| `sign` | `sign` | `string` | ✓ | MD5 signature (auto-generated when `apiKey` is configured) |

## Response Type

**200** — `PayMerchantQueryResponse` via `getResult()`.

## Example Usage

```php
use JPayApiLib\Models\Requests\Builders\MerchantQueryRequestBuilder;

$request = MerchantQueryRequestBuilder::init()
    ->memberid('10011')
    ->build();

$apiResponse = $client->getAgencyApi()->merchantQuery($request);
```


# Merchant Update

Update an existing merchant under the agent account.

```php
function merchantUpdate(MerchantUpdateRequest $request): ApiResponse
```

## Parameters

| Property | API Field / Header | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `memberid` | `memberid` | `string` | ✓ | Merchant ID to update |
| `sign` | `sign` | `string` | ✓ | MD5 signature (auto-generated when `apiKey` is configured) |

## Response Type

**200** — `PayMerchantUpdateResponse` via `getResult()`.

## Example Usage

```php
use JPayApiLib\Models\Requests\Builders\MerchantUpdateRequestBuilder;

$request = MerchantUpdateRequestBuilder::init()
    ->memberid('10011')
    ->build();

$apiResponse = $client->getAgencyApi()->merchantUpdate($request);
```


# Person Create

Add a person record to an existing merchant under the agent account.

```php
function personCreate(PersonCreateRequest $request): ApiResponse
```

## Parameters

| Property | API Field / Header | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `memberid` | `memberid` | `string` | ✓ | Merchant ID |
| `idNumber` | `id_number` | `string` | ✓ | Identity document number |
| `firstName` | `first_name` | `string` | ✓ | First name |
| `lastName` | `last_name` | `string` | ✓ | Last name |
| `birthday` | `birthday` | `string` | ✓ | Date of birth |
| `phone` | `phone` | `string` | ✓ | Phone number |
| `percentOwnership` | `percent_ownership` | `string` | ✓ | Ownership percentage |
| `certIssueDate` | `cert_issue_date` | `string` | ✓ | ID issue date |
| `sign` | `sign` | `string` | ✓ | MD5 signature (auto-generated when `apiKey` is configured) |
| `certExpireDate` | `cert_expire_date` | `string` | — | ID expiration date |
| `title` | `title` | `string` | — | Job title (e.g. CEO) |

## Response Type

**200** — `PayMerchantPersonCreateResponse` via `getResult()`.

## Example Usage

```php
use JPayApiLib\Models\Requests\Builders\PersonCreateRequestBuilder;

$request = PersonCreateRequestBuilder::init()
    ->memberid('10011')
    ->idNumber('ID123456')
    ->firstName('John')
    ->lastName('Doe')
    ->birthday('1990-01-01')
    ->phone('1234567890')
    ->percentOwnership('100')
    ->certIssueDate('2020-01-01')
    ->build();

$apiResponse = $client->getAgencyApi()->personCreate($request);
```


# Person Delete

Remove a person record from a merchant under the agent account.

```php
function personDelete(PersonDeleteRequest $request): ApiResponse
```

## Parameters

| Property | API Field / Header | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `personId` | `person_id` | `string` | ✓ | Person ID to delete |
| `sign` | `sign` | `string` | ✓ | MD5 signature (auto-generated when `apiKey` is configured) |

## Response Type

**200** — `PayMerchantPersonDeleteResponse` via `getResult()`.

## Example Usage

```php
use JPayApiLib\Models\Requests\Builders\PersonDeleteRequestBuilder;

$request = PersonDeleteRequestBuilder::init()
    ->personId('person_id_123')
    ->build();

$apiResponse = $client->getAgencyApi()->personDelete($request);
```


# Person Update

Update an existing person record under the agent account.

```php
function personUpdate(PersonUpdateRequest $request): ApiResponse
```

## Parameters

| Property | API Field / Header | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `personId` | `person_id` | `string` | ✓ | Person ID to update |
| `sign` | `sign` | `string` | ✓ | MD5 signature (auto-generated when `apiKey` is configured) |
| `idNumber` | `id_number` | `string` | — | Identity document number |
| `firstName` | `first_name` | `string` | — | First name |
| `lastName` | `last_name` | `string` | — | Last name |
| `birthday` | `birthday` | `string` | — | Date of birth |
| `phone` | `phone` | `string` | — | Phone number |
| `percentOwnership` | `percent_ownership` | `string` | — | Ownership percentage |
| `certIssueDate` | `cert_issue_date` | `string` | — | ID issue date |
| `certExpireDate` | `cert_expire_date` | `string` | — | ID expiration date |
| `title` | `title` | `string` | — | Job title |

## Response Type

**200** — `PayMerchantPersonUpdateResponse` via `getResult()`.

## Example Usage

```php
use JPayApiLib\Models\Requests\Builders\PersonUpdateRequestBuilder;

$request = PersonUpdateRequestBuilder::init()
    ->personId('person_id_123')
    ->phone('9876543210')
    ->build();

$apiResponse = $client->getAgencyApi()->personUpdate($request);
```


# Order List

Query a paginated list of orders for a merchant under the agent account.

```php
function orderList(OrderListRequest $request): ApiResponse
```

## Parameters

| Property | API Field / Header | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `payMemberid` | `pay_memberid` | `string` | ✓ | Merchant ID to query orders for |
| `sign` | `sign` | `string` | ✓ | MD5 signature (auto-generated when `apiKey` is configured) |
| `page` | `page` | `string` | — | Page number (default: 1) |
| `size` | `size` | `string` | — | Page size (default: 20) |
| `payApplydateStart` | `pay_applydate_start` | `string` | — | Order start date (inclusive) |
| `payApplydateEnd` | `pay_applydate_end` | `string` | — | Order end date (inclusive) |

## Response Type

**200** — `PayOrderListResponse` via `getResult()`.

## Example Usage

```php
use JPayApiLib\Models\Requests\Builders\OrderListRequestBuilder;

$request = OrderListRequestBuilder::init()
    ->payMemberid('10011')
    ->page('1')
    ->size('20')
    ->payApplydateStart('2026-01-01')
    ->payApplydateEnd('2026-01-31')
    ->build();

$apiResponse = $client->getAgencyApi()->orderList($request);
```
