<?php
declare(strict_types=1);

namespace App\Controllers\Countries\T;

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;

class TurkmenistanController
{
    public function index()
    {
        ob_start();
        require_once dirname(__DIR__, 3) . '/Views/Countries/T/turkmenistan.php';
        $content = ob_get_clean();

        $stream = Utils::streamFor($content);
        $response = new Response;
        $response = $response->withBody($stream);
        return $response;
    }
}
?>
