<?php
        
        $Name = filter_input(INPUT_POST, 'Name');
        $Email = filter_input(INPUT_POST, 'Email');
        $Mobileno = filter_input(INPUT_POST, 'Mobileno');
        $event_name = filter_input(INPUT_POST, 'event_name');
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
                $sql = "INSERT INTO contactus4 (Name, Email, Mobileno, event_name, date, message)
                values ('$Name','$Email','$Mobileno','$event_name','$date','$message')";
                if($conn->query($sql)){
                        echo" Registration successfull";
                }
                else{
                        echo"error : ". $sql ."<br>".$conn->error;
                }
                $conn->close();
        }
?>