# CustomerMeter

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**object** | **string** |  |
**customer_id** | **string** |  |
**meter_id** | **string** |  |
**meter_name** | **string** |  |
**meter_event_name** | **string** | The &#x60;event_name&#x60; the merchant&#39;s code posts to /v2/usage-events for this meter. |
**aggregation** | **string** | How the meter turns events into a quantity: &#x60;sum&#x60;, &#x60;count&#x60;, &#x60;count_unique&#x60;, &#x60;max&#x60; or &#x60;last&#x60;. |
**unit_name** | **string** | Human-readable unit for display (e.g. &#x60;tokens&#x60;, &#x60;requests&#x60;, &#x60;GB&#x60;). Merchant-configurable. |
**total_quantity** | **float** | The customer&#39;s usage on this meter, calculated with the meter&#39;s &#x60;aggregation&#x60;, over the time range asked for, or over all usage ever received when there is none. |
**event_count** | **int** | Number of usage events that contributed to the aggregate. Diagnostic — not the aggregate itself. |
**last_event_at** | **\DateTime** | The latest &#x60;timestamp&#x60; among the usage events counted. Null if none were counted. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
