<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Model;

/**
 * An active rule: buying the product leads to the customer group.
 */
class GroupRule
{
    /**
     * @param int $productId
     * @param int $customerGroupId
     * @param int $days number of days in the group, or 0 for no limit
     * @param int $priority
     * @param int[] $visitorGroupIds customer groups that the rule is for, or an empty array for all
     */
    public function __construct(
        public readonly int $productId,
        public readonly int $customerGroupId,
        public readonly int $days,
        public readonly int $priority,
        public readonly array $visitorGroupIds
    ) {
    }

    /**
     * Returns whether the rule is for a customer. Customers of the group itself can always buy the product again.
     *
     * @param int $customerGroupId
     *
     * @return bool
     */
    public function isFor(int $customerGroupId): bool
    {
        return $this->visitorGroupIds === [] || $customerGroupId === $this->customerGroupId ||
            in_array($customerGroupId, $this->visitorGroupIds, true);
    }
}
