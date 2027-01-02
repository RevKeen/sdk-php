# Order

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Unique identifier for the order (&#x60;ord_…&#x60;) |
**object** | **string** | Object type |
**number** | **int** | The merchant&#39;s sequential order number, or null when none was assigned |
**customer_id** | **string** | The customer who bought, or null for an anonymous sale |
**channel** | **string** | Where the sale was made. |
**billing_reason** | **string** | Why the order exists: a one-off purchase, or the first, a renewal, a change or a metered cycle of a subscription. |
**status** | **string** | draft: not yet issued. open: issued, nothing paid. partially_paid: part of an invoiced order is paid. paid: settled in full. partially_refunded / refunded: money returned. void: cancelled before it was paid. |
**currency** | **string** | Three-letter ISO currency code, lowercase |
**subtotal** | **int** | Sum of line amounts before discount and tax, in minor units |
**discount** | **int** | Total discount in minor units |
**tax** | **int** | Total tax in minor units |
**total** | **int** | Amount of the sale including tax, in minor units |
**amount_paid** | **int** | Amount paid towards the order, in minor units |
**amount_refunded** | **int** | Amount refunded, in minor units |
**tax_behavior** | **string** | Whether line prices exclude or include tax, or null when the order carries no tax |
**invoice_id** | **string** | The order&#39;s invoice, or null when the sale has none |
**receipt_number** | **string** | Receipt number, when a receipt was issued |
**subscription_id** | **string** | The subscription the order bills, when it does |
**checkout_session_id** | **string** | The checkout session the sale came from, when it did |
**payment_link_id** | **string** | The payment link the sale came from, when it did |
**attribution** | [**\RevKeen\Model\CheckoutSessionAttribution**](CheckoutSessionAttribution.md) |  |
**lines** | [**\RevKeen\Model\OrderLine[]**](OrderLine.md) | The order&#39;s lines, in order |
**metadata** | **array<string,mixed>** | Key-value metadata stored on the order |
**created_at** | **\DateTime** | When the order was created (ISO 8601) |
**updated_at** | **\DateTime** | When the order was last updated (ISO 8601) |
**paid_at** | **\DateTime** | When the order was paid in full, or null |
**voided_at** | **\DateTime** | When the order was voided, or null |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
