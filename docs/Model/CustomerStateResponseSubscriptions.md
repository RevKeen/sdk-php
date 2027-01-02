# CustomerStateResponseSubscriptions

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**active** | [**\RevKeen\Model\CustomerStateSubscription[]**](CustomerStateSubscription.md) | Active, trialing and past-due subscriptions, newest first, read on their own (up to 50). |
**active_has_more** | **bool** | True when the customer has more active subscriptions than &#x60;active&#x60; holds. |
**all** | [**\RevKeen\Model\CustomerStateSubscription[]**](CustomerStateSubscription.md) | The newest 20 subscriptions in any state. |
**all_has_more** | **bool** | True when the customer has more subscriptions than &#x60;all&#x60; holds. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
