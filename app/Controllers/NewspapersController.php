<?php
declare(strict_types=1);

namespace App\Controllers;

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;

class NewspapersController
{
    public function index()
    {
        // Fetching newspapers data from model
        ob_start();
        require_once dirname(__DIR__) . '/Models/Webpages/getnewspaperdata.php';
        $data = ob_get_clean();

        // Rendering View file
        ob_start();
        require_once dirname(__DIR__) . '/Views/newspapers.php';
        $content = ob_get_clean();

        $stream = Utils::streamFor($content);
        $response = new Response;
        $response = $response->withBody($stream);
        return $response;
    }
}
?>
