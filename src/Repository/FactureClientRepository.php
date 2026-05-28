<?php

namespace App\Repository;

use App\Entity\FactureClient;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<FactureClient>
 */
class FactureClientRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FactureClient::class);
    }

    //    /**
    //     * @return FactureClient[] Returns an array of FactureClient objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('f')
    //            ->andWhere('f.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('f.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?FactureClient
    //    {
    //        return $this->createQueryBuilder('f')
    //            ->andWhere('f.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    public function generateNumero(): string
    {
        $today = new \DateTimeImmutable();
        $annee = $today->format('Y');  // Ex: 2024

        // On cherche le dernier numéro de l'année en cours
        $dernierNumero = $this->createQueryBuilder('f')
            ->select('f.numero')
            ->where('f.numero LIKE :prefix')
            ->setParameter('prefix', 'F-' . $annee . '%')
            ->orderBy('f.numero', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        if ($dernierNumero === null) {
            $sequence = 1;  // Première facture de l'année
        } else {
            // On extrait le séquentiel : "F-20240525-0003" → 3
            $parts = explode('-', $dernierNumero['numero']);
            $sequence = (int) end($parts) + 1;
        }

        // Format final : F-YYYYMMDD-0001
        return sprintf('F-%s-%04d', $today->format('Ymd'), $sequence);
    }

    // Toutes les factures triées par date
    public function findAllOrderedByDate(): array
    {
        return $this->createQueryBuilder('f')                       // évite les requêtes N+1
            ->orderBy('f.dateEmission', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // Filtrer par statut
    public function findByStatut(string $statut): array
    {
        return $this->createQueryBuilder('f')
            ->where('f.statut = :statut')
            ->setParameter('statut', $statut)
            ->orderBy('f.dateEmission', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // Filtrer par année
    public function findByAnnee(int $annee): array
    {
        return $this->createQueryBuilder('f')
            ->where('YEAR(f.dateEmission) = :annee')
            ->setParameter('annee', $annee)
            ->orderBy('f.dateEmission', 'DESC')
            ->getQuery()
            ->getResult();
    }
}