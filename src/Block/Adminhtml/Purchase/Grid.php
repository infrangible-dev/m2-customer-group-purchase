<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Block\Adminhtml\Purchase;

use Exception;
use Magento\Framework\Data\Collection;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\Exception\FileSystemException;

/**
 * Grid of the purchases.
 */
class Grid extends \Infrangible\BackendWidget\Block\Grid
{
    /**
     * Shows the latest purchases first.
     *
     * @return void
     * @throws FileSystemException
     */
    public function _construct(): void
    {
        parent::_construct();

        $this->setDefaultSort('purchase_id');
        $this->setDefaultDir(Collection::SORT_ORDER_DESC);
    }

    /**
     * The collection needs no changes.
     *
     * @param AbstractDb $collection
     *
     * @return void
     */
    // phpcs:ignore Magento2.CodeAnalysis.EmptyBlock -- required by the parent class
    protected function prepareCollection(AbstractDb $collection): void
    {
    }

    /**
     * Adds the columns.
     *
     * @return void
     * @throws Exception
     */
    protected function prepareFields(): void
    {
        $this->addCustomerNameColumn('customer_id', __('Customer')->render());
        $this->addCustomerGroupColumn('customer_group_id', __('Customer Group')->render());
        $this->addCustomerGroupColumn('base_group_id', __('Former Customer Group')->render());
        $this->addNumberColumn('priority', __('Priority')->render());
        $this->addDatetimeColumn('created_at', __('Paid At')->render());
        $this->addDatetimeColumn('expires_at', __('Expires At')->render());
        $this->addYesNoColumn('active', __('Active')->render());
    }

    /**
     * Returns the columns that are hidden by default: none.
     *
     * @return string[]
     */
    protected function getHiddenFieldNames(): array
    {
        return [];
    }
}
