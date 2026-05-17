<?php

date_default_timezone_set('Europe/Paris');

require('../class/Customer.php');
require('../class/Clock.php');

session_start();

$clock = new Clock();

$operations_customer = [];

if(isset($_SESSION['customer']))
  {
    $operations_client = $_SESSION['customer']->getOperation();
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
    <span class="time"><?= $clock->getTime()  ?></span>
</div>

<h2 class="subtitle">Affichage op&eacute;rations</h2>

<table class="display-operations">
  <thead>
    <tr>
      <th>Date</th><th>Heure</th><th>Op&eacute;ration</th><th>Somme</th><th>Solde</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($operations_client as $operation) : ?>
      <tr>
        <td><?= $operation['date'] ?></td>
        <td><?= $operation['time'] ?></td>
        <td><?= $operation['operation'] ?></td>
        <td><?= $operation['sum'] ?></td>
        <td><?= $operation['solde'] ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<a class="link" href="choice_operations.php"><button class="buttons-retrait1">Retour op&eacute;rations</button></a>
<?php require('../inc/inc_footer.php'); ?>