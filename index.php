<!-- 
 TODO provare a stampare qualcosa di "phposo" per controllare se php fuziona davvero, magari php info?
TODO creare una  connessione php al DB usando i dati di connessione del container mysql
docker run --name miodb-mysql -v mysql-data:/var/lib/mysql -e MYSQL_ROOT_PASSWORD=pass -e MYSQL_DATABASE=labo -e MYSQL_USER=user -e MYSQL_PASSWORD=pass -d -p 3306:3306  mysql:latest
-->

<?php
$servername = "host.docker.internal";
$username = "user";
$password = "pass";
$dbname = "labo";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";
?>