<?php
declare(strict_types=1);

namespace App\Controllers\Error;

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;


class ErrorController
{
    public function NotFound()
    {
        ob_start();
        require_once dirname(__DIR__) . "/Views/error/404.php";
        $content = ob_get_clean();

        $stream = Utils::streamFor($content);
        $response = new Response(404);
        $response = $response->withBody($stream);
        return $response;
    }

    public function ServiceUnavailable()
    {
        ob_start();
        require_once dirname(__DIR__) . "/Views/error/503.php";
        $content = ob_get_clean();

        $stream = Utils::streamFor($content);
        $response = new Response(503);
        $response = $response->withBody($stream);
        return $response;
    }
}
?>
