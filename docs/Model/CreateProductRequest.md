# CreateProductRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**product_id** | **string** |  |
**name** | **string** |  |
**description** | **string** |  | [optional]
**kind** | **string** |  |
**pricing_model** | **string** |  |
**amount_minor** | [**MoneyMinor**](MoneyMinor.md) |  |
**currency** | **string** | Three-letter ISO currency code. Defaults to the merchant&#39;s default currency. | [optional]
**interval** | **string** |  | [optional]
**interval_count** | **int** |  | [optional]
**trial_days** | **int** |  | [optional]
**usage_meter_id** | **string** |  | [optional]
**slug** | **string** | URL handle, unique among this merchant&#39;s products. Normalised to lower-case letters, digits and hyphens. Derived from product_id when omitted. | [optional]
**images** | [**\RevKeen\Model\ProductImage[]**](ProductImage.md) | Ordered extra images (at most 20). Replaces the list. The main image stays in image_url. | [optional]
**seo_title** | **string** | Search and social title (at most 70 characters). Defaults to the name. | [optional]
**seo_description** | **string** | Meta description (at most 320 characters). | [optional]
**gtin** | **string** | The product&#39;s GTIN: its barcode number (EAN-8, UPC-A, EAN-13 or GTIN-14). Spaces and hyphens are removed and the check digit is verified. Null clears it. | [optional]
**store_visibility** | **string** | Whether the product is listed on the Storefront. hidden: only payment links and invoices. scheduled: listed from store_visible_from. | [optional]
**store_visible_from** | **\DateTime** | When a scheduled product appears on the Storefront (ISO 8601). Required when store_visibility is scheduled. | [optional]
**fulfillment_type** | **string** | Fulfillment type for the product. Defaults to &#39;none&#39; (service). | [optional] [default to 'none']
**track_inventory** | **bool** | Track stock for this product (one-time products only; requires stock_quantity). Stock is stored in the product&#39;s availability record, not on the product. | [optional] [default to false]
**stock_quantity** | **int** | Deprecated. Sets the units available to sell in the product&#39;s availability record. Required (non-negative) when track_inventory is true. | [optional]
**tags** | **string[]** | Tags for Storefront filters and search. Replaces the product&#39;s tags. At most 50, each up to 50 characters. | [optional]
**billing_anchor_rule** | **string** | How billing dates are calculated. same_day: Bill on same day as start. day_of_month: Bill on specific day (1-31). last_day: Bill on last day of month. | [optional]
**billing_anchor_day** | **int** | Day of month (1-31) when billing_anchor_rule is &#39;day_of_month&#39; | [optional]
**first_charge_behavior** | **string** | When first payment is collected. immediate: Charge on start. next_anchor: Charge on first scheduled date. prorate: Prorate until first date. | [optional]
**end_behavior** | **string** | How subscription ends. until_canceled: Runs forever. fixed_payments: Ends after N billing cycles. | [optional]
**max_payments** | **int** | Max billing cycles when end_behavior is &#39;fixed_payments&#39; | [optional]
**metadata** | **array<string,mixed>** | Arbitrary key-value metadata for the product | [optional]
**image_url** | **string** | Product image S3 key or public URL (upload via /internal/storage first) | [optional]
**sale_role** | **string** | standard, or wallet_top_up: a fixed one-time sale that credits the buyer&#39;s wallet. A top-up is always stored-value liability, untaxed at sale, with no fulfillment or stock. Set at create and cannot change. wallet_top_up must be enabled for the merchant. | [optional]
**top_up_bonus_kind** | **string** | Wallet top-up bonus: fixed (top_up_bonus_value in minor units) or percent (top_up_bonus_value in basis points, 1-10000). | [optional]
**top_up_bonus_value** | **int** | Wallet top-up bonus amount: minor units when fixed, basis points (100 &#x3D; 1%) when percent. Set on create; the bonus cannot change afterwards. On update, omit both or send the stored values. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
