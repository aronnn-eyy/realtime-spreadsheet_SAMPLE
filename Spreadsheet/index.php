<?php include "db.php"; ?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Realtime Spreadsheet</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<h2>PM Status Monitoring</h2>

<button onclick="location.reload()">Refresh</button>

<table id="sheet">

<thead>

<tr>

<th>ID</th>
<th>Company</th>
<th>Branch</th>
<th>Version</th>
<th>Contact</th>
<th>Number</th>
<th>Start PM</th>
<th>Next PM</th>
<th>Amount</th>
<th>Quote</th>
<th>RS Closed</th>
<th>License Exp.</th>

</tr>

</thead>

<tbody id="tbody">

</tbody>

</table>

<script src="script.js"></script>

</body>

</html>