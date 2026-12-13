<?php

declare(strict_types=1);

namespace App\Services\Billing;

use RuntimeException;

/** An error whose message is safe to show to the customer (bad code, plan not for sale...). Provider/API failures stay plain RuntimeExceptions and are never shown. */
class BillingException extends RuntimeException {}