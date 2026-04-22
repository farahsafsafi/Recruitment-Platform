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
$email=$_SESSION['user'];

$servname = 'localhost';
 $dbname = 'bureau_emploi';
 $user = 'root';
 $pass = '';
 $cin = $_GET['cin'];
 $code_offre_emploi = $_GET['code_offre_emploi'];


 if (isset($_SESSION)) {
  
          try{
          $dbco = new PDO("mysql:host=$servname;dbname=$dbname", $user, $pass);
          $dbco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

          }
 
          catch(PDOException $e){
          echo "Erreur de connexion : " . $e->getMessage();
          }


            $stmt = $dbco->prepare('UPDATE candidature SET etat_candidature = -1 where cin= :cin and code_offre_emploi=:code_offre_emploi ');
            $stmt->bindParam(':cin', $cin);
            $stmt->bindParam(':code_offre_emploi', $code_offre_emploi);
            $stmt->execute();


          //  session_start();
                echo "
                <script>window.location = 'lister_c_offre.php?'</script>"; 

         

            
        }       
    ?>
  </body> 
</html>