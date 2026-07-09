<?php

include "db.php";

$id=$_POST['id'];
$column=$_POST['column'];
$value=$_POST['value'];

$allowed=[
'company_name',
'branch_store',
'version',
'contact_person',
'contact',
'start_pm_date',
'next_pm_date',
'amount',
'quote',
'rs_closed',
'canada_exp_date'
];

if(!in_array($column,$allowed)){
    exit;
}

$sql="UPDATE pm_data SET $column=? WHERE id=?";

$stmt=$conn->prepare($sql);

$stmt->bind_param("si",$value,$id);

$stmt->execute();

echo "saved";