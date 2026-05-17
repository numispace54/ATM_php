<?php

class Customer {

  public function __construct($array) {

    $this->name = $array['client_firstname'];
    $this->last_name = $array['client_lastname'];
    $this->num_card = $array['num_card'];
    $this->num_compte = $array['num_compte'];
    $this->solde = $array['solde_compte'];
    $operation = unserialize($array['operation_client']);
    $this->operation = (!empty($operation)) ? $operation : [];
  }

  public function setRetraitCompte($array) {

    $solde = (float)$this->solde;
    $sum_remove = (int)$array['sum_remove'];
    $new_solde = $solde - $sum_remove;
    $this->solde = $new_solde;
  }

  public function setDepositCompte($array) {

    $solde = (float)$this->solde;
    $sum_deposit = (int)$array['sum_deposit'];
    $new_solde = $solde + $sum_deposit;
    $this->solde = $new_solde;
  } 

  public function setNewOperation($operation) {

    $operation_customer = $this->getOperation();
    array_push($operation_customer,$operation);
    $this->operation = $operation_customer;
  }

  public function getName() {

    $full_name = $this->name . ' ' . $this->last_name;
    return $full_name;
  }

  public function getNumCard() {
    return $this->num_card;
  }

  public function getNumCompte() {
    return $this->num_compte;
  }

  public function getSolde() {
    return $this->solde;
  }

  public function getOperation() {
    return $this->operation;
  }

  private $name;
  private $last_name;
  private $num_card;
  private $num_compte;
  private $solde;
  private $operation;
}
