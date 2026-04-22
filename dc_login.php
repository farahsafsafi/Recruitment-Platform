<?php
$servname = 'localhost';
 $dbname = 'bureau_emploi';
 $user = 'root';
 $pass = '';

// var_dump($_POST);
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

          $stmt = $dbco->prepare('SELECT * FROM demandeur_cv WHERE email = :email and pass_word= :password ');
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $password);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $row = $stmt->rowCount();
            
            if($row > 0) {
              session_start();
                $_SESSION['user'] = $user['email'];
               echo "
             <script>window.location = 'dashuser.html'</script>";
                
             //   echo " welcome ";
             //   header("location: e-home.html");
                exit;
            } else{
                echo "
                <script>alert('Invalid email or password')
                window.location = 'dc_login.html'</script>
                ";
                exit;
            }

          }