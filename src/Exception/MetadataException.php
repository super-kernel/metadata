<?php

declare(strict_types=1);

namespace SuperKernel\Metadata\Exception;

use RuntimeException;

/**
 * Raised when the project metadata cannot be located, such as when no registered Composer class loader serves this
 * package.
 */
final class MetadataException extends RuntimeException implements MetadataExceptionInterface
{
}
