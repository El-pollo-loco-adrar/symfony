<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\UserRepository;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\User;
use App\Form\UserType;

final class UserController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    #[Route('/user', name: 'app_user')]
    public function index(UserRepository $user): Response
    {
        //Je récupère tous mes utilisateurs
        $users = $user->findAll();

        return $this->render('user/index.html.twig', [
            'controller_name' => 'UserController',
            'toto' => $users,
        ]);
    }

    #[Route('/user/{email}', name: 'app_user_email')]
    public function indexEmail(UserRepository $user, $email): Response
    {
        //Je récupère un utilisateur selon son mail
        $users = $user->findOneBy([ 'email_user' => $email]);

        return $this->render('user/index.html.twig', [
            'controller_name' => 'UserController',
            'objectUser' => $users,
        ]);
    }

    #[Route('/create/user', name: 'app_user_create', methods: ['GET','POST'])]
    public function createUser(Request $request): Response
    {
        //Créer un nouvel utilisateur
        $newUser = new User();
        
        //Création du formulaire de connexion
        $form = $this->createForm(UserType::class, $newUser);

        //Récupérer les données du formulaire
        $form->handleRequest($request);

        //Vérifier si le formulaire est soumis et valide
        if ($form->isSubmitted() && $form->isValid()){

            //Enregistrer en BDD
            $this->em->persist($newUser);
            $this->em->flush();

            //Redirection vers la liste des utilisateurs
            return $this->redirectToRoute('app_user_create', ['message' => 'Inscription ok !!!!']);
        }

        // $message = '';
        // if(isset($_GET['message']) && !empty($_GET['message'])){
        //     $message = $_GET['message'];
        // }

        return $this->render('user/index.html.twig', [
            'controller_name' => 'UserController',
            'form'=>$form,
            'message' =>$request->query->get('message'),
        ]);
    }
}
