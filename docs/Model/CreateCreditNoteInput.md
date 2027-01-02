# CreateCreditNoteInput

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**invoice_id** | **string** | The ID of the invoice to issue a credit note for |
**amount_minor** | [**MoneyMinor**](MoneyMinor.md) | Amount to credit in minor units (cents). Capped at 2,000,000,000 to stay below the 32-bit integer ceiling of the underlying DB column. |
**tax_amount_minor** | [**MoneyMinor**](MoneyMinor.md) | Tax portion of the credit in minor units (cents). For UK/EU VAT compliance. Capped at 2,000,000,000. | [optional]
**line_allocation_version** | **string** | Version of the explicit credit-note line allocation contract | [optional]
**line_allocations** | [**\RevKeen\Model\CreditNoteLineAllocationInputV1[]**](CreditNoteLineAllocationInputV1.md) | Exact source invoice lines and amounts being credited | [optional]
**credit_method** | **string** | How the credit should be applied | [optional] [default to 'refund_to_payment_method']
**reason** | **string** | Reason for the credit note | [optional]
**reason_code** | **string** | Standardized reason code | [optional]
**cancel_subscription** | **bool** | Cancel the invoice&#39;s subscription immediately, after any refund succeeds. The cancel happens after the response, so &#x60;subscription_canceled&#x60; is false in it. Requires the &#x60;subscriptions:write&#x60; scope. | [optional] [default to false]
**is_prorated** | **bool** | Whether this credit note represents a prorated amount | [optional]
**proration_days_total** | **int** | Total days in the billing period (for prorated credits). Constrained to 1–366. | [optional]
**proration_days_unused** | **int** | Unused days in the billing period (for prorated credits). Must be &lt;&#x3D; proration_days_total. Constrained to 0–366. | [optional]
**idempotency_key** | **string** | Idempotency key to prevent duplicate credit notes | [optional]
**metadata** | **array<string,mixed>** | Arbitrary key-value metadata. &#x60;reversal_operations&#x60; and &#x60;cancel_subscription_requested&#x60; are reserved for RevKeen processing state and are removed before storage. | [optional]
**auto_route** | **bool** | When true, automatically trigger the process-credit-note task for multi-gateway reversal routing. Response will include gateway_operations array. Always combine with &#x60;idempotency_key&#x60; to avoid duplicate gateway operations. | [optional] [default to false]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
