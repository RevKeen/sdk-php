# InvoiceOverdueWebhookEventDataObject

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**object** | **string** |  |
**invoice_id** | **string** |  |
**customer_id** | **string** |  |
**subscription_id** | **string** |  |
**amount_minor** | [**MoneyMinor**](MoneyMinor.md) | The invoice total, in minor units. |
**currency** | **string** | ISO 4217 code. |
**due_date** | **\DateTime** |  |
**days_overdue** | **int** | Always 0: the event is sent once. |
**overdue_step** | **int** | Always 0: the event is sent once. |
**invoice_status** | **string** |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
