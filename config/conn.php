 <?php

$host = 'localhost:3307';
$username = 'root';
$password = '';
$dbname = 'blog_system';
$port = 3307;


$conn = mysqli_connect($host, $username, $password, $dbname);
if (!$conn){
    die('connection failed:'. mysqli_connect_error());}
