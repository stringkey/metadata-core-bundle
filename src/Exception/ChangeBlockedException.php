<?php

namespace Stringkey\MetadataCoreBundle\Exception;

/**
 * Thrown when a listener refused a change, for example because another bundle still depends on what would be removed.
 * The reasons are meant to be shown to the user; nothing of the refused change has been written.
 */
class ChangeBlockedException extends \RuntimeException
{
    /**
     * @param string[] $reasons
     */
    public function __construct(private readonly array $reasons, ?\Throwable $previous = null)
    {
        parent::__construct(implode(' ', $reasons), 0, $previous);
    }

    /**
     * @return string[]
     */
    public function getReasons(): array
    {
        return $this->reasons;
    }
}
