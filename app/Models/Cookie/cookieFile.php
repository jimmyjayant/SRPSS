<?php

try
{
    if(!file_exists(dirname(__DIR__) . '/Cookie/checkcookie.php'))
    {
        throw new Exception("checkcookie.php is missing.");
    }
    else
    {
        require_once dirname(__DIR__) . '/Cookie/checkcookie.php';
    }
}
catch(Exception $e)
{
    echo "<script>alert('{$e->getMessage()}');</script>";
}
?>
