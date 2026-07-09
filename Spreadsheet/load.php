<?php

include "db.php";

$sql="SELECT * FROM pm_data ORDER BY id";

$result=$conn->query($sql);

while($row=$result->fetch_assoc())
{

echo "<tr>";

echo "<td>".$row['id']."</td>";

echo "<td contenteditable='true'
data-id='".$row['id']."'
data-column='company_name'>".$row['company_name']."</td>";

echo "<td contenteditable='true'
data-id='".$row['id']."'
data-column='branch_store'>".$row['branch_store']."</td>";

echo "<td contenteditable='true'
data-id='".$row['id']."'
data-column='version'>".$row['version']."</td>";

echo "<td contenteditable='true'
data-id='".$row['id']."'
data-column='contact_person'>".$row['contact_person']."</td>";

echo "<td contenteditable='true'
data-id='".$row['id']."'
data-column='contact'>".$row['contact']."</td>";

echo "<td contenteditable='true'
data-id='".$row['id']."'
data-column='start_pm_date'>".$row['start_pm_date']."</td>";

echo "<td contenteditable='true'
data-id='".$row['id']."'
data-column='next_pm_date'>".$row['next_pm_date']."</td>";

echo "<td contenteditable='true'
data-id='".$row['id']."'
data-column='amount'>".$row['amount']."</td>";

echo "<td contenteditable='true'
data-id='".$row['id']."'
data-column='quote'>".$row['quote']."</td>";

echo "<td contenteditable='true'
data-id='".$row['id']."'
data-column='rs_closed'>".$row['rs_closed']."</td>";

echo "<td contenteditable='true'
data-id='".$row['id']."'
data-column='canada_exp_date'>".$row['canada_exp_date']."</td>";

echo "</tr>";

}