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
    <div class="part13">
        <h2>Science Fair</h2>

        <p>
            A science fair usually involves students or individuals presenting their own scientific projects or research. These projects often involve experimentation, hypothesis testing, and the scientific method.
        </p>

        <p>
            Science fairs tend to be more localized, often occurring in schools, communities, or academic settings. They may be judged by professionals, scientists, or educators, with prizes or recognition awarded for the best projects.
        </p>

        <p>
            Participants typically set up booths or displays where they present their findings. This can involve presenting a hypothesis, experiment process, results, and conclusions. The projects are often judged based on originality, scientific reasoning, and the quality of the work.
        </p>

        <p>
            The primary aim is to foster learning and understanding of scientific concepts, often in a competitive environment where participants can earn recognition, scholarships, or prizes.
        </p>

        <img src="images/science fair.jpg" alt="Science Fair">
    </div>
</div>

<?php require 'footer.php'; ?>
    </body>
</html>
