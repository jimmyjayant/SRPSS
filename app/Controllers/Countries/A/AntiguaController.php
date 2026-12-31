<?php
declare(strict_types=1);

namespace App\Controllers\Countries\A;

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;

class AntiguaController
{
    public function index()
    {
        ob_start();
        require_once dirname(__DIR__, 3) . '/Views/Countries/A/antigua_and_barbuda.php';
        $content = ob_get_clean();

        $stream = Utils::streamFor($content);
        $response = new Response;
        $response = $response->withBody($stream);
        return $response;
    }
}
?>
