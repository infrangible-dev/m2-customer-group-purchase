<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Controller\Adminhtml\Purchase;

use Infrangible\CustomerGroupPurchase\Traits\Purchase;

/**
 * Shows the grid of the purchases.
 */
class Index extends \Infrangible\BackendWidget\Controller\Backend\Object\Index
{
    use Purchase;
}
