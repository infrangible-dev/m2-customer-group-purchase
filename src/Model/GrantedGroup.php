<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Model;

/**
 * A customer group that a customer has bought and that has not ended.
 */
class GrantedGroup
{
    /**
     * @param int $purchaseId
     * @param int $customerGroupId
     * @param int $priority
     * @param int $baseGroupId customer group without any purchase
     * @param bool $isBaseAutoGroupDisabled whether Magento was kept from changing the group before the purchase
     * @param string|null $expiresAt time in UTC, or null for no limit
     */
    public function __construct(
        public readonly int $purchaseId,
        public readonly int $customerGroupId,
        public readonly int $priority,
        public readonly int $baseGroupId,
        public readonly bool $isBaseAutoGroupDisabled,
        public readonly ?string $expiresAt
    ) {
    }
}
