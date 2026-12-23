<p align="center"><a href="https://www.concept24.ro" target="_blank"><img src="https://www.concept24.ro/images/settings/cRMRwgu8VIrFOtTQYJbAOzRkhV8jdMOL8Yy7qQcJ.png" width="400" alt="C24 CMS"></a></p>

# Order Edit

A Laravel Nova field for editing a placed order: billing and shipping addresses, products, quantities, discount and shipping cost.

> Part of the **C24CMS** e-commerce platform. The field works with the platform's own models and tables (listed under *Requirements*), so it is not a general purpose field.

## Requirements

| | Versions |
|---|---|
| PHP | 8.2 or newer |
| Laravel | 9 – 13 |
| Laravel Nova | 4 and 5 |
| Platform models | `App\Modules\Orders\Models\OrderItem`, `App\Modules\Catalog\Models\Product`, `ProductItem` |

## Installation

```bash
composer require concept24/order-edit
```

The service provider is discovered automatically; there is nothing to publish.

## Usage

```php
use Concept24\OrderEdit\OrderEdit;

OrderEdit::make(__('Order details'), 'order_details')
    ->order($this)         // the order resource
    ->hideFromIndex(),
```

Load the `billing`, `shipping`, `products` and `user` relations of the order before the field is built, so that it does not query them one by one.

## What happens when the order is saved

Everything runs in one database transaction:

1. The billing and shipping addresses are updated.
2. The old quantities go back to stock and the new ones are taken out.
3. Products removed in the form are deleted from the order.
4. The totals are saved.

If the form contains no products, only the addresses are saved.

| | Current platform | Older platform (Nova 4) |
|---|---|---|
| Stock | `ProductItem::adjustStock()`, then `refreshAvailability()` | the `quantity` of the SKU is changed directly and does not go below zero |
| Totals | calculated from the order lines with `TaxBreakdown::applyToOrder()` | taken from the form |

The package detects by itself which of these classes and methods exist.

## Product search

New products are searched through a route under `/concept24/order-edit`, available only to users logged in to Nova.

## Versions

| Version | Changes |
|---|---|
| 3.0.3 | Works on both Nova 4 and Nova 5 |
| 3.0.2 | Laravel 13; saving in one transaction; totals and stock calculated by the platform; Nova 5 only |

## License

MIT
