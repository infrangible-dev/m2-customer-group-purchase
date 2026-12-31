<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Model;

/**
 * Decides on the customer group of a customer with several purchases.
 */
class GroupResolver
{
    /**
     * Returns the group that counts: the one with the highest priority, and the latest one of the same priority.
     *
     * @param GrantedGroup[] $grantedGroups
     *
     * @return GrantedGroup|null
     */
    public function getEffectiveGroup(array $grantedGroups): ?GrantedGroup
    {
        $effectiveGroup = null;

        foreach ($grantedGroups as $grantedGroup) {
            if ($effectiveGroup === null || [$grantedGroup->priority, $grantedGroup->purchaseId] >
                [$effectiveGroup->priority, $effectiveGroup->purchaseId]) {
                $effectiveGroup = $grantedGroup;
            }
        }

        return $effectiveGroup;
    }

    /**
     * Returns the end of a new purchase: after the end of the longest running purchase of the same group.
     *
     * @param GrantedGroup[] $grantedGroups
     * @param int $customerGroupId
     * @param int $days
     * @param int $now
     *
     * @return string|null time in UTC, or null for no limit
     */
    public function getExpiresAt(array $grantedGroups, int $customerGroupId, int $days, int $now): ?string
    {
        if ($days <= 0) {
            return null;
        }

        $start = $now;

        foreach ($grantedGroups as $grantedGroup) {
            if ($grantedGroup->customerGroupId === $customerGroupId && $grantedGroup->expiresAt !== null) {
                $start = max($start, (int)strtotime($grantedGroup->expiresAt . ' UTC'));
            }
        }

        return gmdate('Y-m-d H:i:s', $start + $days * 86400);
    }
}
