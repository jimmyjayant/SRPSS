<?php
    if(($_SERVER["REQUEST_METHOD"] == "POST") && (isset($_POST["feedback_submit"]))) 
    {
        require_once dirname(__DIR__, 2) . '/Helpers/testInput.php';

        $name = testInput($_POST['name']);
        $subject = testInput($_POST['subject']);
        $mobile = testInput($_POST['mobile']);
        $email = testInput($_POST['email']);
        $message = testInput($_POST['message']);    

        // Connect to 'srpss' database and input necessary form information to 'feedback' table using MySQLi Object-Oriented method:- 
        try
        {
            if(!file_exists(dirname(__DIR__, 2) . '/Database/srpss_database_connection.php'))
            {
                throw new Exception('srpss_database_connection.php is missing.');
            }
            else
            {
                require_once dirname(__DIR__, 2) . '/Database/srpss_database_connection.php';
                if(isset($error))
                {
                    echo "<script>alert($error);</script>";
                    //exit();
                }
                else
                {
                    // sql to insert form data before checking if records already exists
                    $sql = "INSERT INTO feedback (fname, topic, contact, email, mess)
                    VALUES ('$name', '$subject', '$mobile', '$email', '$message')";


                    // Perform query
                    $result = $conn->query($sql);

                    if($result === TRUE) {
                        echo "<p style='color:green;'>Your feedback has been submitted.</p>";
                    }
                    else {
                        echo "<p style='color:red;'>Please enter UNIQUE feedback.</p>";
                    }

                    // Close the connection
                    $conn->close();
                }
            }
        }
        catch(Exception $e)
        {
            echo "<script>alert('{$e->getMessage()}');</script>";
        }
    }
?>
