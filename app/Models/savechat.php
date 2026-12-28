<?php
  if($_SERVER['REQUEST_METHOD'] == "POST")
  {
    function testInput($data) {
      $data = trim($data);
      $data = stripslashes($data);
      $data = htmlspecialchars($data);
      return $data;
    }

    $chatmsg = testInput($_POST['chatmsg']);
    $currentuser = $_SESSION['username'];
    
    // Create connection using MySQLi Object-Oriented

    try
    {
      if(!file_exists(dirname(__DIR__, 2) . '/Database/srpss_database_connection.php'))
      {
        throw new Exception("srpss_database_connection.php is missing.");
      }
      else
      {
        require dirname(__DIR__, 2) . '/Database/srpss_database_connection.php';
        if(isset($error))
        {
            echo "<script>alert($error);</script>";
            //exit();
        }
        else
        {
          $sql = "INSERT INTO chat (username, chatmsg) 
          VALUES ('$currentuser','$chatmsg')";

          // Perform query
          $result = $conn->query($sql);

          if($result === FALSE) 
          {
              echo "Message Storage Failed!";
          }
          else
          {
              echo "Message Stored Successfully.";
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
