<?php

namespace Stringkey\MetadataCoreBundle\Exception;

/**
 * Thrown by an EntityService when an entity cannot be deleted, for example because it is still in use. The message is
 * meant to be shown to the user.
 */
class DeletionFailedException extends \RuntimeException
{
}
