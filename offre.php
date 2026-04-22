<?php
session_start();

$servname = 'localhost';
 $dbname = 'bureau_emploi';
 $user = 'root';
 $pass = '';
 

 // var_dump($_POST);
          try{
          $dbco = new PDO("mysql:host=$servname;dbname=$dbname", $user, $pass);
          $dbco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

          }
 
          catch(PDOException $e){
          echo "Erreur de connexion : " . $e->getMessage();
          }
        
          $title = $_POST['title'];
          $description = $_POST['description'];
          $competences = implode(',', $_POST['competences']);
          $diplomas = implode(',', $_POST['diplomas']);
          $nbexp = $_POST['nbexp'];
          $salary = $_POST['salary'];


          // Insert data into database
            $stmt = $dbco->prepare("INSERT INTO offre_emploi(titre,description,code_diplome,nombre_annees_experience,salaire_propose) VALUES (:title,:description,:diplomas,:nbexp,:salary)");
           
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':diplomas', $diplomas);
            $stmt->bindParam(':nbexp', $nbexp);
            $stmt->bindParam(':salary', $salary);

            if ($stmt->execute()) {
            //    echo "New record created successfully";
            } else {
                echo "Error: " . $sql . "<br>" . $pdo->errorInfo()[2];
            }
             
            $stmt1 = $dbco->prepare("SELECT code_offre_emploi from offre_emploi where description= :description");
            $stmt1->bindParam(':description', $description);
            $stmt1->execute();
            $code = $stmt1->fetchColumn();

            if ($stmt1->execute()) {
           //   echo "code offre got successfully";
          } else {
            
             echo "Error: " . $sql . "<br>" . $pdo->errorInfo()[2];
          }


            $stmt2 = $dbco->prepare("INSERT INTO offre_competence VALUES (:code,:competences)");            
            $stmt2->bindParam(':code', $code);
            $stmt2->bindParam(':competences', $competences);
            
            
            if ($stmt2->execute()) {
           //     echo "New record created successfully";
               
            } else {
                echo "Error: " . $sql . "<br>" . $pdo->errorInfo()[2];
            }

            $stmt3 = $dbco->prepare("INSERT INTO employeur_offre VALUES (:code_r,:code_offre)");           
            $stmt3->bindParam(':code_r', $_SESSION['code_registre']);
            $stmt3->bindParam(':code_offre', $code);
          
            
            if ($stmt3->execute()) {
                
                echo "
                <script>successfully added</script>
                <script>window.location = 'dashemp.html'</script>"; 
               
            } else {
                echo "Error: " . $sql . "<br>" . $pdo->errorInfo()[2];
            }




