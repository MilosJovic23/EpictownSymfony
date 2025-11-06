<?php

    namespace App\Controller;


    use App\Repository\ComicbooksRepository;
    use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
    use Symfony\Component\HttpFoundation\Response;
    use Symfony\Component\Routing\Annotation\Route;

    class HomeController extends AbstractController
    {

        #[Route('/{_locale}', name:'home_page' ,requirements: ['_locale' => 'en|sr'],defaults: ['_locale' => 'en'])]
        public function index ( ComicbooksRepository $repository ) :Response {

            $comics = $repository->findAll();

            return $this->render('home.html.twig',[
                'comics' => $comics
            ]);
        }

    }