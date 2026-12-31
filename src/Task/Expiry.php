<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Task;

use Exception;
use Infrangible\Core\Helper\Registry;
use Infrangible\CustomerGroupPurchase\Model\CustomerGroupChanger;
use Infrangible\CustomerGroupPurchase\Model\ResourceModel\Purchases;
use Infrangible\SimpleMail\Model\MailFactory;
use Infrangible\Task\Helper\Data as TaskHelper;
use Infrangible\Task\Model\ResourceModel\RunFactory as RunResourceFactory;
use Infrangible\Task\Model\RunFactory;
use Infrangible\Task\Task\Base;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Filesystem\Driver\File;
use Psr\Log\LoggerInterface;

/**
 * Ends the purchased customer groups that have expired. In test mode, it only logs them.
 */
class Expiry extends Base
{
    /** @var bool */
    private bool $emptyRun = true;

    /**
     * @param File $file
     * @param Registry $registryHelper
     * @param TaskHelper $helper
     * @param LoggerInterface $logging
     * @param DirectoryList $directoryList
     * @param RunFactory $runFactory
     * @param RunResourceFactory $runResourceFactory
     * @param MailFactory $mailFactory
     * @param Purchases $purchases
     * @param CustomerGroupChanger $customerGroupChanger
     */
    public function __construct(
        File $file,
        Registry $registryHelper,
        TaskHelper $helper,
        LoggerInterface $logging,
        DirectoryList $directoryList,
        RunFactory $runFactory,
        RunResourceFactory $runResourceFactory,
        MailFactory $mailFactory,
        protected Purchases $purchases,
        protected CustomerGroupChanger $customerGroupChanger
    ) {
        parent::__construct(
            $file,
            $registryHelper,
            $helper,
            $logging,
            $directoryList,
            $runFactory,
            $runResourceFactory,
            $mailFactory
        );
    }

    /**
     * Prepares a new run.
     *
     * @return void
     */
    protected function prepare(): void
    {
        $this->emptyRun = true;
    }

    /**
     * Ends the expired purchases, each customer on its own.
     *
     * @return bool false if a customer could not be saved
     */
    protected function runTask(): bool
    {
        $result = true;

        foreach ($this->purchases->getExpiredIds(gmdate('Y-m-d H:i:s')) as $customerId => $purchaseIds) {
            $this->emptyRun = false;

            $this->logging->info(sprintf('Customer group of the customer with ID: %d has expired', $customerId));

            if ($this->isTest()) {
                continue;
            }

            try {
                $this->customerGroupChanger->end($customerId, $purchaseIds);
            } catch (Exception $exception) {
                $this->logging->error($exception);

                $result = false;
            }
        }

        return $result;
    }

    /**
     * Does nothing after the run.
     *
     * @param bool $success
     *
     * @return void
     */
    protected function dismantle(bool $success): void // phpcs:ignore Magento2.CodeAnalysis.EmptyBlock
    {
        // every customer is finished on its own, there is nothing to clean up
    }

    /**
     * Tells whether nothing has expired.
     *
     * @return bool
     */
    public function isEmptyRun(): bool
    {
        return $this->emptyRun;
    }
}
