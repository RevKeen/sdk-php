# WebhookEndpoint

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Unique identifier for the webhook endpoint |
**url** | **string** | The URL that receives webhook POST requests |
**description** | **string** | Optional human-readable description |
**enabled_events** | **string[]** | Event types this endpoint subscribes to, under the names of its api_version |
**api_version** | **string** | The API version this endpoint was created on. Its event names follow it: from 2026-12-05 the order events are named fulfillment.created, fulfillment.paid, fulfillment.fulfilled and fulfillment.canceled, and from 2026-12-10 order.created, order.paid and order.refunded are the sale&#39;s events, which no endpoint on an earlier version receives. null means the endpoint was created before endpoints were pinned, and it keeps today&#39;s names. |
**status** | **string** | Whether the endpoint is currently receiving events |
**secret** | **string** | Signing secret. Returned only on create or secret rotation. | [optional]
**circuit_breaker_state** | **string** | Circuit breaker status. Opens after repeated delivery failures. |
**total_deliveries** | **float** | Total number of delivery attempts |
**successful_deliveries** | **float** | Number of successful deliveries |
**failed_deliveries** | **float** | Number of failed deliveries |
**last_delivery_at** | **\DateTime** | Timestamp of the most recent delivery attempt |
**created_at** | **\DateTime** | When the endpoint was created |
**updated_at** | **\DateTime** | When the endpoint was last modified |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
