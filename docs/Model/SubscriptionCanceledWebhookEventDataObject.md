# SubscriptionCanceledWebhookEventDataObject

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**object** | **string** |  |
**subscription_id** | **string** |  |
**customer_id** | **string** |  |
**status** | **string** |  |
**cancel_at_period_end** | **bool** |  |
**cancel_at** | **\DateTime** |  |
**previous_status** | **string** |  | [optional]
**effective_date** | **string** |  | [optional]
**cancel_reason** | **string** |  | [optional]
**action_source** | **string** |  | [optional]
**acted_by_user_id** | **string** |  | [optional]
**previous_plan_name** | **string** |  | [optional]
**new_plan_name** | **string** |  | [optional]
**amount** | [**MoneyMinor**](MoneyMinor.md) | The subscription amount, in minor units. | [optional]
**currency** | **string** | ISO 4217 code. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
