<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

/**
 * The table of the purchases.
 */
class Purchase extends AbstractDb
{
    /** The name of the table. */
    public const TABLE = 'infrangible_customer_group_purchase';

    /**
     * Sets the table.
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init(self::TABLE, 'purchase_id');
    }
}
