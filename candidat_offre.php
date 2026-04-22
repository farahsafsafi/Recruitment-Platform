<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="jobofferlist.css">

    <title>Document</title>
</head>

<body>

 <table>
    <h1> Candidates </h1>
 <thead>
      <tr>
        <td><strong> Name </strong></td>
        <td><strong>Last Name</strong></td>
        <td><strong>Applying date</strong></td>
        <td><strong>Phone number</strong></td>
        <td><strong>Email</strong></td>
        <td><strong>Years of experience</strong></td>
        <td><strong>Approval</strong></td>

      </tr>
    </thead>
    <tbody id="table-body"  >
 
 <?php


session_start();

$servname = 'localhost';
 $dbname = 'bureau_emploi';
 $user = 'root';
 $pass = '';
 $email = $_SESSION['user'];

 var_dump($_SESSION['user']);
 $code_offre_emploi = $_GET['code_offre_emploi'];


 if (isset($_SESSION)) {
  
          try{
          $dbco = new PDO("mysql:host=$servname;dbname=$dbname", $user, $pass);
          $dbco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

          }
 
          catch(PDOException $e){
          echo "Erreur de connexion : " . $e->getMessage();
          }


            $stmt = $dbco->prepare('SELECT * FROM candidature WHERE code_offre_emploi=:code_offre_emploi  ');
            $stmt->bindParam(':code_offre_emploi ', $code_offre_emploi );
            $stmt->execute();
            $rows= $stmt->fetchAll(PDO::FETCH_ASSOC);


            /*
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            var_dump($user);
            $code_r=$user['code_registre_commerce'];



            $stmt1 = $dbco->prepare('SELECT code_offre_emploi FROM employeur_offre WHERE code_registre_commerce= :code_r ');
            $stmt1->bindParam(':code_r', $code_r);
            $stmt1->execute();
            $rows= $stmt1->fetchAll(PDO::FETCH_ASSOC);
            var_dump($rows);
           
            */
            foreach ($rows as $row) {

            $cin=$row['cin'];    
            $stmt1 = $dbco->prepare('SELECT * FROM demandeur_cv WHERE cin=:cin ');
            $stmt1->bindParam(':cin', $cin);
            $stmt1->execute();
            $demandeur= $stmt1->fetch(PDO::FETCH_ASSOC);
               
          
           
              echo '<tr>';
              echo '<td>' . $demandeur['prenom'] . '</td>';
              echo '<td>' . $demandeur['nom'] . '</td>';
              echo '<td>' . $row['date_candidature'] . '</td>';
              echo '<td>' . $demandeur['numero_telephone'] . '</td>';
              echo '<td>' . $demandeur['email'] . '</td>';
              echo '<td>' . $demandeur['nombres_annees_experiences'] . '</td>';
              echo '<td><a href="choix_liste.html?cin=' . $row['cin'] .'">Yes</a>
              <a href="choix_liste.html?cin=' . $row['cin'] .'">No</a>
              </td>';
              echo '</tr>';


            



        }
   
  }
 ?>

    </tbody>
  </table>
  </body>
</html>