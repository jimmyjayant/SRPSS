<?php
declare(strict_types=1);

namespace App\Controllers;

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;

class MoviesController
{
    public function index()
    {
        // Fetching movies data from model
        ob_start();
        require_once dirname(__DIR__) . '/Models/Webpages/getmoviedata.php';
        $data = ob_get_clean();

        // Fetching web series data from model
        ob_start();
        require_once dirname(__DIR__) . '/Models/Webpages/getwebseriesdata.php';
        $data1 = ob_get_clean();

        // Rendering View file
        ob_start();
        require_once dirname(__DIR__) . '/Views/movies.php';
        $content = ob_get_clean();

        $stream = Utils::streamFor($content);
        $response = new Response;
        $response = $response->withBody($stream);
        return $response;
    }
}
?>
