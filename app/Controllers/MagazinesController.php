<?php
declare(strict_types=1);

namespace App\Controllers;

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;

class MagazinesController
{
    public function index()
    {
        // Fetching magazine data from model
        ob_start();
        require_once dirname(__DIR__) . '/Models/Webpages/getmagazinedata.php';
        $data = ob_get_clean();

        ob_start();
        require_once dirname(__DIR__) . "/Models/Webpages/getjournaldata.php";
        $data1 = ob_get_clean();

        // Rendering View file
        ob_start();
        require_once dirname(__DIR__) . '/Views/magazines.php';
        $content = ob_get_clean();
        $stream = Utils::streamFor($content);
        $response = new Response;
        $response = $response->withBody($stream);
        return $response;
    }
}
?>
