<?php
session_start()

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

$email = $_SESSION['user'];



            $stmt = $dbco->prepare('SELECT cin FROM demandeur_cv WHERE email = :email ');
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $cin = $stmt->fetchColumn();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $code_d = $user['code_diplome'];
            $diplome_demandeur = explode(',', $code_d);



            $stmt1 = $dbco->prepare('SELECT code_competence FROM competence_demandeur WHERE cin = :cin ');
            $stmt1->bindParam(':cin', $cin);
            $stmt1->execute();
            $code_c = $stmt1->fetchColumn();
        
            $competences_demandeur = explode(',', $code_c);

        
 $stmt4 = $dbco->prepare('SELECT * FROM offre_emploi ');

   while ($row4 = $stmt4->fetch(PDO::FETCH_ASSOC)) {

            $stmt2 = $dbco->prepare('SELECT code_offre_emploi,code_diplome,nombre_annees_experience,salaire_propose FROM offre_emploi ');
            $stmt2->bindParam(':cin', $cin);
            $stmt2->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $email = $row['email'];
            $salary = $row['salary'];
            $nbexp = $row['nombre_annees_experience'];
            $code_o = $row['code_offre_emploi'];

            $code_d = $row['code_diplome'];
            $diplome_demande = explode(',', $code_d);

          


            $stmt3 = $dbco->prepare('SELECT code_competence FROM offre_competence WHERE code_offre_emploi = :code_o ');
            $stmt3->bindParam(':code_o, $code_o');
            $stmt3->execute();
            $compt = $stmt3->fetchColumn();
            $competences_demande = explode(',', $compt);



       //on doit mettre tout ça dans une boucle pour s'executer sur toutes les lignes
$score_offre=0;

foreach ($competences_demandeur as $value1) {
    foreach ($competences_demande as $value2) {
        if ($value1 == $value2) {
            $score_offre=$score_offre+5;
          }
        
    }
}


$score_offre=$score_offre+$salary/100;


$check=false;
foreach ($diplome_demandeur as $value1) {
    foreach ($diplome_demande as $value2) {
        if ($value1 == $value2) {
            $check=true;
        }
        
    }
}


if($check==false)
{
    $score_offre=$score_offre*0;   
}


if($score_offre!=0)
{
     echo "
     <script>
     text="";
   
    text= text +<tr>'
    text= text + '<td>' . $row4['titre'] . '</td>';
    text= text + '<td>' . $row4['employer'] . '</td>';
    text= text + '<td>' . $row4['payment'] . '</td>';
    text= text + '<td>' . $row4['score'] . '</td>';
    text= text + '</tr>';
  }";

}

