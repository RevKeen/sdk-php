# CreateTerminalPaymentRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**device_id** | **string** | The ID of the terminal device to send the payment to. Use List Devices to discover available device IDs. Even merchants with a single terminal must pass the device_id explicitly — there is no auto-routing fallback. |
**amount_minor** | [**MoneyMinor**](MoneyMinor.md) | Amount in minor units (e.g., pence for GBP, cents for USD) |
**currency** | **string** | ISO 4217 currency code |
**invoice_id** | **string** | The invoice to charge. Omit for walk-in or ad-hoc payments where no invoice exists. When omitted, the terminal payment is recorded without an invoice association. | [optional]
**reference** | **string** | Custom reference for the payment. Auto-generated if not provided. | [optional]
**line_items** | [**\RevKeen\Model\TerminalPaymentLineItem[]**](TerminalPaymentLineItem.md) | The items sold, for a walk-in sale with no invoice_id. They are saved on the sale&#39;s transaction and printed on its receipt. Each line&#39;s amounts are whole minor units, and discount_amount_minor is required (0 for none). The lines&#39; gross amounts must add up to amount_minor exactly, or the request is refused with 422 invalid_line_items before the terminal is asked to read a card. Not allowed together with invoice_id: an invoiced sale&#39;s lines are the invoice&#39;s. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
