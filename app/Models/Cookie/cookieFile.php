<?php

try
{
    if(!file_exists(dirname(__DIR__) . '/Models/checkcookie.php'))
    {
        throw new Exception("checkcookie.php is missing.");
    }
    else
    {
        require_once dirname(__DIR__) . '/Models/checkcookie.php';
    }
}
catch(Exception $e)
{
    echo "<script>alert('{$e->getMessage()}');</script>";
}
?>
