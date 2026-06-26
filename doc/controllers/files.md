# Files

```php
$filesApi = $client->getFilesApi();
```

## Class Name

`FilesApi`

## Methods

| 方法 | 端点 | Request | Response |
| --- | --- | --- | --- |
| [`upload()`](#upload) | `POST /pay/upload/file` | `UploadFileRequest` | `PayUploadFileResponse` |


# Upload

Upload a file for proof documents or other merchant use cases.

:information_source: **Note** This endpoint does not require authentication.

```php
function upload(UploadFileRequest $request): ApiResponse
```

## Parameters

| Property | API Field | Type | Required | Description |
| --- | --- | --- | --- | --- |
| `memberid` | `memberid` | `string` | ✓ | Merchant ID or Agent ID |
| `file` | `file` | `FileWrapper` | ✓ | File to upload |
| `sign` | `sign` | `string` | ✓ | MD5 signature |

## Response Type

**200** — `PayUploadFileResponse` via `getResult()`.

## Example Usage

```php
use JPayApiLib\Models\Requests\Builders\UploadFileRequestBuilder;
use JPayApiLib\Utils\FileWrapper;

$request = UploadFileRequestBuilder::init()
    ->memberid('10153')
    ->file(FileWrapper::createFromPath('/path/to/document.pdf'))
    ->build();

$apiResponse = $client->getFilesApi()->upload($request);

if ($apiResponse->isSuccess()) {
    /** @var \JPayApiLib\Models\PayUploadFileResponse $result */
    $result = $apiResponse->getResult();
    var_dump($result);
}
```
