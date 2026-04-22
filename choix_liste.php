<?php
session_start();

 $code_offre_emploi = $_GET['code_offre_emploi'];
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
  <h1>Job Offer Candidates</h1>

  <p>Choose which list you would like to view:</p>

  <div>
    <button onclick="location.href='potential_employees.php'">Potential Employees</button>
    <button onclick="location.href='candidat_offre.php'">Job Offer Candidates</button>
  </div>

</body>
</html>
