# UsageIngestRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** | Event name matching a meter&#39;s event_name |
**customer_id** | **string** | RevKeen customer ID. Prefer external_customer_id unless your system already stores RevKeen customer UUIDs. | [optional]
**external_customer_id** | **string** | Your external customer identifier. Recommended attribution field; unknown values fail rather than creating orphan usage. | [optional]
**subscription_id** | **string** | Subscription ID to attribute usage to. Required when the customer has more than one active or trialing subscription on the meter. Usage is assumed to share the subscription currency; RevKeen does not perform FX conversion in metering. | [optional]
**meter_id** | **string** | Direct meter ID (alternative to event name matching) | [optional]
**quantity** | **float** | Event quantity (default: 1). For percentage-priced meters, send the signed transaction amount in the subscription currency&#39;s minor units. | [optional] [default to 1]
**timestamp** | **\DateTime** | ISO 8601 time the usage occurred (default: now). On accounts billed by receipt time, the billing period is decided by when RevKeen receives the event and this timestamp is for display only, so late usage is billed on the next invoice. On accounts still billed by event time, this timestamp decides the billing period. Refused if more than 5 seconds in the future or more than 35 days in the past (48 hours for accounts still billed by event time). | [optional]
**idempotency_key** | **string** | REQUIRED merchant-scoped deduplication key. Reusing the same key returns duplicate status and does not create another billable event. Compose it from stable business identifiers (entity ids, types), never from timestamps. |
**metadata** | **array<string,mixed>** | Arbitrary properties for filtering and aggregation | [optional]
**events** | [**\RevKeen\Model\UsageEvent[]**](UsageEvent.md) | Array of usage events (1–1000) |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
