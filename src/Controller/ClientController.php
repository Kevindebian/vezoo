<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ClientRepository;
use App\Form\ClientType;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Client;

final class ClientController extends AbstractController
{
    #[Route('/client', name: 'app_client')]
    public function index(ClientRepository $clientRepo): Response
    {
        $clients = $clientRepo->findAll();
        return $this->render('client/index.html.twig', [
            'clients' => $clients,
        ]);
    }

    // Création d'un client : formulaire + traitement
    #[Route('/client/nouveau', name: 'app_client_nouveau')]
    public function nouveau(Request $request, EntityManagerInterface $em, ClientRepository $clientRepo): Response
    {
        $client = new Client();  

        $form = $this->createForm(ClientType::class, $client);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $em->persist($client);
            $em->flush();

            $this->addFlash('success', 'Client ' . $client->getNom() . ' créé avec succès.');

            return $this->redirectToRoute('app_client');
        }

        return $this->render('client/nouveau.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
