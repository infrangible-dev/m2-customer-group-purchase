<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Block\Adminhtml\Rule;

/**
 * Form of a rule.
 */
class Form extends \Infrangible\BackendWidget\Block\Form
{
    /**
     * Adds the fields.
     *
     * @param \Magento\Framework\Data\Form $form
     *
     * @return void
     */
    protected function prepareFields(\Magento\Framework\Data\Form $form): void
    {
        $fieldSet = $form->addFieldset('general', ['legend' => __('General')]);

        $this->addProductNameField($fieldSet, 'product_id', __('Product')->render(), true);
        $this->addCustomerGroupField($fieldSet, 'customer_group_id', __('Customer Group')->render(), true);
        $this->addCustomerGroupMultiSelectField(
            $fieldSet,
            'visitor_group_ids',
            __('Only for Customers of')->render()
        );
        $this->addTextField($fieldSet, 'days', __('Days')->render());
        $this->addTextField($fieldSet, 'priority', __('Priority')->render(), true);
        $this->addWebsiteSelectField($fieldSet, 'website_id');
        $this->addYesNoField($fieldSet, 'active', __('Active')->render(), true);

        $form->getElement('product_id')?->setData('note', __('The product that customers have to buy.'));
        $form->getElement('customer_group_id')?->setData(
            'note',
            __('Customers get into this group when the invoice of the product is paid.')
        );
        $form->getElement('visitor_group_ids')?->setData('note', __('Empty: customers of all groups.'));
        $form->getElement('days')?->setData(
            'note',
            __('Afterwards, customers get back into their former group. Empty: no limit.')
        );
        $form->getElement('priority')?->setData(
            'note',
            __('Customers with several purchases are in the group with the highest priority.')
        );
    }
}
