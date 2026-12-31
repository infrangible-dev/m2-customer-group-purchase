<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Observer;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Customer as CustomerHelper;
use Infrangible\CustomerGroupPurchase\Model\CustomerGroupChanger;
use Magento\Customer\Model\Context as CustomerContext;
use Magento\Customer\Model\Customer\NotificationStorage;
use Magento\Customer\Model\Group;
use Magento\Customer\Model\Session;
use Magento\Framework\App\Http\Context as HttpContext;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * Sets the new customer group in the session of a customer who is logged in.
 *
 * Magento keeps the group in the session. Without this, the customer would see the prices of the former group until the
 * next login or form.
 */
class RefreshSession implements ObserverInterface
{
    /**
     * @param Session $customerSession
     * @param NotificationStorage $notificationStorage
     * @param CustomerHelper $customerHelper
     * @param HttpContext $httpContext
     * @param Variables $variables
     */
    public function __construct(
        protected Session $customerSession,
        protected NotificationStorage $notificationStorage,
        protected CustomerHelper $customerHelper,
        protected HttpContext $httpContext,
        protected Variables $variables
    ) {
    }

    /**
     * Sets the group once after it has changed.
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $customerId = $this->variables->intValue($this->customerSession->getCustomerId() ?? 0);

        if ($customerId === 0 ||
            ! $this->notificationStorage->isExists(CustomerGroupChanger::NOTIFICATION, (string)$customerId)) {
            return;
        }

        $customer = $this->customerHelper->loadCustomer($customerId);

        if ($customer->getId()) {
            $customerGroupId = $this->variables->intValue($customer->getData('group_id') ?? 0);

            $this->customerSession->setCustomer($customer);
            $this->customerSession->setCustomerGroupId($customerGroupId);
            $this->httpContext->setValue(
                CustomerContext::CONTEXT_GROUP,
                (string)$customerGroupId,
                Group::NOT_LOGGED_IN_ID
            );
        }

        $this->notificationStorage->remove(CustomerGroupChanger::NOTIFICATION, (string)$customerId);
    }
}
