<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Document</title>
</head>
<body>
 <?php

session_start();

$servname = 'localhost';
 $dbname = 'bureau_emploi';
 $user = 'root';
 $pass = '';
 $code_offre_emploi = $_GET['code_offre_emploi'];
 //$email2 = $_GET['email'];

 if (isset($_SESSION)) {
  
          try{
          $dbco = new PDO("mysql:host=$servname;dbname=$dbname", $user, $pass);
          $dbco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

          }
 
          catch(PDOException $e){
          echo "Erreur de connexion : " . $e->getMessage();
          }


           $stmt1 = $dbco->prepare('DELETE FROM offre_emploi where code_offre_emploi=:code_offre_emploi ');
            $stmt1->bindParam(':code_offre_emploi', $code_offre_emploi);
            $stmt1->execute();

            $stmt2 = $dbco->prepare('DELETE FROM employeur_offre where code_offre_emploi=:code_offre_emploi ');
            $stmt2->bindParam(':code_offre_emploi', $code_offre_emploi);
            $stmt2->execute();

           
            $stmt3 = $dbco->prepare('DELETE FROM candidature where code_offre_emploi=:code_offre_emploi ');
            $stmt3->bindParam(':code_offre_emploi', $code_offre_emploi);

            $stmt3->execute();

           
                echo "
                <script>window.location = 'offre_employeur.php'</script>"; 


            
        }       
    ?>
  </body> 
</html>