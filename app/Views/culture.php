<?php
    // require 'sessionstart.php';
    // try
    // {
    //     if(!file_exists(dirname(__DIR__, 2) . '/Models/checkcookie.php'))
    //     {
    //         throw new Exception("checkcookie.php is missing.");
    //     }
    //     else
    //     {
    //         require dirname(__DIR__, 2) . '/Models/checkcookie.php';
    //     }
    // }
    // catch(Exception $e)
    // {
    //     echo "<script>alert('{$e->getMessage()}');</script>";
    // }

    require_once dirname(__DIR__) . "/Models/cookieFile.php";
    
    $css = ["css/index.css", "css/headerandnavbar.css", "css/footer.css"];
    
    require 'headerandnavbar.php'; 
?>

        <div class="main">
            <div class="part8">
                <div class="part81">
                    <h2>
                        Culture 
                    </h2>

                    <p>
                        Check out the Culture Section 

                        <br>
                        <br>

                        <img src="images/culture.webp" alt="Scientific Culture">
                    </p>
                </div>

                <div class="part82">
                    <div class="part821">
                        <h2>
                            Magazines 
                        </h2>

                        <p>
                            Check out the Scientific Magazines 

                            <br>
                            <br>

                            <a href="magazines">Magazines</a>

                            <br>
                            <br>

                            <img src="images/magazines.jpg" width="300px" height="300px" alt="Scientific Magazines">
                        </p>
                    </div>

                    <div class="part822">
                        <h2>
                            Newspapers 
                        </h2>

                        <p>
                            Check out the Scientific Newspapers 

                            <br>
                            <br>
                            <a href="newspapers">Newspapers</a>

                            <br>
                            <br>
                            
                            <img src="images/newspapers.jpg" width="300px" height="300px" alt="Scientific Newspapers">
                        </p>
                    </div>

                    <div class="part823">
                        <h2>
                            Conferences 
                        </h2>

                        <p>
                            Check out the Scientific Conferences 

                            <br>
                            <br>

                            <a href="conferences">Conferences</a>

                            <br>
                            <br>
                            
                            <img src="images/conferences.jpg" width="300px" height="300px" alt="Scientific Conferences">
                        </p>
                    </div>

                    <div class="part824">
                        <h2>
                            YouTube Channels  
                        </h2>

                        <p>
                            Check out the Scientific YouTube Channels 

                            <br>
                            <br>

                            <a href="channel">YouTube Channels</a>

                            <br>
                            <br>
                            
                            <img src="images/channels.webp" width="300px" height="300px" alt="YouTube Channels">
                        </p>
                    </div>

                    <div class="part825">
                        <h2>
                            Scientist  
                        </h2>

                        <p>
                            Check out the Scientist  

                            <br>
                            <br>

                            <a href="scientist">Scientist</a>

                            <br>
                            <br>
                            
                            <img src="images/scientist.png" width="300px" height="300px" alt="Scientist">
                        </p>
                    </div>

                    <div class="part826">
                        <h2>
                            Movies  
                        </h2>

                        <p>
                            Check out the Movies, Documentaries and Web Series 

                            <br>
                            <br>

                            <a href="movies">Movies</a>

                            <br>
                            <br>
                            
                            <img src="images/movies.jpg" width="300px" height="300px" alt="Movies">
                        </p>
                    </div>

                    <div class="part827">
                        <h2>
                            Awards   
                        </h2>

                        <p>
                            Check out the Scientific Awards   

                            <br>
                            <br>

                            <a href="awards">Awards</a>

                            <br>
                            <br>
                            
                            <img src="images/awards.jpg" width="300px" height="300px" alt="Awards">
                        </p>
                    </div>

                    <div class="part828">
                        <h2>
                            Observatories   
                        </h2>

                        <p>
                            Check out the Observatories    

                            <br>
                            <br>

                            <a href="observatories">Observatories</a>

                            <br>
                            <br>
                            
                            <img src="images/observatories.jpg" width="300px" height="300px" alt="Observatories">
                        </p>
                    </div>

                    <div class="part820">
                        <h2>
                            Science Exhibition    
                        </h2>

                        <p>
                            Check out the Science Exhibition    

                            <br>
                            <br>

                            <a href="scienceexhibition">Science Exhibition</a>

                            <br>
                            <br>
                            
                            <img src="images/exhibition.jpg" width="300px" height="300px" alt="Science Exhibition">
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <?php require 'footer.php'; ?>
    </body>
</html>
