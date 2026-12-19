<?php

namespace Stringkey\MetadataCoreBundle\Event;

use Stringkey\MetadataCoreBundle\Entity\NamedEntityInterface;
use Symfony\Contracts\EventDispatcher\Event;

class EntityEvent extends Event
{
    public function __construct(
        private readonly NamedEntityInterface $entity,
        private readonly mixed $id,
    ) {
    }

    public function getEntity(): NamedEntityInterface
    {
        return $this->entity;
    }

    /**
     * The id of the entity, captured before the event was dispatched: still available after a delete, when Doctrine
     * has already cleared the id on the entity itself. Null before the entity has been created.
     */
    public function getId(): mixed
    {
        return $this->id;
    }
}
