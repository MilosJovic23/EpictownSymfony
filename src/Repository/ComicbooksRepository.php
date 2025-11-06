<?php

namespace App\Repository;

use App\Entity\Comicbooks;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Comicbooks>
 */
class ComicbooksRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Comicbooks::class);
    }

//    /**
//     * @return Comicbooks[] Returns an array of Comicbooks objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('c.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Comicbooks
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
    public function findByTitleOrAuthor( string $searchTerm = null ){

        $qb = $this->createQueryBuilder('c');

        if ( $searchTerm ) {
            $qb->where('c.title LIKE :searchTerm')
                ->orWhere('c.author LIKE :searchTerm')
                ->setParameter('searchTerm', '%'.$searchTerm.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
