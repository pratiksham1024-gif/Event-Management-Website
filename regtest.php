<html>
    <head>
        <title>Table with database</title>
        <style type="text/css">
        table{
            border-collapse: collapse;
            width: 70%;
            color: #d96459;
            font-family: monospace;
            font-size: 25px;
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
            <h2 align="center">Registration table</h2>
            <tr>
                <th>username</th>
                <th>email</th>
                <th>password</th>
            </tr>
            <?php
            $conn = mysqli_connect("localhost", "root", "", "eventdatabase");
            if ($conn-> connect_error){
                die("Connection failed...".$con-> connect_error);
            }
            $sql = "SELECT username,email,password from registration";
            $result = $conn->query($sql);
            if ($result->num_rows>0){
                while($row = $result->fetch_assoc()){
                    echo"<tr><td>".$row["username"]."</td><td>".$row["email"]."</td><td>".$row["password"]."</td></tr>";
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