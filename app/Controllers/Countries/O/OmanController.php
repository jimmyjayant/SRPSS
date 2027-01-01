<?php
declare(strict_types=1);

namespace App\Controllers\Countries\O;

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;

class OmanController
{
    public function index()
    {
        // Fetching data from model
        ob_start();
        require_once dirname(__DIR__, 3) . '/Models/World/O/getomandata.php';
        $data = ob_get_clean();

        // Rendering View file
        ob_start();
        require_once dirname(__DIR__, 3) . '/Views/Countries/O/oman.php';
        $content = ob_get_clean();

        $stream = Utils::streamFor($content);
        $response = new Response;
        $response = $response->withBody($stream);
        return $response;
    }
}
?>
