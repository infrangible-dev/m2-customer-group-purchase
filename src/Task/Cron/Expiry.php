<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Task\Cron;

use Infrangible\Task\Cron\Base;
use Infrangible\CustomerGroupPurchase\Traits\Task;

/**
 * The cron job task_customer_group_expiry, which ends the purchased customer groups that have expired.
 */
class Expiry extends Base
{
    use Task;
}
