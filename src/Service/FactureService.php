<?php
namespace App\Service;

use App\Entity\FactureClient;
use App\Repository\FactureClientRepository;

class FactureService
{
    public function __construct(
        private FactureClientRepository $factureRepo
    ) {}

    public function initFacture(): FactureClient
    {
        $facture = new FactureClient();
        $facture->setNumero($this->factureRepo->generateNumero());
        return $facture;
    }
}