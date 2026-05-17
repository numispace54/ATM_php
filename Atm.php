<?php

require('ConnexionBd.php');
require('Customer.php');

class Atm {

  public function insertCard($array) {

    $num_card = $array->getNumCard();
    $pin_card = $array->getPinCard();
    $id_bank = $array->getIdBank();
    
    $mysqli = new ConnexionBd();
    $info_customer = $mysqli->connexionBdBank($id_bank, $num_card);
    
    switch($pin_card)
    {
      case $info_customer['pin_card'] :
        $customer = new Customer($info_customer);

        return $customer;

      default :
        $message = '<p class="error">Le code confidentiel est incorect</p>';
        return $message;

    }
  }
  public function retraitCompte($array1, $array2) {
      
    if(isset($array1['customer']))
      {
        $array1['customer']->setRetraitCompte($array2);
        $customer_id = $_SESSION['customer']->getNumCard();
        $date = date('Y-m-d');
        $time = date('H:i:s');
        $sum = $array2['sum_remove'];
        $solde = $array1['customer']->getSolde();
        $operation = ['date' => $date, 'time' => $time, 'operation' => 'retrait', 'sum' => $sum, 'solde' => $solde];
        $_SESSION['customer']->setNewOperation($operation);
        $mysqli = new ConnexionBd();
        $mysqli->updateBdBank($array1);
        $operation_bd = ['customer_id' => $customer_id, 'date' => $date, 'time' => $time, 'operation' => 'retrait', 'sum' => $sum, 'solde' => $solde];
        $mysqli->insertOperationBd($operation_bd);
      }
    
    return $array1['customer'];
  }

  public function depositCompte($array1, $array2) {

    if(isset($array1['customer']))
      {
        $array1['customer']->setDepositCompte($array2);
        $customer_id = $_SESSION['customer']->getNumCard();
        $date = date('Y-m-d');
        $time = date('H:i:s');
        $sum = $array2['sum_deposit'];
        $solde = $array1['customer']->getSolde();
        $operation = ['date' => $date, 'time' => $time, 'operation' => 'depôt', 'sum' => $sum, 'solde' => $solde];
        $_SESSION['customer']->setNewOperation($operation);
        $mysqli = new ConnexionBd();
        $mysqli->updateBdBank($array1);
        $operation_bd = ['customer_id' => $customer_id, 'date' => $date, 'time' => $time, 'operation' => 'depôt', 'sum' => $sum, 'solde' => $solde];
        $mysqli->insertOperationBd($operation_bd);
      }
    
    return $array1['customer'];
  }

  public function backCard() {

    session_unset();
    session_destroy();
  }

  public function updateBdBank($array) {

    $mysqli = new ConnexionBd();
    $mysqli->updateBdBank($array);
  }
}
