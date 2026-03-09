<?php
    #create varialbes with server details on
    $servername="localhost";
    $username="root";
    $password="password";
    # create a new database called cwa2
    $conn=new PDO("mysql:host=$servername",$username,$password);
    $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    $sql="CREATE DATABASE IF NOT EXISTS cwa2";
    $conn->exec($sql);
    echo("database created");

    $sql="USE cwa2";
    $conn->exec($sql);
    #create user table
    $stmt1= $conn->prepare("DROP TABLE IF EXISTS tblusers;
    CREATE TABLE tblusers
    (UserID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Username VARCHAR(20) NOT NULL,
    Surname VARCHAR(20) NOT NULL,
    Forename VARCHAR(20) NOT NULL,
    Password VARCHAR(200) NOT NULL,
    Year INT(2) NOT NULL,
    Balance DECIMAL (15,2) NOT NULL,
    Role TINYINT(1));
    ");
    
    $stmt1->execute();
    echo("tblusers made");
 echo("tblusers made")
    //add in some default data
    $hashedpassword=password_hash("password",PASSWORD_DEFAULT);
    echo($hashedpassword);
    $stmt1= $conn->prepare("INSERT INTO tblusers
    (UserID,Username, Surname, Forename, Password, Year, Balance, Role)
    VALUES
    (NULL,'cunniffe.r','Cunniffe', 'Rob', :Password, 12, 10.50, 1),
    (NULL,'arnold.k','Arnold', 'Kev', :Password, 12, 10.50, 0)
    ");
    
    $stmt1->bindParam(":Password",$hashedpassword);
    
    $stmt1->execute();

?>