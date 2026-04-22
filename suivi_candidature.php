<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styledashuser.css">

    <title>Document</title>
</head>

<body>
<?php
echo '   <!-- =============== Navigation ================ -->
<div class="container">
    <div class="navigation">
        <ul>
            <li>
                <a href="#" ><img src="logo1.png" class="logo"></a>
            </li>

            <li>
                <a href="dashuser.html">
                    <span class="icon">
                        <ion-icon name="home-outline"></ion-icon>
                    </span>
                    <span class="title">Dashboard</span>
                </a>
            </li>

            <li>
                <a href="cv.html">
                    <span class="icon">
                        <ion-icon name="document-text-outline"></ion-icon>
                    </span>
                    <span class="title">Fill Form</span>
                </a>
            </li>

            <li>
                <a href="score_offre.php">
                    <span class="icon">
                        <ion-icon name="megaphone-outline"></ion-icon>
                    </span>
                    <span class="title">Job Opportunities</span>
                </a>
            </li>


            <li>
                <a href="suivi_candidature.php">
                    <span class="icon">
                        <ion-icon name="locate-outline"></ion-icon>
                    </span>
                    <span class="title">Tracking Submissions</span>
                </a>
            </li>

            <li>
                <a href="#">
                    <span class="icon">
                        <ion-icon name="person-outline"></ion-icon>
                    </span>
                    <span class="title">Edit Profile</span>
                </a>
            </li>

            <li>
                <a href="logout.php">
                    <span class="icon">
                        <ion-icon name="log-out-outline"></ion-icon>
                    </span>
                    <span class="title">Sign Out</span>
                </a>
            </li>
        </ul>
    </div>
';


    echo ' 
    <div class="main">
<div class="topbar">
    <div class="toggle">
        <ion-icon name="menu-outline"></ion-icon>
    </div>

    <div class="search">
        <label>
            <input type="text" placeholder="Search here">
            <ion-icon name="search-outline"></ion-icon>
        </label>
    </div>

    <div class="user">
        <img src="pro.jpg" alt="">
    </div>
</div> ';
echo '<div class="details">
<div class="recentOrders">';

echo '
 <table>
 <thead>
      <tr>
        <td><strong> Job</strong></td>
        <td><strong>Description</strong></td>
        <td><strong>Payment</strong></td>
        <td><strong>Date</strong></td>
        <td><strong>State</strong></td>

      </tr>
    </thead>
    <tbody id="table-body"  > ';

 ?>   
 
 <?php


session_start();

$servname = 'localhost';
 $dbname = 'bureau_emploi';
 $user = 'root';
 $pass = '';
 $email = $_SESSION['user'];

 

 //var_dump($_SESSION['user']);

/*
echo '<thead>';
echo '<tr>';
echo '<td>Job</td>';
echo '<td>Payment</td>';
echo '<td>Score</td>';
echo '</tr>';
echo '</thead>';
*/

 if (isset($_SESSION)) {
  
          try{
          $dbco = new PDO("mysql:host=$servname;dbname=$dbname", $user, $pass);
          $dbco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

          }
 
          catch(PDOException $e){
          echo "Erreur de connexion : " . $e->getMessage();
          }


    $stmt = $dbco->prepare('SELECT * FROM demandeur_cv WHERE email = :email ');
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $cin = $user['cin'];


            $stmt1 = $dbco->prepare('SELECT * FROM candidature WHERE cin = :cin ');
            $stmt1->bindParam(':cin', $cin);
            $stmt1->execute();
            $candidatures= $stmt1->fetchAll(PDO::FETCH_ASSOC);
            foreach($candidatures as $candidature)

           {$code_o=$candidature['code_offre_emploi'];

            $stmt2 = $dbco->prepare('SELECT * FROM offre_emploi WHERE code_offre_emploi = :code_o ');
            $stmt2->bindParam(':code_o', $code_o);
            $stmt2->execute();
            $info= $stmt2->fetch(PDO::FETCH_ASSOC);

            $code_o=$candidature['code_offre_emploi'];


echo '<tr>';
echo '<td>' . $info['titre'] . '</td>';
echo '<td>' . $info['description'] . '</td>';
echo '<td>' . $info['salaire_propose'] . '</td>';
echo '<td>' . $candidature['date_candidature']. '</td>';
echo '<td>' . $candidature['etat_candidature']. '</td>';
echo '</tr>';

           }      


           echo '</tbody>';
   echo '</table>';
   echo' </div></div></div>';

   }


   echo '
  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>'; 

 ?>

    </tbody>
  </table>
  </body>
</html>