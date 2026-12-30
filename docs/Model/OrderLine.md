# OrderLine

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Unique identifier for the line |
**object** | **string** | Object type |
**description** | **string** | What was sold, as it appears on the order |
**quantity** | **int** | Units sold |
**unit_amount** | **int** | Price of one unit in minor units. Negative only on a proration line. |
**discount** | **int** | Discount on the line in minor units |
**net** | **int** | Line amount after discount, before tax, in minor units |
**tax** | **int** | Tax on the line in minor units |
**total** | **int** | Line amount including tax in minor units |
**tax_rate** | **string** | Tax rate as a decimal string percentage (\&quot;20.0000\&quot;), or null when none was applied |
**product_id** | **string** | The product sold, when the line came from one |
**price_id** | **string** | The price sold, when the line came from one |
**proration** | **bool** | Whether the line is a proration of a subscription change |
**period_start** | **\DateTime** | Start of the service period the line covers (subscriptions) |
**period_end** | **\DateTime** | End of the service period the line covers (subscriptions) |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
