<?php
    //create connection
    $conn = mysqli_connect('localhost', 'ccombier', 'Clemdu64990', 'bdprojetintegrateur');

    //check connection
    if(mysqli_connect_errno()){
    //Reporting an if connection failed with the specific problem
        echo'Failed to connect' .mysqli_connect_errno();
    }

    $conn->set_charset("utf8");
?>