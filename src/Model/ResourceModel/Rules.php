<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Model\ResourceModel;

use FeWeDev\Base\Variables;
use Infrangible\CustomerGroupPurchase\Model\GroupRule;
use Infrangible\CustomerGroupPurchase\Model\GroupRuleFactory;
use Magento\Framework\App\ResourceConnection;

/**
 * Reads the active rules.
 */
class Rules
{
    /**
     * @param ResourceConnection $resourceConnection
     * @param GroupRuleFactory $groupRuleFactory
     * @param Variables $variables
     */
    public function __construct(
        protected ResourceConnection $resourceConnection,
        protected GroupRuleFactory $groupRuleFactory,
        protected Variables $variables
    ) {
    }

    /**
     * Returns the active rules of a website, the ones with the highest priority first.
     *
     * @param int $websiteId
     *
     * @return GroupRule[]
     */
    public function getRules(int $websiteId): array
    {
        $connection = $this->resourceConnection->getConnection();

        $select = $connection->select();

        $select->from($this->resourceConnection->getTableName(Rule::TABLE));
        $select->where('active = 1');
        $select->where('website_id IN (?)', [0, $websiteId]);
        $select->order(['priority DESC', 'rule_id']);

        $rules = [];

        foreach ($connection->fetchAll($select) as $row) {
            if (is_array($row)) {
                $visitorGroupIds = $this->variables->stringValueOrDefault($row[ 'visitor_group_ids' ] ?? null);

                $rules[] = $this->groupRuleFactory->create(
                    [
                        'productId'       => $this->variables->intValue($row[ 'product_id' ] ?? 0),
                        'customerGroupId' => $this->variables->intValue($row[ 'customer_group_id' ] ?? 0),
                        'days'            => $this->variables->intValue($row[ 'days' ] ?? 0),
                        'priority'        => $this->variables->intValue($row[ 'priority' ] ?? 0),
                        'visitorGroupIds' => array_map(
                            $this->variables->intValue(...),
                            array_values(array_filter(explode(',', $visitorGroupIds), 'is_numeric'))
                        )
                    ]
                );
            }
        }

        return $rules;
    }
}
