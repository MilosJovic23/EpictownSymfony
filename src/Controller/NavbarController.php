<?php

    namespace App\Controller;

    use App\Entity\Comicbooks;
    use App\Repository\ComicbooksRepository;
    use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
    use Symfony\Component\HttpFoundation\Response;
    use Symfony\Component\Routing\Annotation\Route;

    class NavbarController extends AbstractController
    {

        #[Route('/{_locale}/about', name: 'about_page',requirements: ['_locale'=>'en|sr'],defaults: ['_locale'=>'en'])]
        public function about() : Response {
            return $this->render('navigation/about.html.twig');
        }
        #[Route('/{_locale}/blog', name: 'blog_page',requirements: ['_locale'=>'en|sr'],defaults: ['_locale'=>'en'])]
        public function blog() : Response {
            return $this->render('navigation/blog.html.twig');
        }
        #[Route('/{_locale}/contact', name: 'contact_page',requirements: ['_locale'=>'en|sr'],defaults: ['_locale'=>'en'])]
        public function contact() : Response {
            return $this->render('navigation/contact.html.twig');
        }
        #[Route('/{_locale}/dashboard', name: 'dashboard_page',requirements: ['_locale'=>'en|sr'],defaults: ['_locale'=>'en'])]
        public function dashboard( ComicbooksRepository $repository ) : Response {

            $comics = $repository->findAll();

            return $this->render('navigation/dashboard.html.twig',[
                'comics' => $comics
            ]);
        }


    }