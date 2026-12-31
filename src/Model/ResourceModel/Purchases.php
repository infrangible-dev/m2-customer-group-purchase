<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Model\ResourceModel;

use FeWeDev\Base\Variables;
use Infrangible\CustomerGroupPurchase\Model\GrantedGroup;
use Infrangible\CustomerGroupPurchase\Model\GrantedGroupFactory;
use Magento\Framework\App\ResourceConnection;

/**
 * Reads and changes the purchases.
 */
class Purchases
{
    /**
     * @param ResourceConnection $resourceConnection
     * @param GrantedGroupFactory $grantedGroupFactory
     * @param Variables $variables
     */
    public function __construct(
        protected ResourceConnection $resourceConnection,
        protected GrantedGroupFactory $grantedGroupFactory,
        protected Variables $variables
    ) {
    }

    /**
     * Returns the purchases of a customer that have not ended.
     *
     * @param int $customerId
     *
     * @return GrantedGroup[]
     */
    public function getGrantedGroups(int $customerId): array
    {
        $connection = $this->resourceConnection->getConnection();

        $select = $connection->select();

        $select->from($this->getTable());
        $select->where('customer_id = ?', $customerId);
        $select->where('active = 1');
        $select->order('purchase_id');

        $grantedGroups = [];

        foreach ($connection->fetchAll($select) as $row) {
            if (is_array($row)) {
                $expiresAt = $row[ 'expires_at' ] ?? null;

                $grantedGroups[] = $this->grantedGroupFactory->create(
                    [
                        'purchaseId'              => $this->variables->intValue($row[ 'purchase_id' ] ?? 0),
                        'customerGroupId'         => $this->variables->intValue($row[ 'customer_group_id' ] ?? 0),
                        'priority'                => $this->variables->intValue($row[ 'priority' ] ?? 0),
                        'baseGroupId'             => $this->variables->intValue($row[ 'base_group_id' ] ?? 0),
                        'isBaseAutoGroupDisabled' => (bool)($row[ 'base_disable_auto_group' ] ?? false),
                        'expiresAt'               => is_string($expiresAt) ? $expiresAt : null
                    ]
                );
            }
        }

        return $grantedGroups;
    }

    /**
     * Returns whether an order item has already led to a customer group.
     *
     * @param int $orderItemId
     *
     * @return bool
     */
    public function hasOrderItem(int $orderItemId): bool
    {
        $connection = $this->resourceConnection->getConnection();

        $select = $connection->select();

        $select->from($this->getTable(), ['purchase_id']);
        $select->where('order_item_id = ?', $orderItemId);

        return $connection->fetchOne($select) !== false;
    }

    /**
     * Adds a purchase.
     *
     * @param array $data
     *
     * @phpstan-param array<string, int|string|null> $data
     *
     * @return void
     */
    public function add(array $data): void
    {
        $this->resourceConnection->getConnection()->insert($this->getTable(), $data);
    }

    /**
     * Sets the customer group without any purchase for the purchases of a customer that have not ended.
     *
     * @param int $customerId
     * @param int $baseGroupId
     * @param bool $isAutoGroupDisabled
     *
     * @return void
     */
    public function setBaseGroup(int $customerId, int $baseGroupId, bool $isAutoGroupDisabled): void
    {
        $this->resourceConnection->getConnection()->update(
            $this->getTable(),
            ['base_group_id' => $baseGroupId, 'base_disable_auto_group' => (int)$isAutoGroupDisabled],
            ['customer_id = ?' => $customerId, 'active = 1']
        );
    }

    /**
     * Ends purchases.
     *
     * @param int[] $purchaseIds
     *
     * @return void
     */
    public function end(array $purchaseIds): void
    {
        $this->resourceConnection->getConnection()->update(
            $this->getTable(),
            ['active' => 0],
            ['purchase_id IN (?)' => $purchaseIds]
        );
    }

    /**
     * Returns the IDs of the purchases of order items that have not ended, by customer.
     *
     * @param int[] $orderItemIds
     *
     * @return array
     * @phpstan-return array<int, int[]>
     */
    public function getIdsByOrderItems(array $orderItemIds): array
    {
        return $orderItemIds === [] ? [] : $this->getIds('order_item_id IN (?)', $orderItemIds);
    }

    /**
     * Returns the IDs of the purchases that have expired but not ended yet, by customer.
     *
     * @param string $now time in UTC
     *
     * @return array
     * @phpstan-return array<int, int[]>
     */
    public function getExpiredIds(string $now): array
    {
        return $this->getIds('expires_at <= ?', $now);
    }

    /**
     * Returns the IDs of the purchases that have not ended and fit to a condition, by customer.
     *
     * @param string $condition
     * @param int[]|string $value
     *
     * @return array
     * @phpstan-return array<int, int[]>
     */
    private function getIds(string $condition, array|string $value): array
    {
        $connection = $this->resourceConnection->getConnection();

        $select = $connection->select();

        $select->from($this->getTable(), ['purchase_id', 'customer_id']);
        $select->where('active = 1');
        $select->where($condition, $value);

        $purchaseIds = [];

        foreach ($connection->fetchAll($select) as $row) {
            if (is_array($row)) {
                $purchaseIds[ $this->variables->intValue($row[ 'customer_id' ] ?? 0) ][] =
                    $this->variables->intValue($row[ 'purchase_id' ] ?? 0);
            }
        }

        return $purchaseIds;
    }

    /**
     * Returns the name of the table.
     *
     * @return string
     */
    private function getTable(): string
    {
        return $this->resourceConnection->getTableName(Purchase::TABLE);
    }
}
