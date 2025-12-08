<?php
namespace App\Controller;

class HelloController extends AppController
{
    public function index()
    {
        $this->set('mensagem', 'Olá Mundo com CakePHP 5.2.10 Chiffon');
    }
}
