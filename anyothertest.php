<html>
    <head>
        <title>Table with database</title>
        <style type="text/css">
        table{
            border-collapse: collapse;
            width: 80%;
            color: #d96459;
            font-family: monospace;
            font-size: 15px;
            text-align: left;
        }

        th {
            background-color: #d96459;
            color: white;
        }

        tr:nth-child(even) {background-color: #f2f2f2;}
        </style>
    </head>
    <body>
    <table align="center">
            <h2 align="center">Any other event details table</h2>
            <tr>
                <th>Name</th>
                <th>email</th>
                <th>contact</th>
                <th>event name</th>
                <th>event date</th>
                <th>message</th>

            </tr>
            <?php
            $conn = mysqli_connect("localhost", "root", "", "eventdatabase");
            if ($conn-> connect_error){
                die("Connection failed...".$con-> connect_error);
            }

            $sql = "SELECT name,email, mobileno,event_name, date, message from contactus4";
            $result = $conn->query($sql);
            
            if ($result->num_rows>0){
                while($row = $result->fetch_assoc()){
                    echo"<tr><td>".$row["name"]."</td><td>".$row["email"]."</td><td>".$row["mobileno"]."</td><td>".$row["event_name"]."</td>
                    <td>".$row["date"]."</td><td>".$row["message"]."</td>
                    </tr>";

                }
                echo"<table>";
            }
            else{
                echo"0 result";
            }

            $conn->close();
             ?>
        </table>
    </body>
</html>