<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Model;

use Exception;
use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Customer as CustomerHelper;
use Infrangible\Core\Helper\Stores;
use Infrangible\CustomerGroupPurchase\Model\ResourceModel\Purchases;
use Magento\Customer\Model\Customer;
use Magento\Customer\Model\Customer\NotificationStorage;

/**
 * Moves customers into the customer groups that they have bought, and back when the purchases end.
 */
class CustomerGroupChanger
{
    /** Type of the notifications for customers whose session has to get the new group. */
    public const NOTIFICATION = 'infrangible_customer_group_purchase';

    /**
     * @param Purchases $purchases
     * @param GroupResolver $groupResolver
     * @param CustomerHelper $customerHelper
     * @param Stores $storeHelper
     * @param NotificationStorage $notificationStorage
     * @param Variables $variables
     */
    public function __construct(
        protected Purchases $purchases,
        protected GroupResolver $groupResolver,
        protected CustomerHelper $customerHelper,
        protected Stores $storeHelper,
        protected NotificationStorage $notificationStorage,
        protected Variables $variables
    ) {
    }

    /**
     * Moves a customer into a customer group, once for each order item.
     *
     * @param int $customerId
     * @param int $orderId
     * @param int $orderItemId
     * @param int $customerGroupId
     * @param int $days 0 for no limit
     * @param int $priority
     *
     * @return void
     * @throws Exception
     */
    public function grant(
        int $customerId,
        int $orderId,
        int $orderItemId,
        int $customerGroupId,
        int $days,
        int $priority
    ): void {
        $customer = $this->customerHelper->loadCustomer($customerId);

        if (! $customer->getId() || $this->purchases->hasOrderItem($orderItemId) ||
            ! $this->isExistingGroup($customerGroupId)) {
            return;
        }

        $grantedGroups = $this->purchases->getGrantedGroups($customerId);
        $effectiveGroup = $this->groupResolver->getEffectiveGroup($grantedGroups);

        $baseGroupId = $this->getGroupId($customer);
        $isAutoGroupDisabled = (bool)$customer->getData('disable_auto_group_change');

        if ($effectiveGroup !== null && $effectiveGroup->customerGroupId === $baseGroupId) {
            $baseGroupId = $effectiveGroup->baseGroupId;
            $isAutoGroupDisabled = $effectiveGroup->isBaseAutoGroupDisabled;
        }

        $now = time();

        $this->purchases->add(
            [
                'customer_id'       => $customerId,
                'order_id'          => $orderId,
                'order_item_id'     => $orderItemId,
                'customer_group_id' => $customerGroupId,
                'base_group_id'     => $baseGroupId,
                'priority'          => $priority,
                'created_at'        => gmdate('Y-m-d H:i:s', $now),
                'expires_at'        => $this->groupResolver->getExpiresAt(
                    $grantedGroups,
                    $customerGroupId,
                    $days,
                    $now
                ),
                'active'            => 1
            ]
        );

        // somebody may have changed the group since the former purchases, so this group counts for them as well
        $this->purchases->setBaseGroup($customerId, $baseGroupId, $isAutoGroupDisabled);

        $newGroup = $this->groupResolver->getEffectiveGroup($this->purchases->getGrantedGroups($customerId));

        if ($newGroup !== null) {
            $this->changeGroup($customer, $newGroup->customerGroupId, true);
        }
    }

    /**
     * Ends the purchases of refunded order items.
     *
     * @param int[] $orderItemIds
     *
     * @return void
     * @throws Exception
     */
    public function endOrderItems(array $orderItemIds): void
    {
        foreach ($this->purchases->getIdsByOrderItems($orderItemIds) as $customerId => $purchaseIds) {
            $this->end($customerId, $purchaseIds);
        }
    }

    /**
     * Ends purchases of a customer. The customer gets the group of the next purchase, or the one without any purchase.
     *
     * A group that somebody has changed by hand in the meantime stays.
     *
     * @param int $customerId
     * @param int[] $purchaseIds
     *
     * @return void
     * @throws Exception
     */
    public function end(int $customerId, array $purchaseIds): void
    {
        $grantedGroups = $this->purchases->getGrantedGroups($customerId);
        $customer = $this->customerHelper->loadCustomer($customerId);

        $formerGroup = $this->groupResolver->getEffectiveGroup($grantedGroups);

        if ($formerGroup !== null && $customer->getId() &&
            $this->getGroupId($customer) === $formerGroup->customerGroupId) {
            $newGroup = $this->groupResolver->getEffectiveGroup(
                array_filter(
                    $grantedGroups,
                    static fn (GrantedGroup $group): bool => ! in_array($group->purchaseId, $purchaseIds, true)
                )
            );

            $baseGroupId = $this->isExistingGroup($formerGroup->baseGroupId) ? $formerGroup->baseGroupId :
                $this->getDefaultGroupId($customer);

            $this->changeGroup(
                $customer,
                $newGroup === null ? $baseGroupId : $newGroup->customerGroupId,
                $newGroup !== null || $formerGroup->isBaseAutoGroupDisabled
            );
        }

        // at last, so that the task tries it again if the customer could not be saved
        $this->purchases->end($purchaseIds);
    }

    /**
     * Saves the group of a customer.
     *
     * @param Customer $customer
     * @param int $customerGroupId
     * @param bool $isAutoGroupDisabled whether Magento must not change the group because of the VAT ID
     *
     * @return void
     * @throws Exception
     */
    private function changeGroup(Customer $customer, int $customerGroupId, bool $isAutoGroupDisabled): void
    {
        $customer->setData('group_id', $customerGroupId);
        $customer->setData('disable_auto_group_change', (int)$isAutoGroupDisabled);
        // an incomplete address or attribute of the customer must not stop the payment or the refund
        $customer->setData('ignore_validation_flag', true);

        $this->customerHelper->saveCustomer($customer);

        $this->notificationStorage->add(self::NOTIFICATION, (string)$this->variables->intValue($customer->getId()));
    }

    /**
     * Returns the group of a customer.
     *
     * @param Customer $customer
     *
     * @return int
     */
    private function getGroupId(Customer $customer): int
    {
        return $this->variables->intValue($customer->getData('group_id') ?? 0);
    }

    /**
     * Returns whether a customer group still exists.
     *
     * @param int $customerGroupId
     *
     * @return bool
     */
    private function isExistingGroup(int $customerGroupId): bool
    {
        return $this->customerHelper->loadCustomerGroup($customerGroupId)->getCode() !== null;
    }

    /**
     * Returns the group of new customers.
     *
     * @param Customer $customer
     *
     * @return int
     */
    private function getDefaultGroupId(Customer $customer): int
    {
        return $this->variables->intValue(
            $this->storeHelper->getStoreConfig(
                'customer/create_account/default_group',
                1,
                false,
                $this->variables->intValue($customer->getData('store_id') ?? 0)
            )
        );
    }
}
