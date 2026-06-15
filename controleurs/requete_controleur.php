<?php
$message_liste = "";
$message_details = "";

$tabprof = get_professeurs_triees();

if($tabprof == null || count($tabprof) == 0) {
	$message_liste = "Aucune table n'a été trouvée dans la base de données !";
}

if(isset($_POST['boutonAfficher'])) {
    $nom = mysqli_real_escape_string($connexion, trim($_POST['nomTable']));

    $message_liste = "Vous avez cliqué sur " . $nom;
    $res = get_info_professeur($nom);
    //Afficher le resultat de la requete
    echo "<pre>";
    print_r($res);
    echo "</pre>";
    
   /* foreach($res in $t) {
        $message_liste = $t["nom_projet"];
    };*/
    if($res == null){
        $message_details = "Aucune information disponible sur $nom !";
    }else{
        if(count($res) == 0){
            $message_details = "La table $nom est vide!";
        }
    } 
}

?>