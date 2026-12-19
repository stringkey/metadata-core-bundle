<?php declare(strict_types=1);

namespace Stringkey\MetadataCoreBundle\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Stringkey\MetadataCoreBundle\Entity\Help;

/**
 * @extends ServiceEntityRepository<Help>
 */
class HelpRepository extends ServiceEntityRepository
{
    public const string ALIAS = 'help';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Help::class);
    }
}
