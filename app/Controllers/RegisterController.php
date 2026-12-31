<?php
declare(strict_types=1);

namespace App\Controllers;

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;

class RegisterController
{
    public function index()
    {
        ob_start();
        require_once dirname(__DIR__) . '/Views/register.php';
        $content = ob_get_clean();

        $stream = Utils::streamFor($content);

        $response = new Response;
        $response = $response->withBody($stream);
        return $response;
    }

    public function signUp()
    {
        ob_start();
        require_once dirname(__DIR__) . '/Models/Register/insertNewUser.php';
        $content = ob_get_clean();

        $stream = Utils::streamFor($content);

        $response = new Response;
        $response = $response->withBody($stream);
        return $response;
    }
}
?>
