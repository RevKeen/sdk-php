# RevKeen\CustomerMetersApi



All URIs are relative to https://api.revkeen.com/v2, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**customerMetersGet()**](CustomerMetersApi.md#customerMetersGet) | **GET** /customer-meters/{customer_id}/{meter_id} | Retrieve a customer-meter aggregate |
| [**customerMetersList()**](CustomerMetersApi.md#customerMetersList) | **GET** /customer-meters | List a customer&#39;s meter usage |


## `customerMetersGet()`

```php
customerMetersGet($customer_id, $meter_id): \RevKeen\Model\CustomerMeterResponse
```

Retrieve a customer-meter aggregate

Returns a customer's usage on one meter, calculated with the meter's own aggregation over all usage ever received. Archived meters are returned. For a time range, list the customer's meters with `meter_id`, `start_time` and `end_time`.  Returns 404 only if the meter itself does not exist on the merchant — if the meter exists but the customer has zero events, the response returns an aggregate with `total_quantity: 0`, `event_count: 0`, `last_event_at: null`.  ---  **Related endpoints**  - `GET /customer-meters` — List a customer's meter usage  **Common errors**  - `401 authentication_error` — missing, invalid, expired, or revoked credential. Codes: `authentication_failed`, `invalid_api_key`, `expired_api_key`, `api_key_revoked`, `session_invalid`, `merchant_required`. Carries a `WWW-Authenticate: Bearer` challenge. - `404 resource_missing` — the referenced resource does not exist or is not visible to your key.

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


$apiInstance = new RevKeen\Api\CustomerMetersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$customer_id = 'customer_id_example'; // string | Customer UUID
$meter_id = 'meter_id_example'; // string | Meter UUID

try {
    $result = $apiInstance->customerMetersGet($customer_id, $meter_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CustomerMetersApi->customerMetersGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **customer_id** | **string**| Customer UUID | |
| **meter_id** | **string**| Meter UUID | |

### Return type

[**\RevKeen\Model\CustomerMeterResponse**](../Model/CustomerMeterResponse.md)

### Authorization

[apiKey](../../README.md#apiKey), [oauth2](../../README.md#oauth2), [oauth2](../../README.md#oauth2)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `customerMetersList()`

```php
customerMetersList($customer_id, $meter_id, $start_time, $end_time, $include_archived): \RevKeen\Model\CustomerMeterList
```

List a customer's meter usage

Returns a customer's usage on each of your meters. Each quantity uses the meter's own aggregation, so a `max` meter returns its highest reading and a `count_unique` meter its distinct values.  Send `start_time` and `end_time` for a time range, such as the customer's billing period. Without them the quantities cover all usage ever received. Archived meters are left out unless you set `include_archived=true` or name one with `meter_id`.  For usage against an allowance in the current billing period, use `GET /v2/usage/balance`.  ---  **Related endpoints**  - `GET /customer-meters/{customer_id}/{meter_id}` — Retrieve a customer-meter aggregate  **Common errors**  - `400 invalid_request` — malformed payload or failed validation. - `401 authentication_error` — missing, invalid, expired, or revoked credential. Codes: `authentication_failed`, `invalid_api_key`, `expired_api_key`, `api_key_revoked`, `session_invalid`, `merchant_required`. Carries a `WWW-Authenticate: Bearer` challenge.  **Pagination**  Offset-based with `limit` (default 25, max 100) and `offset`. The response `pagination` block includes `total` and `hasMore`. See [the pagination guide](/docs/fundamentals/pagination) for SDK auto-paging helpers.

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


$apiInstance = new RevKeen\Api\CustomerMetersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$customer_id = 'customer_id_example'; // string | Customer UUID. Required — customer-meters are not queryable merchant-wide via this endpoint. Use /v2/meters for merchant-level meter definitions.
$meter_id = 'meter_id_example'; // string | Optional single-meter filter. When provided, the response contains at most one entry.
$start_time = 2026-03-01T00:00:00Z; // \DateTime | Start of the time range (ISO 8601), inclusive. Usage counts by when RevKeen received it, as on invoices, not by the event's `timestamp`. Send with `end_time`. Without a time range, all usage ever received is counted.
$end_time = 2026-04-01T00:00:00Z; // \DateTime | End of the time range (ISO 8601), exclusive. Send with `start_time`.
$include_archived = false; // string | Set to `true` to include archived meters. Default `false`.

try {
    $result = $apiInstance->customerMetersList($customer_id, $meter_id, $start_time, $end_time, $include_archived);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CustomerMetersApi->customerMetersList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **customer_id** | **string**| Customer UUID. Required — customer-meters are not queryable merchant-wide via this endpoint. Use /v2/meters for merchant-level meter definitions. | |
| **meter_id** | **string**| Optional single-meter filter. When provided, the response contains at most one entry. | [optional] |
| **start_time** | **\DateTime**| Start of the time range (ISO 8601), inclusive. Usage counts by when RevKeen received it, as on invoices, not by the event&#39;s &#x60;timestamp&#x60;. Send with &#x60;end_time&#x60;. Without a time range, all usage ever received is counted. | [optional] |
| **end_time** | **\DateTime**| End of the time range (ISO 8601), exclusive. Send with &#x60;start_time&#x60;. | [optional] |
| **include_archived** | **string**| Set to &#x60;true&#x60; to include archived meters. Default &#x60;false&#x60;. | [optional] |

### Return type

[**\RevKeen\Model\CustomerMeterList**](../Model/CustomerMeterList.md)

### Authorization

[apiKey](../../README.md#apiKey), [oauth2](../../README.md#oauth2), [oauth2](../../README.md#oauth2)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
