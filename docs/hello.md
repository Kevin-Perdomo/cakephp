# Hello World - CakePHP 5

## Pré-requisitos

**PHP 8.1+**
```bash
sudo apt install php php-cli
```

**Composer**
```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

**Extensão MySQL**
```bash
sudo apt install php8.3-mysql
```

## Instalação

**Importante (Zsh):** Use aspas no comando.

```bash
composer create-project --prefer-dist "cakephp/app:5.*" nome_do_seu_projeto
```

## Alias (opcional)

```bash
echo 'alias cake="bin/cake"' >> ~/.zshrc
source ~/.zshrc
```

Agora use `cake server` em vez de `bin/cake server`.

## Hello World

**Controller:** `src/Controller/HelloController.php`

```php
<?php
namespace App\Controller;

class HelloController extends AppController
{
    public function index()
    {
        $this->set('mensagem', 'Olá Mundo com CakePHP 5!');
    }
}
```

**View:** `templates/Hello/index.php`

```php
<h1>Teste Inicial</h1>
<p><?= h($mensagem) ?></p>
```

## Executar

```bash
bin/cake server
```

- Home: http://localhost:8765
- Hello: http://localhost:8765/hello
