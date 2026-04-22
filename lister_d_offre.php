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

echo '<!-- =============== Navigation ================ -->
 <div class="container">
     <div class="navigation">
         <ul>
             <li>
                 <a href="#" ><img src="logo1.png" class="logo"></a>
             </li>

             <li>
                 <a href="dashemp.html">
                     <span class="icon">
                         <ion-icon name="home-outline"></ion-icon>
                     </span>
                     <span class="title">Dashboard</span>
                 </a>
             </li>
             <li>
             <a href="offre.html">
                 <span class="icon">
                     <ion-icon name="document-text-outline"></ion-icon>
                 </span>
                 <span class="title">Add Job Offer</span>
             </a>
         </li>

         <li>
             <a href="offre_employeur.php">
                 <span class="icon">
                     <ion-icon name="pencil-outline"></ion-icon>
                 </span>
                 <span class="title">Consult Job Offers</span>
             </a>
         </li>


         <li>
             <a href="lister_c_offre.php">
                 <span class="icon">
                     <ion-icon name="pencil-outline"></ion-icon>
                 </span>
                 <span class="title">Consult Submissions</span>
             </a>
         </li>


       
         <li>
             <a href="lister_d_offre.php">
                 <span class="icon">
                     <ion-icon name="pencil-outline"></ion-icon>
                 </span>
                 <span class="title">Consult Job seekers</span>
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
     </div>';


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

 var_dump($_SESSION['user']);

 if (isset($_SESSION)) {
  
          try{
          $dbco = new PDO("mysql:host=$servname;dbname=$dbname", $user, $pass);
          $dbco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

          }
 
          catch(PDOException $e){
          echo "Erreur de connexion : " . $e->getMessage();
          }


          $q = $dbco->prepare('SELECT code_registre_commerce FROM employeur where email= :email');
          $q->bindParam(':email', $email);
          $q->execute();
          $code_r = $q->fetchColumn();


          $q1 = $dbco->prepare('SELECT * from employeur_offre where code_registre_commerce= :code_r ');
          $q1->bindParam(':code_r', $code_r);
          $q1->execute();
          $rows= $q1->fetchAll(PDO::FETCH_ASSOC);

          
          foreach ($rows as $row) {
            $matrix=array();


            $code_o=$row['code_offre_emploi'];    
            $stmt = $dbco->prepare('SELECT * FROM offre_emploi WHERE code_offre_emploi=:code_o ');
            $stmt->bindParam(':code_o', $code_o);
            $stmt->execute();
            $offre = $stmt->fetch(PDO::FETCH_ASSOC);

        //    $offres= $stmt->fetchAll(PDO::FETCH_ASSOC);
          //  foreach ($offres as $offre) {

            echo '
            <div class="details">
            <div class="recentOrders">
                
                <table>
                    <thead>
                        <tr>
                            <td>Job <Title></Title></td>
                            <td>Description</td>
                            <td>Payment</td>
                        </tr>
                    </thead>

                    
            <tbody>';
            
              
          echo '<tr>';
          echo '<td>' . $offre['titre'] . '</td>';
          echo '<td>' . $offre['description'] . '</td>';
          echo '<td>' . $offre['salaire_propose'] . '</td>';
          echo '</tr>';

          
            $nbexp_o=$offre['nombre_annees_experience'];
            $code_d=$offre['code_diplome'];
            $diplome_offre = explode(',', $code_d);

            
            $stmt1 = $dbco->prepare('SELECT code_competence FROM offre_competence where code_offre_emploi= :code_o');
            $stmt1->bindParam(':code_o', $code_o);
            $stmt1->execute();
            $code_c = $stmt1->fetchColumn();
            $competences_offre = explode(',', $code_c);


            $stmt2 = $dbco->prepare('SELECT * FROM demandeur_cv');
            $stmt2->execute();
            $demandeurs= $stmt2->fetchAll(PDO::FETCH_ASSOC);


            $matrix = array();
        
            foreach($demandeurs as $demandeur)
            {   
                $cin= $demandeur['cin'];
                $nbexp = $demandeur['nombre_annees_experience'];
                $stmt3 = $dbco->prepare('SELECT code_competence FROM competence_demandeur where cin = :cin');
                $stmt3->bindParam(':cin',$cin);
                $stmt3->execute();
                $code_cd = $stmt3->fetchColumn();
                $competences_demandeur = explode(',', $code_cd);


                $stmt4 = $dbco->prepare('SELECT code_diplome FROM diplome_demandeur where cin = :cin');
                $stmt4->bindParam(':cin',$cin);
                $stmt4->execute();
                $code_dd = $stmt4->fetchColumn();
                $diplome_demandeur = explode(',', $code_dd);


                $score_demandeur=0;

                foreach ($competences_offre as $value1) {
                    foreach ($competences_demandeur as $value2) {
                        if ($value1 == $value2) {
                            $score_demandeur=$score_demandeur+5;
                            
                        }
                        
                    }
                }

                if($nbexp>=$nbexp_o)
                {
                $score_demandeur=$score_demandeur + $nbexp*2;

                }

                $check=false;
                foreach ($diplome_offre as $value1) {
                    foreach ($diplome_demandeur as $value2) {
                        if ($value1 == $value2) {
                            $check=true;
                        }
                        
                    }
                }


                if($check==false)
                {
                    $score_demandeur=$score_demandeur*0;   
                }
            
        
                  
             if ($score_demandeur != 0) {
              
               


                 /*
                 echo '<tr>';
                 echo '<td>' . $demandeur['cin'] . '</td>';
                 echo '<td>' . $demandeur['nom'] . '</td>';
                 echo '<td>' . $demandeur['email'] . '</td>';
                 echo '<td>' . $demandeur['prenom'] . '</td>';
                 echo '<td>' . $demandeur['numero_telephone'] . '</td>';
                 echo '<td>' . $demandeur['nombre_annees_experience'] . '</td>';
                 echo '<td>' . $score_demandeur . '</td>';               
                 echo '</tr>  ';

                 */


                 $values = array(
                    'cin' =>  $demandeur['cin'],
                    'nom' =>   $demandeur['nom'],
                    'prenom' =>   $demandeur['prenom'],
                    'email' =>  $demandeur['email'],
                    'nbr' =>  $demandeur['numero_telephone'],
                    'nbexp' =>  $nbexp,
                    'score' =>  $score_demandeur
                );
            
                array_push($matrix, $values);

                $scores = array_column($matrix, 'score');
                array_multisort($scores, SORT_DESC, $matrix);

                 echo '      
                 </tbody>';
                 
            
             }

            }

            echo '<table>';
            echo '<thead><tr><th>Cin</th><th>Last name</th><th>Name</th><th>Email</th><th>Phone number</th><th>Years of experience</th><th>Score</th></tr></thead>';
           
             echo '<tbody>';


            foreach ($matrix as $row) {
                echo '<tr>';
                foreach ($row as $cell) {
                    echo '<td>' . $cell . '</td>';
                }
                echo '</tr>'; 
            }

            
            echo '      
        </table>';
          
    
        echo '</tbody>';
        echo '</table>';
 
        echo'
        </div> </div> ';


        }

        echo'
        </div> ';
     /*     
          $scores = array_column($matrix,$matrix['score]);

            array_multisort($scores, SORT_DESC, $matrix);
*/

        }
    



  echo '
  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>'; 
    ?>
  </body> 
</html>