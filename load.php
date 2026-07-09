<?php
include "db.php";

$data=[];

$result=$conn->query("SELECT * FROM sheet");

while($row=$result->fetch_assoc()){

    $data[$row['row_no']][$row['col_no']]=$row['cell_value'];

}

echo json_encode($data);