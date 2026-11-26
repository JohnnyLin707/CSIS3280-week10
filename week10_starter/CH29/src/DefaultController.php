<?php

namespace CSIS3280;

class DefaultController extends Controller
{
    public function homepage($error): void
    {
        $template = 'home.html.twig';
        $args = [
            'error' => $error
        ];
        print $this->twig->render($template, $args);
    }

    public function error(string $message): void
    {
        $template = 'error.html.twig';
        $args = [
            'message' => $message
        ];
        print $this->twig->render($template, $args);
    }



}