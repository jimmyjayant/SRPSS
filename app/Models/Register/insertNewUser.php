<?php

if(($_SERVER["REQUEST_METHOD"] == "POST") && (isset($_POST["register_submit"]))) 
    {
        if(isset($_SESSION['csrf_token'], $_POST['csrf_token']) && ($_SESSION['csrf_token'] === $_POST['csrf_token']))
        {
            require_once dirname(__DIR__, 2). '/Helpers/testInput.php';

            $firstname = testInput($_POST['firstname']);
            $lastname = testInput($_POST['lastname']);
            $gender = testInput($_POST['gender']);
            $date = testInput($_POST['date']);
            $address = testInput($_POST['address']);
            $mobile = testInput($_POST['mobile']);
            $email = testInput($_POST['email']);
            $category = testInput($_POST['category']);
            $twitter = testInput($_POST['twitter']);
            $facebook = testInput($_POST['facebook']);
            $linkedin = testInput($_POST['linkedin']);
            $user_password = testInput($_POST['password']);
        
            if(strlen($user_password) < 5)
            {
                $_SESSION['error'] = "Minimum Length of Password is 5 and Maximum is 30.";
                header("Location: register");
            }

            // converting the entered password into a password hash
            $hashedpassword = password_hash($user_password, PASSWORD_DEFAULT);

            // Connect to 'srpss' database and input necessary form information to 'researchers' table using MySQLi Object-Oriented method:- 

            try
            {
                if(!file_exists(dirname(__DIR__, 2) . '/Database/srpss_database_connection.php'))
                {
                    throw new Exception('srpss_database_connection.php is missing!');
                }
                else
                {
                    require_once dirname(__DIR__, 2) . '/Database/srpss_database_connection.php';
                    if(isset($error))
                    {
                        echo "<script>alert('{$error}');</script>";
                    }
                    else
                    {
                        $sql = "INSERT IGNORE INTO researchers (firstname, lastname, gender, dob, addr, contact, email, researchcategory, twitter, facebook, linkedin, pass)
                        VALUES ('$firstname', '$lastname', '$gender', '$date', '$address', '$mobile', '$email', '$category', '$twitter', '$facebook', '$linkedin', '$hashedpassword')";

                        // Perform query
                        $result = $conn->query($sql);

                        if($result === TRUE) 
                        {
                            // Close the connection
                            $conn->close();
                            // Destroy the variable
                            unset($_SESSION['csrf_token']);
                            // Redirect to login.php webpage
                            header("Location: login", true, 301);
                            exit();
                        }
                        else 
                        {
                            // Close the connection
                            $conn->close();
                            $_SESSION['error'] = "Please enter UNIQUE registration details.";
                        }
                    }
                }
            }
            catch(Exception $e)
            {
                echo "<script>alert('{$e->getMessage()}');</script>";
            }
        }
        else
        {
            echo "<script>alert('Your session has expired. Please refresh the page and try again.');</script>";
        }
    }
?>
