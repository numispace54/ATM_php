<?php

date_default_timezone_set('Europe/Paris');

require('../class/Atm.php');
require('../class/Clock.php');

session_start();

$atm = new Atm();
$clock = new Clock();

if(isset($_SESSION['customer']))
  {
    if(isset($_POST['retrait_compte']))
      {
        $atm->retraitCompte($_SESSION, $_POST);
        $mysqli = new ConnexionBd();
        $mysqli->updateBdBank($_SESSION);
        header('Location: choice_operations.php');
      }
  }

  require('../inc/inc_header.php');
?>

<div class="info-customer">
  <?php if(isset($_SESSION['customer'])) :?>
    <span class="name">Mr <?= $_SESSION['customer']->getName() ?></span>
    <span class="num-compte">n° compte : <?= $_SESSION['customer']->getNumCompte() ?></span>
    <span class="solde-compte">solde compte : <?= $_SESSION['customer']->getSolde() ?></span>
  <?php endif; ?>
</div>

<div class="info-date">
  <span class="date"><?= $clock->getDate() ?></span><br/>
  <span class="time"><?= $clock->getTime() ?></span>
</div>

<h2 class="subtitle">Retrait </h2>
<div class="container-retrait">
  <form action="retrait2.php" method="post">
    <fieldset class="group-input">
      <label class="label" for="sum_retrait">Montant à retirer :</label>
      <input class="input-number" id="sum_remove" name="sum_remove" min="10" value="10" step="10" type="number"/>
      <input class="buttons" name="retrait_compte" type="submit" value="Retirer"/>
    </fieldset>
  </form>
  <a class="link" href="choice_operations.php">Retour à la page des opérations</a>
</div>
<?php require('../inc/inc_footer.php'); ?>