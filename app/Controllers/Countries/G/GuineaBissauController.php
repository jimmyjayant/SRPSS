<?php
declare(strict_types=1);

namespace App\Controllers\Countries\G;

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;

class GuineaBissauController
{
    public function index()
    {
        // Fetching data from model
        ob_start();
        require_once dirname(__DIR__, 3) . '/Models/World/G/getguinea-bissaudata.php';
        $data = ob_get_clean();

        // Rendering View file
        ob_start();
        require_once dirname(__DIR__, 3) . '/Views/Countries/G/guinea_bissau.php';
        $content = ob_get_clean();

        $stream = Utils::streamFor($content);
        $response = new Response;
        $response = $response->withBody($stream);
        return $response;
    }
}
?>
