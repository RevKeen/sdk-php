# BatchIngestResultSummary

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**total** | **float** | Events in the request |
**ingested** | **float** |  |
**duplicates** | **float** | Events whose idempotency_key was already used with the same payload |
**skipped** | **float** |  |
**failed** | **float** |  |
**conflicts** | **float** | Events refused because their idempotency_key was already used with a different payload |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
