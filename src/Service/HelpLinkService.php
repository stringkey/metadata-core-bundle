<?php declare(strict_types=1);

namespace Stringkey\MetadataCoreBundle\Service;

use Doctrine\Persistence\Proxy;
use Stringkey\MetadataCoreBundle\Entity\Help;
use Stringkey\MetadataCoreBundle\Entity\HelpLink;
use Stringkey\MetadataCoreBundle\Repository\HelpLinkRepository;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Routing\Exception\ExceptionInterface as RoutingException;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

/**
 * Finds the help text linked to an entity and its uri. Taken from the UpperEast HelpBundle, without its dataset
 * specifics: preload() the links of the entities a form shows, then ask getHelpUri() per entity.
 *
 * The uri is the help's REST route (stringkey_metadata_core.help.route) when the app has it, otherwise the help's own
 * external or internal uri.
 */
class HelpLinkService
{
    /** @var array<string, array<string, HelpLink>> Links by entity class and id */
    private array $helpLinks = [];

    public function __construct(
        private readonly HelpLinkRepository $helpLinkRepository,
        private readonly UrlGeneratorInterface $urlGenerator,
        #[Autowire('%stringkey_metadata_core.help.route%')]
        private readonly ?string $helpRoute = null,
    ) {
    }

    /**
     * Loads the links of the given entities of one class with one query.
     *
     * @param object[] $entities
     */
    public function preload(array $entities): void
    {
        $idsByClass = [];
        foreach ($entities as $entity) {
            $idsByClass[self::className($entity)][] = (string) $entity->getId();
        }

        foreach ($idsByClass as $class => $ids) {
            foreach ($this->helpLinkRepository->findByEntities($class, $ids) as $helpLink) {
                $this->helpLinks[$class][$helpLink->getEntityId()] = $helpLink;
            }
        }
    }

    public function getHelp(object $entity): ?Help
    {
        $class = self::className($entity);
        $id = (string) $entity->getId();
        if (!isset($this->helpLinks[$class][$id])) {
            $this->preload([$entity]);
        }

        return ($this->helpLinks[$class][$id] ?? null)?->getHelp();
    }

    public function getHelpUri(object $entity): ?string
    {
        return $this->constructHelpUri($this->getHelp($entity));
    }

    /**
     * The uri of the help linked to a class as a whole.
     */
    public function getEntityHelpUri(string $entityName): ?string
    {
        return $this->constructHelpUri($this->helpLinkRepository->findForClass($entityName)?->getHelp());
    }

    private function constructHelpUri(?Help $help): ?string
    {
        if (null === $help) {
            return null;
        }

        if (null !== $this->helpRoute && null !== $help->getId()) {
            try {
                return $this->urlGenerator->generate($this->helpRoute, ['_format' => 'json', 'id' => $help->getId()]);
            } catch (RoutingException) {
                // The app has no help route, fall back to the help's own uri
            }
        }

        return $help->getExternalUri() ?? $help->getInternalUri();
    }

    private static function className(object $entity): string
    {
        $class = $entity::class;

        return $entity instanceof Proxy ? get_parent_class($entity) : $class;
    }
}
