<?php
date_default_timezone_set('Europe/Paris');

require('../class/Atm.php');
require('../class/Clock.php');

session_start();

$atm = new Atm();
$clock = new Clock();

if(isset($_SESSION['customer']))
  {
    if(isset($_POST['sum_remove']))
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
<div class="display-retrait1">
  <fieldset class="group-retrait1">
    <div class="retrait1">
      <form action="retrait1.php" method="post">
        <input type="hidden" name="sum_remove" value="10">
        <input class="buttons-retrait1" name="remove" type="submit" value="10"/>
      </form>
      <form action="retrait1.php" method="post">
        <input type="hidden" name="sum_remove" value="20">
        <input class="buttons-retrait1" name="remove" type="submit" value="20"/>
      </form>
      <form action="retrait1.php" method="post">
        <input type="hidden" name="sum_remove" value="30">
        <input class="buttons-retrait1" name="remove" type="submit" value="30"/>
      </form>
      <form action="retrait1.php" method="post">
        <input type="hidden" name="sum_remove" value="50">
        <input class="buttons-retrait1" name="remove" type="submit" value="50"/>
      </form>
      <form action="retrait1.php" method="post">
        <input type="hidden" name="sum_remove" value="80">
        <input class="buttons-retrait1" name="remove" type="submit" value="80"/>
      </form>
    </div>
    <div class="retrait1">
      <form action="retrait1.php" method="post">
        <input type="hidden" name="sum_remove" value="100">
        <input class="buttons-retrait1" name="remove" type="submit" value="100"/>
      </form>
      <form action="retrait1.php" method="post">
        <input type="hidden" name="sum_remove" value="120">
        <input class="buttons-retrait1" name="remove" type="submit" value="120"/>
      </form>
      <form action="retrait1.php" method="post">
        <input type="hidden" name="sum_remove" value="150">
        <input class="buttons-retrait1" name="remove" type="submit" value="150"/>
      </form>
      <a class="link" href="retrait2.php"><button class="buttons-retrait1">Autre montant</button></a><br/>
      <a class="link" href="choice_operations.php"><button class="buttons-retrait1">Retour op&eacute;rations</button></a>
    </div>
  </fieldset>
</div>
<?php require('../inc/inc_footer.php'); ?>