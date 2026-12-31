<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Observer;

use FeWeDev\Base\Variables;
use Infrangible\CustomerGroupPurchase\Model\ResourceModel\Rules;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\Order\Item;

/**
 * Stores the rules in the items of a new order, so that later changes of the rules do not affect it.
 */
class OrderPlaced implements ObserverInterface
{
    /** Key of the rule in the options of an order item. */
    public const OPTION = 'customer_group_purchase';

    /**
     * @param Rules $rules
     * @param Variables $variables
     */
    public function __construct(protected Rules $rules, protected Variables $variables)
    {
    }

    /**
     * Stores the rule with the highest priority for each item.
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $order = $observer->getData('order');

        if (! $order instanceof Order) {
            return;
        }

        $rules = $this->rules->getRules($this->variables->intValue($order->getStore()->getWebsiteId()));

        if ($rules === []) {
            return;
        }

        $customerGroupId = $this->variables->intValue($order->getCustomerGroupId() ?? 0);

        foreach ($order->getAllItems() as $item) {
            foreach ($rules as $rule) {
                if ($item instanceof Item && $rule->isFor($customerGroupId) &&
                    $rule->productId === $this->variables->intValue($item->getProductId() ?? 0)) {
                    $item->setProductOptions(
                        [
                            self::OPTION => [
                                'customer_group_id' => $rule->customerGroupId,
                                'days'              => $rule->days,
                                'priority'          => $rule->priority
                            ]
                        ] + $this->getProductOptions($item)
                    );

                    break;
                }
            }
        }
    }

    /**
     * Returns the options of an order item, which Magento declares as always set.
     *
     * @param Item $item
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    private function getProductOptions(Item $item): array
    {
        /** @var array<string, mixed>|null $productOptions */
        $productOptions = $item->getProductOptions();

        return $productOptions ?? [];
    }
}
