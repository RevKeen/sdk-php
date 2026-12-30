# UsageEconomicsMeter

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**meter_id** | **string** | Meter ID |
**meter_name** | **string** | Meter display name |
**estimated_amount_minor** | [**MoneyMinor**](MoneyMinor.md) | Estimated charge for overage in minor units |
**total_cost_minor** | [**MoneyMinor**](MoneyMinor.md) | Sum of event cost annotations. Null when no cost data exists. |
**projected_margin_minor** | [**MoneyMinor**](MoneyMinor.md) | Estimated charge minus event cost. Null when no cost data exists. |
**currency** | **string** | Currency code |
**period_start** | **string** | Current billing period start (ISO 8601) |
**period_end** | **string** | Current billing period end (ISO 8601) |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
