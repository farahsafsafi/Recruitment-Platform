<?php
session_start();
$email1=$_SESSION['user'];
$servname = 'localhost';
 $dbname = 'bureau_emploi';
 $user = 'root';
 $pass = '';

 var_dump($_POST);
 if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST)) {
  
          try{
          $dbco = new PDO("mysql:host=$servname;dbname=$dbname", $user, $pass);
          $dbco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

          }
 
          catch(PDOException $e){
          echo "Erreur de connexion : " . $e->getMessage();
          }


          $fname = $_POST['fname'];
          $lname = $_POST['lname'];
          $birthdate = $_POST['birthdate'];
          $email = $_POST['email'];
          $address = $_POST['Address'];
          $number = $_POST['number'];
          $civilState = $_POST['CivilState'];
          $competences = implode(',', $_POST['competences']);
          $diplomas = implode(',', $_POST['diplomas']);
          $university = $_POST['university'];
          $nbexp = $_POST['nbexp'];

          // Get image file
          $image = $_FILES['image']['name'];
          $tmp_image = $_FILES['image']['tmp_name'];
          $image_type = $_FILES['image']['type'];


          


       if($email==$email1)
       {
          $stmt = $dbco->prepare("UPDATE demandeur_cv SET date_naissance = :birthdate, adresse = :address, numero_telephone = :number, etat_civil = :civilState, code_universite = :university, nombre_annees_experience = :nbexp, photo = :image where email=:email");
          $stmt->bindParam(':birthdate', $birthdate);
          $stmt->bindParam(':email', $email);
          $stmt->bindParam(':address', $address);
          $stmt->bindParam(':number', $number);
          $stmt->bindParam(':civilState', $civilState);
          $stmt->bindParam(':university', $university);
          $stmt->bindParam(':nbexp', $nbexp);
          $stmt->bindParam(':image', $image);

     //     $stmt->execute();

            if ($stmt->execute()) {
         //       echo "CV created successfully";
            } else {
              
               echo "Error: " . $sql . "<br>" . $pdo->errorInfo()[2];
            }
            
            $stmt2 = $dbco->prepare("SELECT cin from demandeur_cv where email=:email");
            $stmt2->bindParam(':email', $email);
            $stmt2->execute();
            $cin = $stmt2->fetchColumn();

            if ($stmt2->execute()) {
        //      echo "cin got successfully";
          } else {
            
             echo "Error: " . $sql . "<br>" . $pdo->errorInfo()[2];
          }
          
            $stmt3 = $dbco->prepare("INSERT INTO competence_demandeur VALUES (:cin,:competences) ");
            $stmt3->bindParam(':cin', $cin);
            $stmt3->bindParam(':competences', $competences);
  
        //    $stmt3->execute();


            if ($stmt3->execute()) {
        //      echo "Competence inserted successfully";
          } else {
            
             echo "Error: " . $sql . "<br>" . $pdo->errorInfo()[2];
          }


          $stmt4 = $dbco->prepare("INSERT INTO diplome_demandeur VALUES (:cin,:diplomas) ");
            $stmt4->bindParam(':cin', $cin);
            $stmt4->bindParam(':diplomas', $diplomas);
  
        //    $stmt3->execute();


            if ($stmt4->execute()) {
              echo "Diplomas inserted successfully";
          } else {
            
             echo "Error: " . $sql . "<br>" . $pdo->errorInfo()[2];
          }


          echo '<script>alert("CV succefully created")</script>';
          echo "
          <script>window.location = 'dashuser.html'</script>";


        } else {
          echo '<script>alert("Your email doesn t match the email that you registered with, please verify your informations")</script>';
          echo "
          <script>window.location = 'cv.html'</script>";

        }
           } else {
            echo "no data submitted";
        }