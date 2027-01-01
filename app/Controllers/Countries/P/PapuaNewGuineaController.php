<?php
declare(strict_types=1);

namespace App\Controllers\Countries\P;

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;

class PapuaNewGuineaController
{
    public function index()
    {
        // Fetching data from model
        ob_start();
        require_once dirname(__DIR__, 3) . '/Models/World/P/getpapuanewguineadata.php';
        $data = ob_get_clean();

        // Rendering View file
        ob_start();
        require_once dirname(__DIR__, 3) . '/Views/Countries/P/papua_new_guinea.php';
        $content = ob_get_clean();

        $stream = Utils::streamFor($content);
        $response = new Response;
        $response = $response->withBody($stream);
        return $response;
    }
}
?>