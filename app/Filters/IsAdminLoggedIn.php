<?php

// Access Denied for Web page DIRECT ACCESS 
if(!isset($_SESSION['username']) || ($_SESSION['username'] !== "admin"))
{
    header("location: login");
    die();
}
?>
