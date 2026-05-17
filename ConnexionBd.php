<?php

require('Bank.php');

class ConnexionBd {

  private function connexionBd() {

    $host = $this->host;
    $user = $this->user;
    $mdp = $this->mdp;
    $bd = $this->bd;
    $mysqli = new mysqli($host, $user, $mdp, $bd);

    if(isset($mysqli))
      {
        return $mysqli;
      }
    else
      {
        $message = '<p class="error">La connexion à la base de données à échouer</p>';
        return $message;
      }
  }

  private function connexionInfoBank($id_bank) {

    $mysqli = $this->connexionBd();
    $sql = "SELECT * FROM info_bank WHERE bank_id = '$id_bank'";
    $result = $mysqli->query($sql);
    $row = $result->fetch_array();

    $result->free();
    
    if(isset($row))
      {
        return $row;
      }
    else
      {
        $message = '<p class="error">Votre banque n\'as pas plus être identifier</p>';
        return $message;
      }
  }

  public function connexionBdBank($id_bank, $num_card) {

    $mysqli = $this->connexionBd();
    $info_bank = $this->connexionInfoBank($id_bank);
    $bank = new Bank($info_bank);
    $bank_name = $bank->getBankName();
    $sql = "SELECT * FROM $bank_name WHERE num_card  = '$num_card'";
    $result = $mysqli->query($sql);
    $row = $result->fetch_array();

    $result->free();

    if(isset($row))
      {
        $_SESSION['bank'] = $bank;
        return $row;
      }
    else
      {
        $message = '<p class="error">Le numéro de compte n\'as pas plus être identifier';
        return $message;
      }
  }

  public function updateBdBank($array) {

    $mysqli = $this->connexionBd();
    $info_bank = $this->connexionInfoBank($array['bank']->getBankId());
    $num_compte = $array['customer']->getNumCompte();
    $bank_name = $info_bank['bank_name'];
    $solde = $array['customer']->getSolde();
    $operation = serialize($array['customer']->getOperation());
    $sql = "UPDATE $bank_name SET solde_compte = '$solde', operation_client = '$operation' WHERE num_compte = '$num_compte'";
    $mysqli->query($sql);
  }

  public function insertOperationBd($operation) {

    $mysqli = $this->connexionBd();
    $customer_id = $operation['customer_id'];
    $date = $operation['date'];
    $time = $operation['time'];
    $new_operation = $operation['operation'];
    $sum = $operation['sum'];
    $solde = $operation['solde'];
    $sql = "INSERT INTO operations_customers (customer_id, date, time, operation, sum, solde) VALUE ('$customer_id', '$date', '$time', '$new_operation', '$sum', '$solde')";
    $mysqli->query($sql);
  }

  private $host = 'localhost';
  private $user = 'root';
  private $mdp = '';
  private $bd = 'atm';
}