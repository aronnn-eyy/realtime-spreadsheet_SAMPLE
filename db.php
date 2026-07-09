<?php

$conn = new mysqli("localhost","root","","spreadsheet_db");

if($conn->connect_error){
    die("Connection Failed");
}