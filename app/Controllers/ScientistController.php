<?php
declare(strict_types=1);

namespace App\Controllers;

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;

class ScientistController
{
    public function index()
    {
        // Fetching scientist data from model
        ob_start();
        require_once dirname(__DIR__) . '/Models/Webpages/getscientistdata.php';
        $data = ob_get_clean();

        // Rendering View file
        ob_start();
        require_once dirname(__DIR__) . '/Views/scientist.php';
        $content = ob_get_clean();

        $stream = Utils::streamFor($content);
        $response = new Response;
        $response = $response->withBody($stream);
        return $response;
    }
}
?>
