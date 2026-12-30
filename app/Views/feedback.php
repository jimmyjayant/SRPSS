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

    if(isset($_SESSION['username']))
    {
        $none = 'style="display:none;"';   
    }
    else
    {
        $none = NULL;
    }

    $css = ["css/index.css", "css/headerandnavbar.css", "css/form.css", "css/contactus.css", "css/footer.css"];

    require 'headerandnavbar.php'; 
?>

        <div class="main">
            <h2>Contact Us</h2>

            <form action="/feedback" method="post" target="_self" id="contactusform">
                <div <?= $none; ?>>
                    <div class="row">
                        <div class="col25">
                            <label for="name" >Name</label>
                        </div>
                        <div class="col75">
                            <input type="text" placeholder="Enter Your Name here" id="name" name="name" maxlength="50" required
                            <?php 
                            if(isset($_SESSION['username']))
                            {
                                echo 'value="' . $_SESSION['username'] . " " . $_SESSION['username1'] . '"';
                            }
                            ?>>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col25">
                        <label for="subject">Subject</label>
                    </div>
                    <div class="col75">
                        <input type="text" placeholder="Enter the Subject here" id="subject" name="subject" maxlength="100" required>
                    </div>
                </div>

                <div <?= $none; ?>>
                    <div class="row">
                        <div class="col25">
                            <label for="mobile">Mobile Number</label>
                        </div>
                        <div class="col75">
                            <input type="tel" id="mobile" name="mobile" placeholder="+91-xxxxxxxxxx (Omit +91)" pattern="[0-9]{10}" required <?php 
                            if(isset($_SESSION['username']))
                            {
                                echo 'value="' . $_SESSION['mobno']. '"';
                            }
                            ?>>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col25">
                            <label for="email">Email</label>
                        </div>
                        <div class="col75">
                            <input type="email" placeholder="Enter your email here" id="email" name="email" validate required 
                            <?php 
                            if(isset($_SESSION['username']))
                            {
                                echo 'value="' . $_SESSION['email']. '"';
                            }
                            ?>>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col25">
                        <label for="message">Message</label>
                    </div>
                    <div class="col75">
                        <textarea id="message" name="message" required></textarea>
                    </div>
                </div>
                
                <input type="submit" value="Submit" name="feedback_submit">
                <input type="reset" value="Reset">
            </form>
        </div>

        <?php require 'footer.php'; ?>
    </body>
</html>
