# RevKeen\OrdersApi

An order is one sale from any channel: checkout, payment link, storefront, terminal, subscription or manual. It carries the lines, totals and status of the sale, and links to its invoice when it has one; a sale paid at the till may have none. Read-only. Available from API version &#x60;2026-12-10&#x60;; on an earlier version these operations answer 404.  **Required Scopes:** - &#x60;orders:read&#x60; - List and retrieve orders

All URIs are relative to https://api.revkeen.com/v2, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**ordersGet()**](OrdersApi.md#ordersGet) | **GET** /orders/{id} | Retrieve an order |
| [**ordersList()**](OrdersApi.md#ordersList) | **GET** /orders | List orders |


## `ordersGet()`

```php
ordersGet($id): \RevKeen\Model\Order
```

Retrieve an order

Retrieve one of the authenticated merchant's orders, with its lines, by its `ord_…` id or uuid. A fulfillment id (`ORD-…`) is not an order id and is rejected with 400.  Available from API version `2026-12-10`: send `RevKeen-Version: 2026-12-10`. On an earlier version this operation answers 404 `resource_not_found`.  ---  **Related endpoints**  - `GET /orders` — List orders  **Common errors**  - `400 invalid_request` — malformed payload or failed validation. - `401 authentication_error` — missing, invalid, expired, or revoked credential. Codes: `authentication_failed`, `invalid_api_key`, `expired_api_key`, `api_key_revoked`, `session_invalid`, `merchant_required`. Carries a `WWW-Authenticate: Bearer` challenge. - `403 authorization_error` — the caller is identified but the action is denied. Codes include `insufficient_permissions`, `ip_not_allowed`, `merchant_mismatch`, and `origin_not_allowed`. - `404 resource_missing` — the referenced resource does not exist or is not visible to your key.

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


$apiInstance = new RevKeen\Api\OrdersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = ord_abc123; // string | Order public ID (`ord_…`) or UUID.

try {
    $result = $apiInstance->ordersGet($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OrdersApi->ordersGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Order public ID (&#x60;ord_…&#x60;) or UUID. | |

### Return type

[**\RevKeen\Model\Order**](../Model/Order.md)

### Authorization

[apiKey](../../README.md#apiKey), [oauth2](../../README.md#oauth2), [oauth2](../../README.md#oauth2)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `ordersList()`

```php
ordersList($status, $channel, $customer_id, $created_gte, $created_lte, $utm_campaign, $limit, $starting_after, $ending_before): \RevKeen\Model\OrderListResponse
```

List orders

List the authenticated merchant's orders (sales from every channel), newest first.  `starting_after` and `ending_before` are mutually exclusive: supply at most one. Sending both is rejected with 400 `parameter_invalid`. A cursor must name an order of the authenticated merchant; an unknown id is rejected with 400 `resource_missing`.  **Pagination**  Cursor-based: `limit` (default 20, max 100) with `starting_after` or `ending_before`. The response carries `has_more`.  Available from API version `2026-12-10`: send `RevKeen-Version: 2026-12-10`. On an earlier version this operation answers 404 `resource_not_found`.  ---  **Related endpoints**  - `GET /orders/{id}` — Retrieve an order  **Common errors**  - `400 invalid_request` — malformed payload or failed validation. - `401 authentication_error` — missing, invalid, expired, or revoked credential. Codes: `authentication_failed`, `invalid_api_key`, `expired_api_key`, `api_key_revoked`, `session_invalid`, `merchant_required`. Carries a `WWW-Authenticate: Bearer` challenge. - `403 authorization_error` — the caller is identified but the action is denied. Codes include `insufficient_permissions`, `ip_not_allowed`, `merchant_mismatch`, and `origin_not_allowed`. - `404 resource_missing` — the referenced resource does not exist or is not visible to your key.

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


$apiInstance = new RevKeen\Api\OrdersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$status = 'status_example'; // string | Only orders with this status
$channel = 'channel_example'; // string | Only orders from this channel
$customer_id = 'customer_id_example'; // string | Only orders of this customer
$created_gte = 3.4; // float | Only orders created at or after this time (Unix timestamp, seconds)
$created_lte = 3.4; // float | Only orders created at or before this time (Unix timestamp, seconds)
$utm_campaign = 'utm_campaign_example'; // string | Only orders whose `attribution.utm_campaign` is exactly this, renewals of a customer the campaign won included
$limit = 20; // int | Maximum number of orders to return (1-100, default 20)
$starting_after = ord_abc123; // string | Cursor for pagination: return orders after this order (its `ord_…` id or uuid). Mutually exclusive with `ending_before`: supplying both is rejected with 400 `parameter_invalid`. The id must name an order of the authenticated merchant, or the request is rejected with 400 `resource_missing`.
$ending_before = ord_abc123; // string | Cursor for pagination: return orders before this order (its `ord_…` id or uuid). Mutually exclusive with `starting_after`: supplying both is rejected with 400 `parameter_invalid`. The id must name an order of the authenticated merchant, or the request is rejected with 400 `resource_missing`.

try {
    $result = $apiInstance->ordersList($status, $channel, $customer_id, $created_gte, $created_lte, $utm_campaign, $limit, $starting_after, $ending_before);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OrdersApi->ordersList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **status** | **string**| Only orders with this status | [optional] |
| **channel** | **string**| Only orders from this channel | [optional] |
| **customer_id** | **string**| Only orders of this customer | [optional] |
| **created_gte** | **float**| Only orders created at or after this time (Unix timestamp, seconds) | [optional] |
| **created_lte** | **float**| Only orders created at or before this time (Unix timestamp, seconds) | [optional] |
| **utm_campaign** | **string**| Only orders whose &#x60;attribution.utm_campaign&#x60; is exactly this, renewals of a customer the campaign won included | [optional] |
| **limit** | **int**| Maximum number of orders to return (1-100, default 20) | [optional] [default to 20] |
| **starting_after** | **string**| Cursor for pagination: return orders after this order (its &#x60;ord_…&#x60; id or uuid). Mutually exclusive with &#x60;ending_before&#x60;: supplying both is rejected with 400 &#x60;parameter_invalid&#x60;. The id must name an order of the authenticated merchant, or the request is rejected with 400 &#x60;resource_missing&#x60;. | [optional] |
| **ending_before** | **string**| Cursor for pagination: return orders before this order (its &#x60;ord_…&#x60; id or uuid). Mutually exclusive with &#x60;starting_after&#x60;: supplying both is rejected with 400 &#x60;parameter_invalid&#x60;. The id must name an order of the authenticated merchant, or the request is rejected with 400 &#x60;resource_missing&#x60;. | [optional] |

### Return type

[**\RevKeen\Model\OrderListResponse**](../Model/OrderListResponse.md)

### Authorization

[apiKey](../../README.md#apiKey), [oauth2](../../README.md#oauth2), [oauth2](../../README.md#oauth2)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
