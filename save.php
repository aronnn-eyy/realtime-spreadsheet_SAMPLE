<?php

include "db.php";

$row=$_POST['row'];
$col=$_POST['col'];
$value=$_POST['value'];

$stmt=$conn->prepare("UPDATE sheet SET cell_value=? WHERE row_no=? AND col_no=?");

$stmt->bind_param("sii",$value,$row,$col);

$stmt->execute();

echo "saved";