<?php

namespace CSIS3280;

class ProductController extends Controller
{
    private ProductRepository $productRepository;

    public function __construct()
    {
        parent::__construct();
        $this->productRepository = new ProductRepository();
    }

    public function create(): void
    {
        $template = 'product/create.html.twig';
        $args = [];
        print $this->twig->render($template, $args);
    }

    public function processCreate(string $description, float $price): void
    {
        $newId = $this->productRepository->insert($description,$price);

        $_SESSION['id'] = $newId;

        $location = '/?action=products';
        header("Location: $location");
    }

    public function list(): void
    {
        $products = $this->productRepository->findAll();
        $id = $this->getIdFromSession();

        $template = 'product/list.html.twig';
        $args = [
            'products' => $products,
            'id' => $id
        ];
        print $this->twig->render($template, $args);
    }

    private function getIdFromSession(): ?int
    {
        $id = NULL;
        if (isset($_SESSION['id'])) {
            $id = $_SESSION['id'];

            // Remove it now that it's been retrieved
            unset($_SESSION['id']);
        }

        return $id;
    }

    public function edit(int $id): void
    {
        $product = $this->productRepository->find($id);
        $template = 'product/edit.html.twig';
        $args = ['product' => $product];

        print $this->twig->render($template,$args);
    }

    public function processEdit(int $id, string $description,
                                float $price): void
    {
        
    }    

    public function delete(int $id): void
    {
        $this->productRepository->delete($id);
        $location = '/?action=products';
        header("Location: $location");
    }  

    public function deleteAll(): void
    {
        
    }

    public function show(int $id): void
    {
        
    } 

    

}