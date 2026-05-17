<?php

class Clock {

  public function __construct() {

    $months = ["Janvier", "Février", "Mars", "Avril", "Mai", "Juin", "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre"];
    $index = date('m') - 1;
    $month = $months[$index];
    $this->date = date('d'). ' ' . $month . ' ' . date('Y');
    $this->time = date('H:i:s');
  }

  public function getDate() {
    return $this->date;
  }

  public function getTime() {
    return $this->time;
  }

  private $date;
  private $time;
}