<?php
$user='admin'; $pass='oblivion123';
if(!isset($_SERVER['PHP_AUTH_USER']) || $_SERVER['PHP_AUTH_USER']!=$user || $_SERVER['PHP_AUTH_PW']!=$pass){
header('WWW-Authenticate: Basic realm="Admin"'); header('HTTP/1.0 401 Unauthorized'); exit;
}
if(file_exists('logs.txt')) echo "<pre>".htmlspecialchars(file_get_contents('logs.txt'))."</pre>";
else echo "Belum ada data.";
?>