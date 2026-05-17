<?php

date_default_timezone_set('Europe/Paris');

require('../class/Clock.php');
require('../class/Customer.php');

session_start();


$clock = new Clock();

require('../inc/inc_header.php');
?>

<div class="info-customer">
  <span>Mr <?= $_SESSION['customer']->getName() ?></span><br/>
  <span>n° compte : <?= $_SESSION['customer']->getNumCompte() ?></span><br/>
  <span>solde compte : <?= $_SESSION['customer']->getSolde() ?></span>
</div>

<div class="info-date">
    <span><?= $clock->getDate() ?></span><br/>
    <span><?= $clock->getTime()  ?></span>
</div>

<h2 class="subtitle">Choix op&eacute;rations</h2>

<fieldset class="group-choice">
  <a href="retrait1.php"><button class="buttons-choice">Retrait</button></a>
  <a href="deposit.php"><button class="buttons-choice">D&eacute;poser</button></a>
  <a href="display_operations.php"><button class="buttons-choice">Afficher op&eacute;rations</button></a>
  <a href="back_card.php?back_card"><button class="buttons-choice">Restitution carte</button></a>
</fieldset>
<?php require('../inc/inc_footer.php'); ?>

