<div class="panneau">

    <?php if( $message_liste != "" ) { ?>

    <p class="notification"><?= $message_liste  ?></p>

    <?php }else{?>

<form method="post" action="#">
    <select name="nomTable" id="nomTable">
    <?php foreach($tabprof as $t) { ?>
    <option value="<?=$t["num_prof"]?>"><?= $t["nom"] . " " . $t["prenom"]?></option>
    <?php } ?>
    </select>
    <input type="submit" name="boutonAfficher" value="Afficher"/>
</form>


<?php }?>

</div>