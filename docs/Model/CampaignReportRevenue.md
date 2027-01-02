# CampaignReportRevenue

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**currency** | **string** | ISO 4217 currency code |
**sales** | **int** | First sales paid in this currency. The currencies add up to the campaign&#39;s &#x60;sales&#x60;. |
**first_sales** | **int** | Revenue from first sales, in minor units, net of refunds |
**average_order_value** | **int** | What a first sale was worth on average in this currency, in minor units: the amount paid, tax and shipping included, before refunds, rounded half up. Null when &#x60;sales&#x60; is 0. |
**renewals** | **int** | Revenue from renewals and subscription updates, in minor units, net of refunds |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
