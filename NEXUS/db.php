<?php
$theserver = 'localhost';
$theuser = 'student';
$thepassword = 'student123';
$thedatabase = 'nexus';
$port = 3307;

$con = mysqli_connect($theserver, $theuser, $thepassword, $thedatabase, $port)
    or die('Nuk lidhem dot me serverin');