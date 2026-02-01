<?php
        
        $username = filter_input(INPUT_POST, 'username');
        $email = filter_input(INPUT_POST, 'email');
        $password = filter_input(INPUT_POST, 'password');

        $host = "localhost";
        $dbusername = "root";
        $dbpassword = "";
        $dbname = "eventdatabase";
        $conn = new mysqli ($host, $dbusername, $dbpassword, $dbname);
        if (mysqli_connect_error()){
                die('connect Error('.mysqli_connect_error() .')'
                .mysqli_connect_error());
        }
        else{
                $sql = "INSERT INTO registration (username, email, password)
                values ('$username','$email','$password')";
                if($conn->query($sql)){
                        echo" Registration successfull";
                }
                else{
                        echo"error : ". $sql ."<br>".$conn->error;
                }
                $conn->close();
        }
?>