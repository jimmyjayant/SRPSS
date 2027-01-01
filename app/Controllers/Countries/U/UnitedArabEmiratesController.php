<?php
declare(strict_types=1);

namespace App\Controllers\Countries\U;

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;

class UnitedArabEmiratesController
{
    public function index()
    {
        // Fetching data from model
        ob_start();
        require_once dirname(__DIR__, 3) . '/Models/World/U/getunitedarabemiratesdata.php';
        $data = ob_get_clean();

        // Rendering View file
        ob_start();
        require_once dirname(__DIR__, 3) . '/Views/Countries/U/united_arab_emirates.php';
        $content = ob_get_clean();

        $stream = Utils::streamFor($content);
        $response = new Response;
        $response = $response->withBody($stream);
        return $response;
    }
}
?>
