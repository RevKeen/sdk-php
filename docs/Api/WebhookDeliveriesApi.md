# RevKeen\WebhookDeliveriesApi



All URIs are relative to https://api.revkeen.com/v2, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**webhookDeliveriesGet()**](WebhookDeliveriesApi.md#webhookDeliveriesGet) | **GET** /webhook-deliveries/{id} | Retrieve a webhook delivery |
| [**webhookDeliveriesList()**](WebhookDeliveriesApi.md#webhookDeliveriesList) | **GET** /webhook-deliveries | List webhook deliveries |
| [**webhookDeliveriesRetry()**](WebhookDeliveriesApi.md#webhookDeliveriesRetry) | **POST** /webhook-deliveries/{id}/retry | Retry a webhook delivery |


## `webhookDeliveriesGet()`

```php
webhookDeliveriesGet($id): \RevKeen\Model\WebhookDeliveryResponse
```

Retrieve a webhook delivery

Retrieve the details of a single webhook delivery including its last attempt outcome.  ---  **Related endpoints**  - `GET /webhook-deliveries` — List webhook deliveries - `POST /webhook-deliveries/{id}/retry` — Retry a webhook delivery  **Common errors**  - `404 resource_missing` — the referenced resource does not exist or is not visible to your key.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apiKey
$config = RevKeen\Configuration::getDefaultConfiguration()->setApiKey('x-api-key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RevKeen\Configuration::getDefaultConfiguration()->setApiKeyPrefix('x-api-key', 'Bearer');

// Configure OAuth2 access token for authorization: oauth2
$config = RevKeen\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: oauth2
$config = RevKeen\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new RevKeen\Api\WebhookDeliveriesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Webhook delivery ID

try {
    $result = $apiInstance->webhookDeliveriesGet($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WebhookDeliveriesApi->webhookDeliveriesGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Webhook delivery ID | |

### Return type

[**\RevKeen\Model\WebhookDeliveryResponse**](../Model/WebhookDeliveryResponse.md)

### Authorization

[apiKey](../../README.md#apiKey), [oauth2](../../README.md#oauth2), [oauth2](../../README.md#oauth2)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `webhookDeliveriesList()`

```php
webhookDeliveriesList($endpoint_id, $event_id, $status, $limit, $starting_after, $ending_before): \RevKeen\Model\WebhookDeliveryListResponse
```

List webhook deliveries

List individual webhook delivery attempts across all endpoints for the authenticated merchant. Use filters to scope to a specific endpoint, a specific event, or a specific delivery status. Results are returned in reverse chronological order. A cursor (`starting_after`, `ending_before`) must name a delivery of the authenticated merchant; an unknown id is rejected with 400 `resource_missing`.  ---  **Related endpoints**  - `GET /webhook-deliveries/{id}` — Retrieve a webhook delivery - `POST /webhook-deliveries/{id}/retry` — Retry a webhook delivery  **Common errors**  - `400 invalid_request` — malformed payload or failed validation. - `401 authentication_error` — missing, invalid, expired, or revoked credential. Codes: `authentication_failed`, `invalid_api_key`, `expired_api_key`, `api_key_revoked`, `session_invalid`, `merchant_required`. Carries a `WWW-Authenticate: Bearer` challenge.  **Pagination**  Offset-based with `limit` (default 25, max 100) and `offset`. The response `pagination` block includes `total` and `hasMore`. See [the pagination guide](/docs/fundamentals/pagination) for SDK auto-paging helpers.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apiKey
$config = RevKeen\Configuration::getDefaultConfiguration()->setApiKey('x-api-key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RevKeen\Configuration::getDefaultConfiguration()->setApiKeyPrefix('x-api-key', 'Bearer');

// Configure OAuth2 access token for authorization: oauth2
$config = RevKeen\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: oauth2
$config = RevKeen\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new RevKeen\Api\WebhookDeliveriesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$endpoint_id = 'endpoint_id_example'; // string | Filter by webhook endpoint ID
$event_id = 'event_id_example'; // string | Filter by source event ID
$status = 'status_example'; // string | Filter by delivery status
$limit = 20; // int | Maximum number of deliveries to return (1-100, default 20).
$starting_after = 'starting_after_example'; // string | Cursor — return deliveries created before the row with this ID.
$ending_before = 'ending_before_example'; // string | Cursor — return deliveries created after the row with this ID.

try {
    $result = $apiInstance->webhookDeliveriesList($endpoint_id, $event_id, $status, $limit, $starting_after, $ending_before);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WebhookDeliveriesApi->webhookDeliveriesList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **endpoint_id** | **string**| Filter by webhook endpoint ID | [optional] |
| **event_id** | **string**| Filter by source event ID | [optional] |
| **status** | **string**| Filter by delivery status | [optional] |
| **limit** | **int**| Maximum number of deliveries to return (1-100, default 20). | [optional] [default to 20] |
| **starting_after** | **string**| Cursor — return deliveries created before the row with this ID. | [optional] |
| **ending_before** | **string**| Cursor — return deliveries created after the row with this ID. | [optional] |

### Return type

[**\RevKeen\Model\WebhookDeliveryListResponse**](../Model/WebhookDeliveryListResponse.md)

### Authorization

[apiKey](../../README.md#apiKey), [oauth2](../../README.md#oauth2), [oauth2](../../README.md#oauth2)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `webhookDeliveriesRetry()`

```php
webhookDeliveriesRetry($id): \RevKeen\Model\WebhookDeliveryRetryResponse
```

Retry a webhook delivery

Queue an immediate retry of this delivery. The delivery is marked `pending`, its attempt count is reset to 0 and `next_retry_at` is set to now, and it is queued for delivery at once. Calling retry on an already-pending delivery queues it again. Failed and dead-lettered deliveries can be retried; a delivery that already succeeded cannot (409 `already_succeeded`), and neither can one whose endpoint is disabled (409 `endpoint_disabled`).  ---  **Related endpoints**  - `GET /webhook-deliveries` — List webhook deliveries - `GET /webhook-deliveries/{id}` — Retrieve a webhook delivery  **Common errors**  - `404 resource_missing` — the referenced resource does not exist or is not visible to your key. - `409 conflict` — Idempotency-Key collision with a different body, or a concurrent state-transition conflict.  **Idempotency**  Pass an `Idempotency-Key` header (UUID v4 recommended) to make retries safe. Keys are valid for 24 hours; see [the idempotency guide](/docs/fundamentals/idempotency).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apiKey
$config = RevKeen\Configuration::getDefaultConfiguration()->setApiKey('x-api-key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RevKeen\Configuration::getDefaultConfiguration()->setApiKeyPrefix('x-api-key', 'Bearer');

// Configure OAuth2 access token for authorization: oauth2
$config = RevKeen\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: oauth2
$config = RevKeen\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new RevKeen\Api\WebhookDeliveriesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Webhook delivery ID

try {
    $result = $apiInstance->webhookDeliveriesRetry($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WebhookDeliveriesApi->webhookDeliveriesRetry: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Webhook delivery ID | |

### Return type

[**\RevKeen\Model\WebhookDeliveryRetryResponse**](../Model/WebhookDeliveryRetryResponse.md)

### Authorization

[apiKey](../../README.md#apiKey), [oauth2](../../README.md#oauth2), [oauth2](../../README.md#oauth2)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
