<?php
    // require dirname(__DIR__) . '/sessionstart.php';
    try
    {
        if(!file_exists(dirname(__DIR__, 2) . '/Models/checkcookie.php'))
        {
            throw new Exception("checkcookie.php is missing.");
        }
        else
        {
            require dirname(__DIR__, 2) . '/Models/checkcookie.php';
        }
    }
    catch(Exception $e)
    {
        echo "<script>alert('{$e->getMessage()}');</script>";
    }

    $css = ["css/index.css", "css/headerandnavbar.css", "css/table.css", "css/footer.css"];
    
    require dirname(__DIR__) . '/headerandnavbar.php'; ?>
<?php
$cachefile = dirname(__DIR__, 3) . "/writable/cache/" . "afghanistan_main_body.php" . ".cache";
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
        Afghanistan 
    </h3>
    <!-- Data from Database will be listed here -->
    <div id="science_in_Afghanistan">
HEREDOC;

echo $html;

require dirname(__DIR__, 2) . '/Models/world/getafghanistandata.php';

$html1 = <<<HEREDOC
</div></div>
HEREDOC;

echo $html1;

// Save the contents of the output buffer to the cached file
$fp = fopen($cachefile, "w");
fwrite($fp, ob_get_contents());
fclose($fp);
//ob_end_flush();
$afghanistan_main_body = ob_get_clean(); // clean or empty the buffer 
echo $afghanistan_main_body;
}
?>

<?php require dirname(__DIR__) . '/footer.php'; ?>
    </body>
</html>
