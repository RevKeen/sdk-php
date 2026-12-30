# UsageEconomicsResponse

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**object** | **string** |  |
**meters** | [**\RevKeen\Model\UsageEconomicsMeter[]**](UsageEconomicsMeter.md) |  |
**total_estimated_amount_minor** | [**MoneyMinor**](MoneyMinor.md) | Total estimated charge across all meters |
**total_cost_minor** | [**MoneyMinor**](MoneyMinor.md) | Total event cost across all meters. Null when no cost data exists. |
**total_payment_processing_cost_minor** | [**MoneyMinor**](MoneyMinor.md) | Payment-processing cost from transaction_costs for matching paid transactions. Null when no matching settled/paid cost evidence is available. |
**total_platform_fee_minor** | [**MoneyMinor**](MoneyMinor.md) | RevKeen/platform fee from transaction_costs for matching paid transactions. Null when no matching settled/paid cost evidence is available. |
**projected_net_margin_minor** | [**MoneyMinor**](MoneyMinor.md) | Total estimated charge minus AI provider COGS, payment-processing cost, and platform fee. Projected: the period has not settled. Null until all cost inputs are available. |
**projected_net_margin_percent** | **float** | projected_net_margin_minor as a percentage of total_estimated_amount_minor. Null until projected net margin is available. |
**currency** | **string** | Currency code |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
