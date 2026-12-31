<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Model;

use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;

/**
 * A rule: buying a product leads to a customer group.
 */
class Rule extends AbstractModel implements IdentityInterface
{
    /** The tag of all pages that depend on the rules, so that saving one renews them in the page cache. */
    public const CACHE_TAG = 'infrangible_customer_group_purchase_rule';

    /**
     * Sets the resource model.
     *
     * @return void
     * @throws LocalizedException
     */
    protected function _construct(): void
    {
        $this->_init(ResourceModel\Rule::class);
    }

    /**
     * Returns the cache tag of the rules.
     *
     * @return string[]
     */
    public function getIdentities(): array
    {
        return [self::CACHE_TAG];
    }
}
