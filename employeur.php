<?php
$servname = 'localhost';
 $dbname = 'bureau_emploi';
 $user = 'root';
 $pass = '';

 //var_dump($_POST);
 if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST)) {
    $mfname = $_POST['mfname'];
    $mlname = $_POST['mlname'];
    $cname = $_POST['cname'];
    $rcode = $_POST['rcode'];
    $passwd = $_POST['password'];
    $pseudo= $_POST['pseudo'];
    $email= $_POST['email'];

  
          try{
          $dbco = new PDO("mysql:host=$servname;dbname=$dbname", $user, $pass);
          $dbco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

          }
 
          catch(PDOException $e){
          echo "Erreur de connexion : " . $e->getMessage();
          }
       
          $mfname = $_POST['mfname'];
          $mlname = $_POST['mlname'];
          $cname = $_POST['cname'];
          $rcode = $_POST['rcode'];
          $passwd = $_POST['password'];
          $pseudo= $_POST['pseudo'];
          $email= $_POST['email'];


          $stmt1= $dbco->prepare("SELECT * FROM `employeur` WHERE email='$email'");
          $stmt1->execute();
          $rows1 = $stmt1->fetchAll(PDO::FETCH_ASSOC);


        if (count($rows1)!=0) {
            echo "<script>alert('This user already exists, try changing your email');
            window.location.href = 'employeur.html';
            </script>";
           

       }
       else{

  
          // Insert data into database
            $stmt = $dbco->prepare("INSERT INTO employeur VALUES (:rcode,:cname,:mlname,:mfname,:pseudo,:passwd,:email)");
            
            $stmt->bindParam(':rcode', $rcode);
            $stmt->bindParam(':mfname', $mfname);
            $stmt->bindParam(':mlname', $mlname);
            $stmt->bindParam(':cname', $cname);
            $stmt->bindParam(':pseudo', $pseudo);
            $stmt->bindParam(':passwd', $passwd);
            $stmt->bindParam(':email', $email);


            if ($stmt->execute()) {
              //  echo "New record created successfully";
                session_start();
                $_SESSION['user'] = $email;
                echo "
                <script>window.location = 'dashemp.html'</script>"; 
            } else {
               echo "Error: " . $sql . "<br>" . $pdo->errorInfo()[2];
            }
        }
        } else {
            echo "no data submitted";
        }
    