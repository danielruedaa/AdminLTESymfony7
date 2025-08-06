<?php

namespace App\Controller;

use App\Entity\Users;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
//use Symfony\Component\Routing\Annotation\Route;


final class LoginController extends AbstractController
{
    #[Route('/login', name: 'app_login',methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('login/index.html.twig');
    }

    /**
     *  cierre automatico configurado en
     * config/packages/security.yaml
     * @return void
     */
    #[Route('/logout', name: 'app_logout')]
    public function logout() {

    }
    #[Route('/login-check', name: 'app_login_check', methods: ['POST'])]
    public function loginCheck(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $passwordHasher,
        SessionInterface $session
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);
        $celular = $data['celular'] ?? '';
        $password = $data['password'] ?? '';

        // Si en tu entidad el campo es 'phone', cambia aquí:
//        dd($celular, $password);
        $user = $em->getRepository(Users::class)->findOneBy(['phone' => $celular]);

        if (!$user || !$passwordHasher->isPasswordValid($user, $password)) {
            return new JsonResponse(['success' => false, 'message' => 'Credenciales inválidas']);
        }
        $session->set('user_id', $user->getId());
        $session->set('user_name', $user->getName());
        return new JsonResponse(['success' => true]);
    }

}
