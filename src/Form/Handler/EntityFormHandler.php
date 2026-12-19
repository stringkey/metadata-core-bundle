<?php

namespace Stringkey\MetadataCoreBundle\Form\Handler;

use Psr\Log\LoggerInterface;
use Stringkey\MetadataCoreBundle\Entity\NamedEntityInterface;
use Stringkey\MetadataCoreBundle\Exception\ChangeBlockedException;
use Stringkey\MetadataCoreBundle\Service\EntityService;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;

/**
 * Handles a submitted form for a NamedEntityInterface entity and saves the entity through the EntityService.
 */
class EntityFormHandler
{
    public function __construct(
        protected readonly EntityService $entityService,
        protected readonly LoggerInterface $logger,
        #[Autowire('%kernel.environment%')]
        protected readonly string $environment,
    ) {
    }

    /**
     * @return bool Indicates whether or not the data got persisted successfully.
     * @throws \Exception
     */
    public function handle(FormInterface $form, Request $request): bool
    {
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return false;
        }

        /** @var NamedEntityInterface $entity */
        $entity = $form->getData();

        try {
            $this->entityService->save($entity);
        } catch (ChangeBlockedException $e) {
            // A listener refused the change, its reasons tell the user why
            foreach ($e->getReasons() as $reason) {
                $form->addError(new FormError($reason));
            }

            return false;
        } catch (\Exception $e) {
            if ('prod' !== $this->environment) {
                throw $e;
            }

            $this->logger->error(sprintf('Error handling form "%s": %s', (string) $entity->getName(), $e->getMessage()));
            $form->addError(new FormError('There was a problem saving the form, please try again later'));

            return false;
        }

        return true;
    }
}
