<?php
  $servname = 'localhost';
  $dbname = 'bureau_emploi';
  $user = 'root';
  $pass = '';

  try {
    $dbco = new PDO("mysql:host=$servname;dbname=$dbname", $user, $pass);
    $dbco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Retrieve the code_offre_emploi from the URL
    $code_offre_emploi = $_GET['code_offre_emploi'];

    // Retrieve the user's email and cin from the session
    session_start();
    $email = $_SESSION['user'];
    $cin = $_GET['cin'];

    
    // Insert the information into the candidature table
    $stmt = $dbco->prepare('INSERT INTO candidature VALUES (:cin, :code_offre_emploi,0,NOW())');
    $stmt->bindParam(':cin', $cin);
    $stmt->bindParam(':code_offre_emploi', $code_offre_emploi);
    $stmt->execute();
    echo "
     <script>window.location = 'score_offre.php'</script>"; 
  //  echo"successfully added";
  } catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
  }
?>


