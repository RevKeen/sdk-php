# WebhookEndpointsCreateRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**url** | **string** | The URL to receive webhook POST requests. Must be HTTPS in production. |
**enabled_events** | **string[]** | Event types to subscribe to: &#x60;*&#x60; for every event, an event name (e.g. &#x60;invoice.paid&#x60;), or a prefix wildcard (e.g. &#x60;invoice.*&#x60;). Unknown names are rejected with 400 invalid_event_type; duplicates are removed. At least one event is required. &#x60;mandate.created&#x60; and &#x60;mandate.auddis_rejected&#x60; are accepted as deprecated no-ops: nothing sends them. |
**description** | **string** | Optional human-readable description (max 500 characters) | [optional]
**api_version** | **string** | The API version to pin this endpoint to. Defaults to the request&#39;s RevKeen-Version. It decides the event names the endpoint subscribes to and receives, and cannot be changed later. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
