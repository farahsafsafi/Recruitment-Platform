<?php
session_start();

$servname = 'localhost';
 $dbname = 'bureau_emploi';
 $user = 'root';
 $pass = '';

 //var_dump($_POST);
 if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST)) {
  
          try{
          $dbco = new PDO("mysql:host=$servname;dbname=$dbname", $user, $pass);
          $dbco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

          }
 
          catch(PDOException $e){
          echo "Erreur de connexion : " . $e->getMessage();
          }

          $email = $_POST['email'];
          $password = $_POST['password'];

          $stmt = $dbco->prepare('SELECT * FROM employeur WHERE email = :email and pass_word= :password ');
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $password);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $row = $stmt->rowCount();
            
            if($row > 0) {
                $_SESSION['user'] = $user['email'];
                $_SESSION['code_registre']=$user['code_registre_commerce'];

                echo "
                <script>window.location = 'dashemp.html'</script>";
                /*
               echo "
             <script>window.location = 'offre.html'</script>";*/
                
             //   echo " welcome ";
             //   header("location: e-home.html");
                exit;
            } else{
                echo "
                <script>alert('Invalid email or password')
                window.location = 'e_login.html'</script>
                ";
                exit;
            }

          }