<table>
    <tr>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Action</th>
    <?php
    foreach ($lesEtudiants as $e) {
        ?>
        <tr>
            <td><?php echo $e->getNom() ; ?></td>
            <td><?php echo $e->getPrenom() ; ?></td>
            <td><a href="index.php?uc=etudiant&action=delete&id=<?php echo $e->getId() ; ?>">🍟</a></td>
        </tr>
        <?php
    }
    ?>

</table>
<div>
    <form method="post" action="index.php?uc=etudiant&action=add">
        <input type="text" name="nom" placeholder="Nom">
        <input type="text" name="prenom" placeholder="Prénom">
        <input type="submit" value="Ajouter">
    </form>
</div>