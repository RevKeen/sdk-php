# TerminalPaymentLineItem

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**description** | **string** | What was sold, as printed on the receipt |
**quantity** | **int** | Units sold |
**unit_amount_minor** | [**MoneyMinor**](MoneyMinor.md) | Price of one unit in minor units. Includes VAT when tax_behavior is inclusive. |
**discount_amount_minor** | [**MoneyMinor**](MoneyMinor.md) | Discount on the whole line in minor units. Required: send 0 for none. |
**tax_rate** | **float** | VAT rate in percent, at most two decimals, e.g. 20. Omit or send 0 for no VAT. | [optional]
**tax_behavior** | **string** | Whether unit_amount_minor already includes VAT. Required when tax_rate is above 0. | [optional]
**product_id** | **string** | The catalogue product sold, when there is one | [optional]
**price_id** | **string** | The catalogue price used, when there is one | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
