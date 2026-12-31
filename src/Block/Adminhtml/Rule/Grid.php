<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Block\Adminhtml\Rule;

use Exception;
use Magento\Framework\Data\Collection;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\Exception\FileSystemException;

/**
 * Grid of the rules.
 */
class Grid extends \Infrangible\BackendWidget\Block\Grid
{
    /**
     * Sorts the rules by their priority.
     *
     * @return void
     * @throws FileSystemException
     */
    public function _construct(): void
    {
        parent::_construct();

        $this->setDefaultSort('priority');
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
        $this->addProductNameColumn('product_id', __('Product')->render());
        $this->addCustomerGroupColumn('customer_group_id', __('Customer Group')->render());
        $this->addCustomerGroupsColumn('visitor_group_ids', __('Only for Customers of')->render());
        $this->addNumberColumn('days', __('Days')->render());
        $this->addNumberColumn('priority', __('Priority')->render());
        $this->addWebsiteNameColumn('website_id');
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
