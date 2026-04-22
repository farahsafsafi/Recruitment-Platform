<?php
$servname = 'localhost';
 $dbname = 'bureau_emploi';
 $user = 'root';
 $pass = '';
 

//  var_dump($_POST);
          try{
          $dbco = new PDO("mysql:host=$servname;dbname=$dbname", $user, $pass);
          $dbco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

          }
 
          catch(PDOException $e){
          echo "Erreur de connexion : " . $e->getMessage();
          }
        

            $fname = $_POST['fname'];
            $lname = $_POST['lname'];
            $cin = $_POST['cin'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $pseudo= $_POST['pseudo'];
        
            $stmt1= $dbco->prepare("SELECT * FROM `demandeur_cv` WHERE email='$email'");
            $stmt1->execute();
            $rows1 = $stmt1->fetchAll(PDO::FETCH_ASSOC);


            $stmt2= $dbco->prepare("SELECT * FROM `demandeur_cv` WHERE cin='$cin'");
            $stmt2->execute();
            $rows2 = $stmt1->fetchAll(PDO::FETCH_ASSOC);

    if ((count($rows1)!=0) || (count($rows2)!=0)){
        echo "<script>alert('This user already exists, try changing your email or the cin');
        window.location.href = 'Registration_dc.html';
        </script>";
     
     }
          else{
          // Insert data into database
            $stmt = $dbco->prepare("INSERT INTO demandeur_cv(cin,prenom,nom,pseudo,pass_word,email,photo) VALUES (:cin,:fname,:lname,:pseudo,:password,:email,'photo.png')");
            
            $stmt->bindParam(':cin', $cin);
            $stmt->bindParam(':fname', $fname);
            $stmt->bindParam(':lname', $lname);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':pseudo', $pseudo);
            $stmt->bindParam(':password', $password);
          
            if ($stmt->execute()) {
              //  echo "New record created successfully";
                session_start();
                $_SESSION['user'] = $email;
               echo "
                <script>window.location = 'dashuser.html'</script>"; 
             }
             else {
                echo "Error: " . $sql . "<br>" . $pdo->errorInfo()[2];
            }
          }
        
      //  }            