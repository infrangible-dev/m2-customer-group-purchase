# Infrangible Customer Group Purchase

Moves customers into another customer group when they buy and pay certain products: a membership, a partner package or
a service contract. In the new group, they get its prices, for example tier prices and catalog price rules.

[Infrangible Customer Group Price Preview](https://www.infrangible.dev/modules/customer-group-price-preview) shows
these prices on the product pages beforehand: "If you buy Premium Membership, you get this product for $79.00." It uses
the rules of this module automatically.

## Rules

The rules are managed under Infrangible Solutions > Customer Group Purchases > Manage Rules:

| Field                 | Meaning                                                                               |
|-----------------------|---------------------------------------------------------------------------------------|
| Product               | The product that customers have to buy                                                |
| Customer Group        | The group that customers get into                                                     |
| Only for Customers of | Customer groups that the rule is for. Empty: all groups                               |
| Days                  | Afterwards, customers get back into their former group. Empty: no limit               |
| Priority              | Customers with several purchases are in the group with the highest priority           |
| Website               | All websites or a single one                                                          |
| Active                | Turns the rule on or off                                                              |

## When the customer group changes

- **After the payment:** with the first paid invoice that contains the product. The rule at the time of the order
  counts.
- **After a refund:** when the whole ordered quantity of the product is refunded, the purchase ends.
- **After the days of the rule:** the task `customer_group_expiry` ends the purchase, every hour by default. If
  customers buy the product again before, the new days are added to the running ones.

When a purchase ends, the group of the next purchase counts, or the group that the customer had before. If the group
was changed by hand in the meantime, it stays. All purchases are listed under Infrangible Solutions > Customer Group
Purchases > Purchases.

Customers who are logged in get the new prices without a new login.

## Good to know

- Guests have no customer group. If the product should only be bought with an account, guest checkout has to be
  disabled.
- The quantity does not matter: two pieces in one order lead to the same number of days as one.
- While a purchase is running, Magento does not change the group of the customer because of the VAT ID (Automatic
  Assignment to Customer Group).
- With Magento 2.4.8 and the built-in full page cache, customers who are logged in get the cached pages of guests
  because of a bug in Magento. [Infrangible Page Cache Vary
  Fix](https://www.infrangible.dev/modules/page-cache-vary-fix) solves it.

## Configuration

The schedule of the task is under Stores > Configuration > Infrangible Tasks > Customer Group Purchases. The command
`bin/magento task:customer_group_expiry` runs it by hand, with `--test` it only lists the expired purchases in its log.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-customer-group-purchase
bin/magento module:enable Infrangible_CustomerGroupPurchase
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile`.

## License

Infrangible Customer Group Purchase is licensed under the MIT License - see the LICENSE file for details.
