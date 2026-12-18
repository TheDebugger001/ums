<?php
$this->load->view('huska/vendor/autoload.php');

use Paypack\Paypack;

$paypack = new  Paypack();

$paypack->config([
'client_id' => 'aa62af4a-941c-11ec-b86b-dead65a27528',
'client_secret' => '7d2fbe1c773674e24ba0fb1c8dd6341eda39a3ee5e6b4b0d3255bfef95601890afd80709'
]);
$money = $amount;
$telephone = $tel;

$cashin = $paypack->Cashout([
	'phone' => $telephone,
	'amount' => $money
]);
print_r($cashin);
redirect(base_url()."admin/home");
