# StorefrontPrice

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**product_id** | **string** |  |
**currency** | **string** |  |
**unit_amount** | **int** |  |
**unit_amount_decimal** | **string** |  |
**type** | **string** |  |
**interval** | **string** |  |
**interval_count** | **int** |  |
**billing_scheme** | **string** |  |
**usage_type** | **string** |  |
**package_size** | **int** |  |
**trial_period_days** | **int** |  |
**option_values** | **array<string,string>** | The variant&#39;s options, e.g. {\&quot;Size\&quot;:\&quot;M\&quot;}. Null when the price is not a variant. | [optional]
**sku** | **string** | The variant&#39;s SKU. Null when not set. | [optional]
**image_url** | **string** | The variant&#39;s image as a browser URL. Null when not set. | [optional]
**gtin** | **string** | The variant&#39;s GTIN (barcode number), digits only. Null when not set. | [optional]
**name** | **string** | The price&#39;s customer-facing name as the merchant set it, for example Pro. Null when not set; label the price by product name and interval instead. | [optional]
**availability** | [**\RevKeen\Model\StorefrontAvailability**](StorefrontAvailability.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
