<?php

namespace App\Exceptions;

use RuntimeException;

/** A business-rule rejection whose message is safe to show to the voter. */
class VotingException extends RuntimeException
{
}
