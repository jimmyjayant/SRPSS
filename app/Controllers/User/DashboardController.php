<?php
declare(strict_types=1);

namespace App\Controllers\User;

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;

class DashboardController
{
    public function index()
    {
        ob_start();
        require_once dirname(__DIR__) . '/Views/user/dashboard.php';
        $content = ob_get_clean();

        $stream = Utils::streamFor($content);
        $response = new Response;
        $response = $response->withBody($stream);
        return $response;
    }
}
?>
