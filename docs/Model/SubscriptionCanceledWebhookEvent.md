# SubscriptionCanceledWebhookEvent

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Unique event identifier |
**object** | **string** | Always &#x60;event&#x60;. |
**type** | **string** | Event type using dot notation (e.g., &#x60;payment.succeeded&#x60;) |
**created** | **int** | Unix timestamp when the event was created |
**livemode** | **bool** | Whether this event occurred in live mode | [optional]
**api_version** | **string** | The API version the endpoint was created on, which the event names follow. An endpoint with no pinned version receives the current default. |
**data** | [**\RevKeen\Model\SubscriptionCanceledWebhookEventData**](SubscriptionCanceledWebhookEventData.md) |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
