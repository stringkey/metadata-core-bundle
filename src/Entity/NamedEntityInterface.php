<?php

namespace Stringkey\MetadataCoreBundle\Entity;

/**
 * The minimum an entity needs to be managed through the generic EntityService and EntityFormHandler.
 */
interface NamedEntityInterface
{
    /**
     * Null as long as the entity has not been persisted.
     */
    public function getId(): mixed;

    public function getName(): ?string;
}
