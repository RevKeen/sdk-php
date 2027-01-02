# BatchIngestResultDataInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**index** | **float** |  |
**status** | **string** |  |
**id** | **string** |  | [optional]
**reason** | **string** |  | [optional]
**retryable** | **bool** | On a failed event only. true: a temporary fault at RevKeen; send the event again with the same idempotency_key. false: the event was refused, and sending it again unchanged will fail again. | [optional]
**code** | **string** | idempotency_key_reused on a conflict. timestamp_in_future or timestamp_too_old when the event failed because its timestamp is more than 5 seconds ahead or more than 35 days old (48 hours for accounts still billed by event time). subscription_required when the customer has more than one active or trialing subscription on the meter and the event has no subscription_id: nothing was recorded, so send it again with subscription_id. | [optional]
**existing_event_id** | **string** | On a conflict, the usage event that already owns the idempotency_key | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
