<?php
    require_once dirname(__DIR__, 3) . "/Models/Cookie/cookieFile.php";

    $css = ["css/index.css", "css/headerandnavbar.css", "css/table.css", "css/footer.css"];

    require dirname(__DIR__, 2) . '/headerandnavbar.php'; 
?>

<?php
$cachefile = dirname(__DIR__, 4) . "/writable/cache/" . "central_african_republic_main_body.php" . ".cache";
$cachetime = 3600; // 1 hour (cache time in seconds)
// If the cache file exists and is younger than the cache time, then include it
if(file_exists($cachefile) && (filemtime($cachefile) + $cachetime > time()))
{
    require($cachefile);
    //exit();
}
else
{
    ob_start();
    $html = <<<HEREDOC
<div class="main">
    <h3>
        Central African Republic
    </h3>
    <!-- Data from Database will be listed here -->
    <div id="science_in_Central_African_Republic">
HEREDOC;

echo $html;

echo $data;

// require dirname(__DIR__, 3) . '/Models/World/C/getcentralafricanrepublicdata.php';

$html1 = <<<HEREDOC
</div></div>
HEREDOC;

echo $html1;

// Save the contents of the output buffer to the cached file
$fp = fopen($cachefile, "w");
fwrite($fp, ob_get_contents());
fclose($fp);
//ob_end_flush();
$central_african_republic_main_body = ob_get_clean(); // clean or empty the buffer 
echo $central_african_republic_main_body;
}
?>

<?php require dirname(__DIR__, 2) . '/footer.php'; ?>
    </body>
</html>