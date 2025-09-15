<?php
$servername="localhost" ;
$username="root";
$password="";


try{
 
   $db= new  PDO("mysql:host=$servername;dbname=bdstudent", $username ,$password );  
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
}
catch(PDOException $e){
    echo "Erreur : " .$e->getMessage(); 
}
if(isset($_POST['ok'])){
$nom=$_POST['nom'];
$email=$_POST['email'];
$sexe=$_POST['sexe'];
$parcours=$_POST['parcours'];

$requete=$db->prepare("INSERT INTO students VALUES ( :nom,:email, :sexe, :parcours )");
$requete->execute(
 array(

    "nom"=>$nom,
    "email"=>$email,
    "sexe"=>$sexe,
    "parcours"=>$parcours
 )
 );
 $reponse=$requete->fetchAll(PDO::FETCH_ASSOC);
 header("Location:index.php") ;
}

?>