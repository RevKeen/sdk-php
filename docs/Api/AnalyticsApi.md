# RevKeen\AnalyticsApi

Revenue analytics including MRR summaries, time-series data, accounts receivable aging, days sales outstanding (DSO), and customer lifetime value (LTV), plus a campaign report (visits, sales and revenue per campaign). The campaign report is available to API keys. Every other endpoint here is dashboard-only and not available to API keys.  **Required Scopes:** - &#x60;analytics:read&#x60; - Access analytics endpoints

All URIs are relative to https://api.revkeen.com/v2, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**analyticsCampaignsReport()**](AnalyticsApi.md#analyticsCampaignsReport) | **GET** /analytics/campaigns | Campaign report |


## `analyticsCampaignsReport()`

```php
analyticsCampaignsReport($from, $to): \RevKeen\Model\CampaignReport
```

Campaign report

Visits, sales and revenue for each campaign, identified by the `utm_source`, `utm_medium` and `utm_campaign` of your links. Visits are dated by when the link was opened, sales by when the order was paid. A renewal counts towards the campaign of the sale that started the subscription.  **Required scope:** `analytics:read`  ---  **Common errors**  - `400 invalid_request` — malformed payload or failed validation. - `401 authentication_error` — missing, invalid, expired, or revoked credential. Codes: `authentication_failed`, `invalid_api_key`, `expired_api_key`, `api_key_revoked`, `session_invalid`, `merchant_required`. Carries a `WWW-Authenticate: Bearer` challenge. - `403 authorization_error` — the caller is identified but the action is denied. Codes include `insufficient_permissions`, `ip_not_allowed`, `merchant_mismatch`, and `origin_not_allowed`.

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


$apiInstance = new RevKeen\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$from = 2026-11-01T00:00:00Z; // \DateTime | Start of the range (RFC 3339 date-time). Defaults to 30 days before `to`. The range may be at most 367 days.
$to = 2026-11-30T23:59:59Z; // \DateTime | End of the range, inclusive (RFC 3339 date-time). Defaults to now.

try {
    $result = $apiInstance->analyticsCampaignsReport($from, $to);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->analyticsCampaignsReport: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **from** | **\DateTime**| Start of the range (RFC 3339 date-time). Defaults to 30 days before &#x60;to&#x60;. The range may be at most 367 days. | [optional] |
| **to** | **\DateTime**| End of the range, inclusive (RFC 3339 date-time). Defaults to now. | [optional] |

### Return type

[**\RevKeen\Model\CampaignReport**](../Model/CampaignReport.md)

### Authorization

[apiKey](../../README.md#apiKey), [oauth2](../../README.md#oauth2), [oauth2](../../README.md#oauth2)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
