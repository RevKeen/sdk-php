# CreateRefundInput

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**payment_id** | **string** | The sale transaction to refund: a &#x60;transactions.id&#x60; (UUID), as returned by &#x60;GET /v2/transactions&#x60; or a charge. Name the sale with exactly one of &#x60;payment_id&#x60;, &#x60;transaction&#x60; or &#x60;payment_intent&#x60;. The sale must be &#x60;succeeded&#x60;, &#x60;settled&#x60; or &#x60;partially_refunded&#x60;; several partial refunds are allowed until the sale is fully refunded. | [optional]
**transaction** | **string** | The same as &#x60;payment_id&#x60;: the &#x60;transactions.id&#x60; of the sale. Send exactly one of &#x60;payment_id&#x60;, &#x60;transaction&#x60; or &#x60;payment_intent&#x60;. | [optional]
**payment_intent** | **string** | A payment intent (&#x60;pi_...&#x60; id or UUID) that was charged: the refund is for the sale it recorded (its &#x60;transaction&#x60;). Answers 404 &#x60;resource_missing&#x60; for an intent that is not yours and 409 &#x60;payment_intent_not_charged&#x60; for one that has no sale. Send exactly one of &#x60;payment_id&#x60;, &#x60;transaction&#x60; or &#x60;payment_intent&#x60;. | [optional]
**amount_minor** | [**MoneyMinor**](MoneyMinor.md) | Amount to refund in cents. If not provided, refunds the full remaining amount. | [optional]
**reason** | **string** | Reason for the refund | [optional]
**reason_details** | **string** | Additional details about the refund reason | [optional]
**restock_line_items** | [**\RevKeen\Model\CreateRefundInputRestockLineItemsInner[]**](CreateRefundInputRestockLineItemsInner.md) | Units to put back on sale once the refund succeeds, by invoice line. Omit to restock nothing: an amount alone never restocks. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
