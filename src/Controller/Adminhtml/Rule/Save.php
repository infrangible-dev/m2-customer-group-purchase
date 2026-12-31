<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Controller\Adminhtml\Rule;

use Infrangible\CustomerGroupPurchase\Traits\Rule;
use Magento\Framework\Model\AbstractModel;

/**
 * Saves a rule.
 */
class Save extends \Infrangible\BackendWidget\Controller\Backend\Object\Save
{
    use Rule;

    /**
     * Saves the customer groups as list and no limit of the days as 0.
     *
     * @param AbstractModel $object
     *
     * @return void
     */
    protected function beforeSave(AbstractModel $object): void
    {
        $visitorGroupIds = $object->getData('visitor_group_ids');

        if (is_array($visitorGroupIds)) {
            $object->setData('visitor_group_ids', implode(',', array_filter($visitorGroupIds, 'is_numeric')));
        }

        foreach (['days', 'priority'] as $field) {
            $value = $object->getData($field);

            $object->setData($field, is_numeric($value) ? max(0, (int)$value) : 0);
        }
    }

    /**
     * Returns the message after adding.
     *
     * @return string
     */
    protected function getObjectCreatedMessage(): string
    {
        return __('The rule has been created.')->render();
    }

    /**
     * Returns the message after editing.
     *
     * @return string
     */
    protected function getObjectUpdatedMessage(): string
    {
        return __('The rule has been saved.')->render();
    }
}
