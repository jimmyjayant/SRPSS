<?php
declare(strict_types=1);

namespace App\Controllers\Countries\I;

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;

class IrelandController
{
    public function index()
    {
        // Fetching data from model
        ob_start();
        require_once dirname(__DIR__, 3) . '/Models/World/I/getirelanddata.php';
        $data = ob_get_clean();

        // Rendering View file
        ob_start();
        require_once dirname(__DIR__, 3) . '/Views/Countries/I/ireland.php';
        $content = ob_get_clean();

        $stream = Utils::streamFor($content);
        $response = new Response;
        $response = $response->withBody($stream);
        return $response;
    }
}
?>
