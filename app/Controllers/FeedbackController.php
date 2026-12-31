<?php
declare(strict_types=1);

namespace App\Controllers;

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;

class FeedbackController
{
    public function index()
    {
        ob_start();
        require_once dirname(__DIR__) . '/Views/feedback.php';
        $content = ob_get_clean();

        $stream = Utils::streamFor($content);
        $response = new Response;
        $response = $response->withBody($stream);
        return $response;
    }

    public function storeFeedback()
    {
        ob_start();
        require_once dirname(__DIR__) . '/Models/Feedback/insertFeedbackData.php';
        $content = ob_get_clean();

        $stream = Utils::streamFor($content);
        $response = new Response;
        $response = $response->withBody($stream);
        return $response;
    }
}
?>
