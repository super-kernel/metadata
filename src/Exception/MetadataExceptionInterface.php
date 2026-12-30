<?php

declare(strict_types=1);

namespace SuperKernel\Metadata\Exception;

use Throwable;

/**
 * Marks the exceptions of the Metadata component: MetadataException, when the metadata cannot be located, and
 * BuildRequiredException, when the artifacts of `skernel build` are missing, invalid, or out of date.
 */
interface MetadataExceptionInterface extends Throwable
{
}
