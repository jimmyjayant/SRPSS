<?php
    // require 'sessionstart.php';
    // try
    // {
    //     if(!file_exists(dirname(__DIR__) . '/Models/checkcookie.php'))
    //     {
    //         throw new Exception("checkcookie.php is missing.");
    //     }
    //     else
    //     {
    //         require dirname(__DIR__) . '/Models/checkcookie.php';
    //     }
    // }
    // catch(Exception $e)
    // {
    //     echo "<script>alert('{$e->getMessage()}');</script>";
    // }

    require_once dirname(__DIR__) . "/Models/cookieFile.php";
    
    $css = ["css/index.css", "css/headerandnavbar.css", "css/table.css", "css/footer.css"];

    require 'headerandnavbar.php'; 
?>

<div class="main">
    <div class="part12">
        <h2>Science Exhibition</h2>

        <p>
            A science exhibition is typically an event where scientific knowledge, discoveries, and innovations are showcased. It may focus on a specific theme or scientific topic and can involve a wide range of displays, including models, interactive exhibits, demonstrations, and informational posters.
        </p>

        <p>
            Exhibitions are often open to the general public and are meant to educate and engage people in science in a more exploratory way.
        </p>

        <p>
            There may be multiple exhibits or booths where different projects or inventions are presented. These could be curated by institutions, universities, companies, or schools. It's not always competitive and could feature more passive viewing, where people can learn about the subject matter.
        </p>

        <p>
            The goal is usually educational, meant to spark curiosity and inspire interest in science across a broad audience.
        </p>

        <img src="images/science exhibition.jpg" alt="Science Exhibition">
    </div>
</div>

<?php require 'footer.php'; ?>
    </body>
</html>
