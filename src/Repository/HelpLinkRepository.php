<?php declare(strict_types=1);

namespace Stringkey\MetadataCoreBundle\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Stringkey\MetadataCoreBundle\Entity\HelpLink;

/**
 * @extends ServiceEntityRepository<HelpLink>
 */
class HelpLinkRepository extends ServiceEntityRepository
{
    public const string ALIAS = 'helpLink';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, HelpLink::class);
    }

    /**
     * The links of the entities of a class with the given ids, with their help texts.
     *
     * @param array<int|string> $entityIds
     *
     * @return HelpLink[]
     */
    public function findByEntities(string $entityName, array $entityIds): array
    {
        if ([] === $entityIds) {
            return [];
        }

        return $this->createQueryBuilder(self::ALIAS)
            ->select(self::ALIAS, 'help')
            ->join(self::ALIAS . '.help', 'help')
            ->andWhere(self::ALIAS . '.entityName = :entityName')
            ->andWhere(self::ALIAS . '.entityId IN (:entityIds)')
            ->setParameter('entityName', $entityName)
            ->setParameter('entityIds', array_map('strval', $entityIds))
            ->getQuery()
            ->getResult();
    }

    /**
     * The link for every entity of a class (the one without an entity id).
     */
    public function findForClass(string $entityName): ?HelpLink
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->select(self::ALIAS, 'help')
            ->join(self::ALIAS . '.help', 'help')
            ->andWhere(self::ALIAS . '.entityName = :entityName')
            ->andWhere(self::ALIAS . '.entityId IS NULL')
            ->setParameter('entityName', $entityName)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
