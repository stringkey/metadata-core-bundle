<?php declare(strict_types=1);

namespace Stringkey\MetadataCoreBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Stringkey\MetadataCoreBundle\Repository\HelpLinkRepository;

/**
 * Links a help text to an entity, by class name and id, or to every entity of a class when the id is left empty.
 * Taken from the UpperEast HelpBundle; the id is a string so integer and uuid ids both fit.
 */
#[ORM\Table(name: 'help_link')]
#[ORM\Index(name: 'help_link_entity_idx', columns: ['entity_name', 'entity_id'])]
#[ORM\Entity(repositoryClass: HelpLinkRepository::class)]
class HelpLink
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id', type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Help::class)]
    #[ORM\JoinColumn(name: 'help_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private Help $help;

    #[ORM\Column(name: 'entity_name', type: 'string', length: 255)]
    private string $entityName;

    #[ORM\Column(name: 'entity_id', type: 'string', length: 36, nullable: true)]
    private ?string $entityId;

    public function __construct(Help $help, string $entityName, int|string|null $entityId = null)
    {
        $this->help = $help;
        $this->entityName = $entityName;
        $this->entityId = null === $entityId ? null : (string) $entityId;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getHelp(): Help
    {
        return $this->help;
    }

    public function getEntityName(): string
    {
        return $this->entityName;
    }

    public function getEntityId(): ?string
    {
        return $this->entityId;
    }
}
