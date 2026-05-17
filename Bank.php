<?php

class Bank {

  public function __construct($array) {

    $this->bank_id = $array['bank_id'];
    $this->bank_name = $array['bank_name'];
  }

  public function getBankId() {
    return $this->bank_id;
  }

  public function getBankName() {
    return $this->bank_name;
  }

  private $bank_id;
  private $bank_name;
}