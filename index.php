<!DOCTYPE html>
<html>

<head>

<title>Realtime Spreadsheet</title>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<style>

table{

border-collapse:collapse;

}

td,th{

border:1px solid #ccc;

padding:0;

}

input{

width:120px;

height:35px;

border:none;

padding:5px;

}

input:focus{

outline:none;

background:#ffffcc;

}

</style>

</head>

<body>

<h2>Realtime Spreadsheet</h2>

<table id="sheet">

<thead>

<tr>

<th></th>

<th>A</th>

<th>B</th>

<th>C</th>

<th>D</th>

<th>E</th>

</tr>

</thead>

<tbody>

<?php

for($r=1;$r<=10;$r++){

echo "<tr>";

echo "<th>$r</th>";

for($c=1;$c<=5;$c++){

echo "<td>";

echo "<input class='cell' data-row='$r' data-col='$c'>";

echo "</td>";

}

echo "</tr>";

}

?>

</tbody>

</table>

<script>

function loadSheet(){

$.get("load.php",function(data){

let sheet=JSON.parse(data);

$(".cell").each(function(){

let row=$(this).data("row");

let col=$(this).data("col");

let value="";

if(sheet[row] && sheet[row][col]){

value=sheet[row][col];

}

if($(this).is(":focus")==false){

$(this).val(value);

}

});

});

}

loadSheet();

setInterval(loadSheet,2000);

$(document).on("keyup",".cell",function(){

let row=$(this).data("row");

let col=$(this).data("col");

let value=$(this).val();

$.post("save.php",{

row:row,

col:col,

value:value

});

});

</script>

</body>

</html>