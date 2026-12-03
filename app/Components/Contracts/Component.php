<?php

declare(strict_types=1);

namespace App\Components\Contracts;

use App\Showcase\Contracts\Group;

/**
 * A kitchen-sink component group. A marker on top of the showcase
 * contract: same four methods, nothing static.
 */
interface Component extends Group {}
