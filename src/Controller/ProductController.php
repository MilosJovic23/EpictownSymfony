<?php

    namespace App\Controller;

    use App\Entity\Comicbooks;
    use App\Form\ComicbookType;
    use App\Repository\ComicbooksRepository;
    use Doctrine\ORM\EntityManagerInterface;
    use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
    use Symfony\Component\HttpFoundation\Request;
    use Symfony\Component\HttpFoundation\Response;
    use Symfony\Component\Routing\Annotation\Route;

    class ProductController extends AbstractController
    {

        #[Route('/{_locale}/products', name: 'product_list',requirements: ['_locale'=>'en|sr'],defaults: ['_locale'=>'en'])]
        public function list(ComicbooksRepository $repository): Response
        {

            $comics = $repository->findAll();

            return $this->render('products.html.twig', [
                'comics' => $comics
            ]);
        }

        #[Route('/{_locale}/product/{id<\d+>}', name: 'product_detail',requirements: ['_locale'=>'en|sr'],defaults: ['_locale'=>'en'])]
        public function show(Comicbooks $comicbooks): Response
        {

            return $this->render('singleProduct.html.twig', [
                'comicbook' => $comicbooks
            ]);
        }

        #[Route('/{_locale}/product/new', name: 'product_new',requirements: ['_locale'=>'en|sr'],defaults: ['_locale'=>'en'])]
        public function new(Request $request, EntityManagerInterface $manager): Response
        {

            $comicbook = new Comicbooks;

            $form = $this->createForm(ComicbookType::class, $comicbook);
            $form->handleRequest($request);

            if ( $form->isSubmitted() && $form->isValid() ) {

                $manager->persist($comicbook);
                $manager->flush();

                return $this->redirectToRoute('product_detail', [
                    'id' => $comicbook->getId()
                ]);
            }
            return $this->render('newProduct.html.twig', [
                'form' => $form
            ]);

        }

        #[Route('/{_locale}/product/{id<\d+>}/edit', name: 'product_edit',requirements: ['_locale'=>'en|sr'],defaults: ['_locale'=>'en'])]
        public function edit(Comicbooks $comicbooks, Request $request, EntityManagerInterface $manager): Response
        {

            $form = $this->createForm(ComicbookType::class, $comicbooks);
            $form->handleRequest($request);

            if ( $form->isSubmitted() && $form->isValid() ) {

                $manager->flush();

                return $this->redirectToRoute('product_detail', [
                    'id' => $comicbooks->getId()
                ]);
            }

            return $this->render('edit.html.twig', [
                'form' => $form
            ]);
        }

        #[Route('/product/{id<\d+>}/delete', name: 'product_delete')]
        public function delete( int $id, EntityManagerInterface $manager ): Response
        {

            $comicbook = $manager->getRepository(Comicbooks::class)->find($id);

            if ( !$comicbook ) {
                throw $this->createNotFoundException('Comicbook with given id not found');
            }

                $manager->remove($comicbook);
                $manager->flush();

            return $this->redirectToRoute('dashboard_page');

        }
        #[Route('/{_locale}/product/search', name: 'product_search',requirements: ['_locale'=>'en|sr'],defaults: ['_locale'=>'en'])]
        public function search( Request $request, ComicbooksRepository $repository ): Response{

            $searchTerm = trim($request->query->get('search_term', ''));
            $comicBooks = [];

            if ( $searchTerm !== '' ) {
                $comicBooks = $repository->findByTitleOrAuthor($searchTerm);
            }

           return $this->render('search/searchList.html.twig', [
               'comicbooks' => $comicBooks
           ]);
        }
    }

