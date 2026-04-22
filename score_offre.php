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




session_start();

$servname = 'localhost';
 $dbname = 'bureau_emploi';
 $user = 'root';
 $pass = '';
 $email = $_SESSION['user'];



 //var_dump($_SESSION['user']);
echo '
 <div class="details">
<div class="recentOrders">';
echo '<table>';
echo '<thead>';
echo '<tr>';
echo '<td>Job</td>';
echo '<td>Payment</td>';
echo '<td>Company</td>';
echo '<td>Score</td>';
echo '<td>Apply</td>';
echo '</tr>';
echo '</thead>';
echo '<tbody>';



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
            //$code_d = $user['code_diplome'];
            $cin = $user['cin'];

            if($user['code_universite']!=0)
            {   $matrix=array();


      //      $diplome_demandeur = explode(',', $code_d);

       //     var_dump($diplome_demandeur);
      //    echo " $cin ";
          
            $stmt4 = $dbco->prepare('SELECT * FROM diplome_demandeur WHERE cin = :cin ');
            $stmt4->bindParam(':cin', $cin);
            $stmt4->execute();
            $user = $stmt4->fetch(PDO::FETCH_ASSOC);

            $code_d = $user['code_diplome'];
            $diplome_demandeur = explode(',', $code_d);
     //       var_dump($diplome_demandeur);
            
        

            $stmt1 = $dbco->prepare('SELECT code_competence FROM competence_demandeur WHERE cin = :cin ');
            $stmt1->bindParam(':cin', $cin);
            $stmt1->execute();
            $code_c = $stmt1->fetchColumn();
        
            $competences_demandeur = explode(',', $code_c);
   //         var_dump($competences_demandeur);


        
            $stmt2 = $dbco->prepare('SELECT * FROM offre_emploi ');
            $stmt2->execute();
            $rows= $stmt2->fetchAll(PDO::FETCH_ASSOC);
      //      var_dump($rows);


            $company = "";

            foreach ($rows as $row) {
              $salary = $row['salaire_propose'];
              $nbexp = $row['nombre_annees_experience'];
              $code_o = $row['code_offre_emploi'];
              $code_d = $row['code_diplome'];
              $diplome_demande = explode(',', $code_d);



              $q1 = $dbco->prepare('SELECT code_registre_commerce FROM employeur_offre where code_offre_emploi= :code_o ');
              $q1->bindParam(':code_o', $code_o);
              $q1->execute();
              $code_r = $q1->fetchColumn();
              

              $q2 = $dbco->prepare('SELECT nom_entreprise from employeur where code_registre_commerce=:code_r ');
              $q2->bindParam(':code_r', $code_r);
              $q2->execute();
              $company = $q2->fetchColumn();
 
       //       echo" $company";


 
            $stmt3 = $dbco->prepare('SELECT code_competence FROM offre_competence WHERE code_offre_emploi = :code_o ');
            $stmt3->bindParam(':code_o', $code_o);
            $stmt3->execute();
            $compt = $stmt3->fetchColumn();
            $competences_demande = explode(',', $compt);

            


$score_offre=0;

foreach ($competences_demandeur as $value1) {
    foreach ($competences_demande as $value2) {
        if ($value1 == $value2) {
            $score_offre=$score_offre+5;
            
          }
        
    }
}

$score_offre=$score_offre+$salary/100;


$check=false;
foreach ($diplome_demandeur as $value1) {
    foreach ($diplome_demande as $value2) {
        if ($value1 == $value2) {
            $check=true;
        }
        
    }
}


if($check==false)
{
    $score_offre=$score_offre*0;   
}


if ($score_offre != 0) {
    $values = array(
        'titre' =>  $row['titre'],
        'salaire' =>  $row['salaire_propose'],
        'company' =>   $company,      
        'score' =>  $score_offre,
        'apply' =>'<a href="candidater.php?code_offre_emploi=' . $row['code_offre_emploi'] . '&cin=' . $cin .'">Submit</a>'
       
    );

    array_push($matrix, $values);

        
/*
echo '<tr>';
echo '<td>' . $row['titre'] . '</td>';
echo '<td>' . $row['salaire_propose'] . '</td>';
echo '<td>' . $company. '</td>';
echo '<td>' . $score_offre . '</td>';
echo '<td><a href="candidater.php?code_offre_emploi=' . $row['code_offre_emploi'] . '&cin=' . $cin .'">Submit</a></td>';
echo '</tr>'; 
*/


}

}

   $scores = array_column($matrix, 'score');
   array_multisort($scores, SORT_DESC, $matrix); 

//var_dump($matrix);


foreach ($matrix as $line) {
    echo '<tr>';
    foreach ($line as $col_index => $cell) {
        if ($col_index <= 4) {
            echo '<td>' . $cell . '</td>';
        }

    }
        foreach ($line as $index => $cell) {
            // Print the last column for each row
            if ($index == 5) {
                echo '<td>'. $cell. '</td>';
            }
        }
        echo '</tr>';

}
}

  }
  else{
    echo '<script>alert("Please fill your cv before !")</script>';
    echo "
    <script>window.location = 'dashuser.html'</script>";

  }
  echo '</tbody>';
  echo '</table>';
  echo' </div></div></div>';

 // }

  echo '
  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>'; 
 ?>

    </tbody>
  </table>
  </body>
</html>