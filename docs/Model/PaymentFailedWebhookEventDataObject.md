# PaymentFailedWebhookEventDataObject

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**object** | **string** |  |
**invoice_id** | **string** |  |
**amount_minor** | [**MoneyMinor**](MoneyMinor.md) | Amount in minor units (pence, cents). |
**currency** | **string** | ISO 4217 code. |
**decline_category** | **string** |  |
**response_code** | **string** |  | [optional]
**transaction_id** | **string** |  | [optional]
**customer_id** | **string** |  | [optional]
**decline_type** | **string** |  | [optional]
**is_recoverable** | **bool** |  | [optional]
**gateway_transaction_id** | **string** |  | [optional]
**payment_method** | **string** |  | [optional]
**failure_reason** | **string** |  | [optional]
**terminal_payment_id** | **string** |  | [optional]
**channel** | **string** |  | [optional]
**provider** | **string** |  | [optional]
**device_id** | **string** |  | [optional]
**id** | **string** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
