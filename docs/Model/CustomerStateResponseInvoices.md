# CustomerStateResponseInvoices

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**overdue** | [**\RevKeen\Model\CustomerStateInvoice[]**](CustomerStateInvoice.md) | Overdue invoices, newest first, read on their own (up to 50). Overdue means unsettled and past due, in dunning, or marked overdue. |
**overdue_has_more** | **bool** | True when the customer has more overdue invoices than &#x60;overdue&#x60; holds. |
**recent** | [**\RevKeen\Model\CustomerStateInvoice[]**](CustomerStateInvoice.md) | The newest 10 invoices in any state. |
**recent_has_more** | **bool** | True when the customer has more invoices than &#x60;recent&#x60; holds. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
