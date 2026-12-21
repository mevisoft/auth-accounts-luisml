<?php

namespace LuisML\AccountsClient;

use RuntimeException;
use Throwable;

/**
 * Accounts did not answer in time or answered with a failure that proves nothing about the access.
 *
 * `$neverSent` is true only when the request provably did not leave (DNS or connection refused),
 * so a one-time credential in it was not consumed and the same operation is safe to try again.
 */
final class AccountsUnavailable extends RuntimeException
{
    public function __construct(string $message = '', ?Throwable $previous = null, public readonly bool $neverSent = false)
    {
        parent::__construct($message, 0, $previous);
    }
}
