<?php declare(strict_types=1);

namespace Stringkey\MetadataCoreBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Stringkey\MetadataCoreBundle\Repository\HelpRepository;

/**
 * A help text, linked to entities through HelpLink. Taken from the UpperEast HelpBundle.
 */
#[ORM\Table(name: 'help')]
#[ORM\Entity(repositoryClass: HelpRepository::class)]
class Help implements NamedEntityInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id', type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(name: 'title', type: 'string', nullable: false)]
    private ?string $title = null;

    #[ORM\Column(name: 'short_description', type: 'string', nullable: false)]
    private ?string $shortDescription = null;

    #[ORM\Column(name: 'body', type: 'text', nullable: false)]
    private ?string $body = null;

    #[ORM\Column(name: 'document_reference', type: 'string', nullable: true)]
    private ?string $documentReference = null;

    #[ORM\Column(name: 'external_uri', type: 'string', nullable: true)]
    private ?string $externalUri = null;

    #[ORM\Column(name: 'internal_uri', type: 'string', nullable: true)]
    private ?string $internalUri = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * The title, as the name of a help text.
     */
    public function getName(): ?string
    {
        return $this->title;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getShortDescription(): ?string
    {
        return $this->shortDescription;
    }

    public function setShortDescription(string $shortDescription): static
    {
        $this->shortDescription = $shortDescription;

        return $this;
    }

    public function getBody(): ?string
    {
        return $this->body;
    }

    public function setBody(string $body): static
    {
        $this->body = $body;

        return $this;
    }

    public function getDocumentReference(): ?string
    {
        return $this->documentReference;
    }

    public function setDocumentReference(?string $documentReference): static
    {
        $this->documentReference = $documentReference;

        return $this;
    }

    public function getExternalUri(): ?string
    {
        return $this->externalUri;
    }

    public function setExternalUri(?string $externalUri): static
    {
        $this->externalUri = $externalUri;

        return $this;
    }

    public function getInternalUri(): ?string
    {
        return $this->internalUri;
    }

    public function setInternalUri(?string $internalUri): static
    {
        $this->internalUri = $internalUri;

        return $this;
    }

    public function __toString(): string
    {
        return (string) $this->title;
    }
}
