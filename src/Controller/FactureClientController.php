<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\FactureClientRepository;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\FactureClient;
use App\Form\FactureClientType;

final class FactureClientController extends AbstractController
{
    // Affichage de la liste des factures
    #[Route('/facture_client', name: 'app_facture_client')]
    public function index(FactureClientRepository $factureRepo): Response
    {
        $factures = $factureRepo->findAllOrderedByDate();

        return $this->render('facture_client/index.html.twig', [
            'factures' => $factures,
        ]);
    }

    
    // Création d'une facture : formulaire + traitement
    #[Route('/facture_client/nouveau', name: 'app_facture_client_nouveau')]
    public function nouveau(Request $request, EntityManagerInterface $em, FactureClientRepository $factureRepo): Response
    {
        $facture = new FactureClient();  // statut + createdAt automatiques

        $form = $this->createForm(FactureClientType::class, $facture);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // Numéro séquentiel annuel
            $facture->setNumero($factureRepo->generateNumero());

            $em->persist($facture);
            $em->flush();  // ← déclenche PrePersist → calcul TTC + numero TEMP retiré

            $this->addFlash('success', 'Facture ' . $facture->getNumero() . ' créée avec succès.');

            return $this->redirectToRoute('app_facture_client');
        }

        return $this->render('facture_client/nouveau.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
