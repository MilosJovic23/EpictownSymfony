<?php

    namespace App\Controller;

    use App\Entity\User;
    use App\Form\UserLoginType;
    use App\Form\UserType;
    use Doctrine\ORM\EntityManagerInterface;
    use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
    use Symfony\Component\HttpFoundation\Request;
    use Symfony\Component\HttpFoundation\Response;
    use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
    use Symfony\Component\Routing\Annotation\Route;

    class UserController extends AbstractController
    {

        #[Route('/{_locale}/user/register', name: 'user_register',requirements: ['_locale'=>'en|sr'],defaults: ['_locale'=>'en'])]
        public function register( Request $request , EntityManagerInterface $manager, UserPasswordHasherInterface $passwordHasher ) : Response {

            $user = new User;
            $form = $this->createForm(UserType::class, $user);
            $form->handleRequest( $request );

            if ( $form->isSubmitted() && $form->isValid() ) {

                $hashedPassword = $passwordHasher->hashPassword( $user ,$form->get( 'password')->getData() );
                $user->setPassword( $hashedPassword );
                $manager->persist( $user );
                $manager->flush();

                $this->addFlash('success', 'You have been successfully registered!');

                return $this->redirectToRoute( 'user_login' );
            }

            return $this->render('navigation/register.html.twig',
                ['form' => $form ]

            );

        }

    }