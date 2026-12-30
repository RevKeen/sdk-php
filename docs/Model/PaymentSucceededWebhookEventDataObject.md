# PaymentSucceededWebhookEventDataObject

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**object** | **string** |  |
**amount_minor** | [**MoneyMinor**](MoneyMinor.md) | Amount in minor units (pence, cents). |
**currency** | **string** | ISO 4217 code. |
**gateway_transaction_id** | **string** |  |
**status** | **string** |  | [optional]
**gateway** | **string** |  | [optional]
**method_type** | **string** |  | [optional]
**method** | **string** |  | [optional]
**card_brand** | **string** |  | [optional]
**card_last4** | **string** |  | [optional]
**reference** | **string** |  | [optional]
**metadata** | **array<string,mixed>** |  | [optional]
**payment_id** | **string** |  | [optional]
**invoice_id** | **string** |  | [optional]
**customer_id** | **string** |  | [optional]
**subscription_id** | **string** |  | [optional]
**payment_method_type** | **string** |  | [optional]
**payment_method** | **string** |  | [optional]
**terminal_payment_id** | **string** |  | [optional]
**channel** | **string** |  | [optional]
**provider** | **string** |  | [optional]
**device_id** | **string** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
