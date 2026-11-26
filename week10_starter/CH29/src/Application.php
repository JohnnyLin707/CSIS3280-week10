<?php

namespace CSIS3280;

class Application
{
    private DefaultController $defaultController;
    private ProductController $productController;

    public function __construct()
    {
        $this->defaultController = new DefaultController();
        $this->productController = new ProductController();
    }

    public function run(): void
    {
        $action = filter_input(INPUT_GET, 'action');
        $isPostSubmission = ($_SERVER['REQUEST_METHOD'] === 'POST');
        $username = $_SESSION['username'] ?? '';

        switch ($action)
        {
            case 'login':
                $formData = [
                    'username' => filter_input(INPUT_POST,'username'),
                    'password' => filter_input(INPUT_POST,'password'),
                ];
                if($isPostSubmission && $formData['username']){
                    $this->userController->processLogin($formData);
                }
                else{
                    $this->defaultController->homepage('wrong username or password');
                }

                break;

            case 'logout':
                unset($_SESSION['username']);
                session_destroy();
                $location ="/";
                header("Locatin: $location");
                break;

            case 'create':
                $this->productController->create();
                break;

            case 'processCreate':
                $description = filter_input(INPUT_POST,'description');
                $price = filter_input(INPUT_POST,'price',FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

                if($isPostSubmission && !empty($description) && !empty($price)){
                    $this->productController->processCreate($description,$price);
                }
                else{
                    $this->defaultController->error("Please enter your valid data");
                }
                break;

            case 'edit':
                $id = filter_input(INPUT_GET,'id',FILTER_SANITIZE_NUMBER_INT);
                if(!empty($id)){
                    $this->productController->edit($id);
                }
                else{
                    $this->defaultController->error("You need the id");
                }
                break;

            case 'processEdit':
                
                break;

            case 'products':
                $this->productController->list();
                break;

            case 'delete':
                $id = filter_input(INPUT_POST,'id',FILTER_SANITIZE_NUMBER_INT);
                if($isPostSubmission && !empty($id)){
                    $this->productController->delete($id);
                }
                else{
                    $this->defaultController->error("Please provide the id");
                }
                break;                  
                
            case 'deleteAll':
                break;

            case 'show':
                
                break;

            default:
                $this->defaultController->homepage('');
        }
    }

}