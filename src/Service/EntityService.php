<?php

namespace Stringkey\MetadataCoreBundle\Service;

use Doctrine\ORM\EntityManagerInterface;
use Stringkey\MetadataCoreBundle\Entity\NamedEntityInterface;
use Stringkey\MetadataCoreBundle\Event\EntityEvent;
use Stringkey\MetadataCoreBundle\Event\EntityEvents;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

/**
 * Creates, updates and deletes any NamedEntityInterface entity and dispatches the EntityEvents around it, so actions
 * that need to happen on a change can listen to them instead of requiring a dedicated service per entity. Extend it
 * only for entities that need additional logic.
 */
class EntityService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly EventDispatcherInterface $eventDispatcher,
    ) {
    }

    /**
     * Creates the entity when it has not been persisted yet, updates it otherwise.
     */
    public function save(NamedEntityInterface $entity): void
    {
        if (null === $entity->getId()) {
            $this->create($entity);
        } else {
            $this->update($entity);
        }
    }

    public function create(NamedEntityInterface $entity): void
    {
        $this->dispatch($entity, EntityEvents::PRE_CREATE);

        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        $this->dispatch($entity, EntityEvents::POST_CREATE);
    }

    public function update(NamedEntityInterface $entity): void
    {
        $this->dispatch($entity, EntityEvents::PRE_UPDATE);

        $this->entityManager->flush();

        $this->dispatch($entity, EntityEvents::POST_UPDATE);
    }

    public function delete(NamedEntityInterface $entity): void
    {
        // Doctrine clears the id on flush, capture it so the POST_DELETE listeners still know which entity it was.
        $id = $entity->getId();

        $this->dispatch($entity, EntityEvents::PRE_DELETE, $id);

        $this->entityManager->remove($entity);
        $this->entityManager->flush();

        $this->dispatch($entity, EntityEvents::POST_DELETE, $id);
    }

    public function getEntityManager(): EntityManagerInterface
    {
        return $this->entityManager;
    }

    protected function getEventDispatcher(): EventDispatcherInterface
    {
        return $this->eventDispatcher;
    }

    protected function dispatch(NamedEntityInterface $entity, string $eventName, mixed $id = null): void
    {
        $this->eventDispatcher->dispatch(new EntityEvent($entity, $id ?? $entity->getId()), $eventName);
    }
}
