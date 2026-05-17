<?php

require('../class/Atm.php');

if(isset($_GET['back_card']))
  {
    $atm = new Atm();
    $atm->backCard();
    
    header('Location: ../../index.php');
  }