<?php
    // require 'sessionstart.php';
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

    $css = ["css/index.css", "css/headerandnavbar.css", "css/footer.css"];

    require 'headerandnavbar.php'; 
?>

<div class="main"></div>

<?php require 'footer.php'; ?>
    </body>
</html>
