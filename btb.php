<?php
        
        $Name = filter_input(INPUT_POST, 'Name');
        $Email = filter_input(INPUT_POST, 'Email');
        $Mobileno = filter_input(INPUT_POST, 'Mobileno');
        $date = filter_input(INPUT_POST, 'date');
        $message = filter_input(INPUT_POST, 'message');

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
                $sql = "INSERT INTO contactus2 (Name, Email, Mobileno, date, message)
                values ('$Name','$Email','$Mobileno','$date','$message')";
                if($conn->query($sql)){
                        echo" Registration successfull";
                }
                else{
                        echo"error : ". $sql ."<br>".$conn->error;
                }
                $conn->close();
        }
?>