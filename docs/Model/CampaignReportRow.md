# CampaignReportRow

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**utm_source** | **string** | The campaign&#39;s utm_source, null when its links carry none |
**utm_medium** | **string** | The campaign&#39;s utm_medium, null when its links carry none |
**utm_campaign** | **string** | The campaign&#39;s utm_campaign, null when its links carry none |
**visits** | **int** | Link visits with these tags in the range, known bots excluded |
**sales** | **int** | First sales paid in the range. Renewals are not counted. |
**conversion_rate** | **float** | &#x60;sales&#x60; divided by &#x60;visits&#x60;; null when there are no visits |
**new_customers** | **int** | Customers whose first ever paid order with you, through any channel, is one of this campaign&#39;s first sales in the range. Sales with no customer are not counted. |
**returning_customers** | **int** | The campaign&#39;s other customers with a first sale in the range: they had paid you before. A new customer who buys again is counted once, as new. |
**revenue** | [**\RevKeen\Model\CampaignReportRevenue[]**](CampaignReportRevenue.md) | One entry per currency. Never added across currencies. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
