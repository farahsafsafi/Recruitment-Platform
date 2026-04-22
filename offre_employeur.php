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

 echo '
 
 <div class="details">
 <div class="recentOrders">
 <table>
 <thead>
      <tr>
        <td><strong> Job Title</strong></td>
        <td><strong>Description</strong></td>
        <td><strong>Payment</strong></td>
        <td><strong> Delete </strong></td>

    

      </tr>
    </thead>
    <tbody id="table-body"  >';


session_start();

$servname = 'localhost';
 $dbname = 'bureau_emploi';
 $user = 'root';
 $pass = '';
 $email = $_SESSION['user'];

 //var_dump($_SESSION['user']);


 if (isset($_SESSION)) {
  
          try{
          $dbco = new PDO("mysql:host=$servname;dbname=$dbname", $user, $pass);
          $dbco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

          }
 
          catch(PDOException $e){
          echo "Erreur de connexion : " . $e->getMessage();
          }


            $stmt = $dbco->prepare('SELECT * FROM employeur WHERE email = :email ');
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
     //       var_dump($user);
            $code_r=$user['code_registre_commerce'];



            $stmt1 = $dbco->prepare('SELECT code_offre_emploi FROM employeur_offre WHERE code_registre_commerce= :code_r ');
            $stmt1->bindParam(':code_r', $code_r);
            $stmt1->execute();
            $rows= $stmt1->fetchAll(PDO::FETCH_ASSOC);
   //         var_dump($rows);
           
            
            foreach ($rows as $row) {

            $code_o=$row['code_offre_emploi'];    
            $stmt3 = $dbco->prepare('SELECT * FROM offre_emploi WHERE code_offre_emploi=:code_o ');
            $stmt3->bindParam(':code_o', $code_o);
            $stmt3->execute();
            $offres= $stmt3->fetchAll(PDO::FETCH_ASSOC);
               
            foreach ($offres as $offre) {
           
              echo '<tr>';
              echo '<td>' . $offre['titre'] . '</td>';
              echo '<td>' . $offre['description'] . '</td>';
              echo '<td>' . $offre['salaire_propose'] . '</td>';
              echo '<td><a href="delete_offer.php?code_offre_emploi=' . $row['code_offre_emploi'] .'">Delete</a></td>';
              echo '</tr>';

              




        }
   
  }

  echo '</tbody>';
  echo '</table>';

  echo'
  </div> </div> ';

}

echo '
  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>'; 
 ?>

    </tbody>
  </table>
  </body>
</html>