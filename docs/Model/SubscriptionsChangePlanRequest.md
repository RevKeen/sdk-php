# SubscriptionsChangePlanRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**new_plan_id** | **string** |  |
**proration_behavior** | **string** | How the price difference is billed. &#x60;next_invoice&#x60; (and &#x60;invoice_immediately&#x60;, accepted for compatibility and applied the same way on versions up to &#x60;2026-05-01&#x60;) adds it to the next renewal invoice as a line; a downgrade credit is carried there, never refunded, and a credit larger than the renewal carries to the following one. &#x60;none&#x60; changes without proration. On &#x60;RevKeen-Version&#x60; &#x60;2026-11-02&#x60; or later, &#x60;invoice_immediately&#x60; means &#39;charge the card now&#39;, which is a dashboard action and not available through the API: a card subscription gets &#x60;403 charge_now_requires_interactive_session&#x60; and any other gets &#x60;400 charge_now_card_only&#x60;. | [optional]
**effective_date** | **\DateTime** |  | [optional]
**reason** | **string** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
