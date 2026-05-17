<?php

class Card {

  public function __construct($array) {

    $entree_card = $array['num_card'];
    $entree_card = explode('-', $entree_card);
    $id_bank = $entree_card[0];
    $num_card = (string)$entree_card[1] . (string)$entree_card[2];
    $this->id_bank = $id_bank;
    $this->num_card = $num_card;
    $this->pin_card = $array['pin_card'];
  }

  public function getIdBank() {
    return $this->id_bank;
  }

  public function getNumCard() {
    return $this->num_card;
  }

  public function getPinCard() {
    return $this->pin_card;
  }

  private $id_bank;
  private $num_card;
  private $pin_card;
}