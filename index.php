<?php

date_default_timezone_set('Europe/Paris');

require('php/class/Atm.php');
require('php/class/Card.php');
require('php/class/Clock.php');

session_start();

$clock = new Clock();

$atm = new Atm();

if(isset($_POST['insert_card']))
  {
    $card = new Card($_POST);
    $customer = $atm->insertCard($card);
    $_SESSION['customer'] = $customer;
    
    if(!isset($message))
      {
        header('Location: php/user/choice_operations.php');
      }
    
      
  }

require('php/inc/inc_header.php');
?>

<link rel="stylesheet" type="text/css" href="css/style.css"/>

<div class="info-date">
    <span class="date"><?= $clock->getDate() ?></span><br/>
    <span class="time"><?= $clock->getTime()  ?></span>
</div>

<h2 class="subtitle">Bienvenue</h2>

<div><?php if(isset($message)) echo $message ?></div>
<p class="paragraph">Veuillez ins&eacute;rer votre carte et votre code</p>
<form class="form-index" action="index.php" method="post">
  <fieldset class="group-index">
    <label class="label" for="num_card">Num&eacute;ro de carte :</label>
    <input class="input" id="num_card" name="num_card" type="text" pattern="[0-9]{4}-[0-9]{4}-[0-9]{4}" placeholder="XXXX-XXXX-XXXX" required/>
    <label class="label" for="pin_card">Code secret :</label>
    <input class="input" id="pin_card" name="pin_card" type="password" pattern="[0-9]{4}" placeholder="XXXX" required/>
    <input class="buttons" name="insert_card" type="submit" value="Envoyer"/>
  </fieldset>
</form>
<?php require('php/inc/inc_footer.php');