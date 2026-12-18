<?php
$this->load->view('huska/vendor/autoload.php');

use Paypack\Paypack;

$paypack = new  Paypack();

$paypack->config([
    'client_id' => 'aa62af4a-941c-11ec-b86b-dead65a27528',
    'client_secret' => '7d2fbe1c773674e24ba0fb1c8dd6341eda39a3ee5e6b4b0d3255bfef95601890afd80709'
]);

$events = $paypack->Events([
    "ref" => $ref
]);
$result = 0;

foreach ($events["transactions"] as $event) {
    foreach ($event['data'] as $key=>$value) {
        if ($key=="status") {
            @$i++;
            if ($i==1) {
                if ($value=="failed") {
                    $this->fm->updateTransaction($trx_id, "failed");
                    ?>
                    <script>
                        window.alert('Igikorwa Cyahagaze! Ongera utangire.');
                        window.location = '<?=base_url();?>family/kwishyura';
                    </script>
                    
                    <?php
                }elseif ($value=="pending") {
                    $data['trx_id'] = $ref;
                    $this->load->view('loader', $data);
                }elseif ($value=="successful") {
                    $this->fm->updateTransaction($trx_id, 'success');
                    $leader_id = $this->session->userdata('leader_id');
                    $query = $this->fm->getTransactionById($trx_id);
                    $trans = $query->row();
                    $monthCount = $trans->trs_months_count;
                    if ($trans->trs_title == 'Umutekano'){
                        $saved = $this->fm->saveUmutekanoTrans($leader_id, $trx_id, $monthCount);
                    } elseif($trans->trs_title == 'Isuku'){
                        $saved = $this->fm->saveIsukuTrans($leader_id, $trx_id, $monthCount);
                    } elseif($trans->trs_title == 'Igiceri'){
                        $saved = $this->fm->saveIgiceriTrans($leader_id, $trx_id, $monthCount);
                    } elseif($trans->trs_title == 'Ejo Heza'){
                        $saved = $this->fm->saveEjohezaTrans($leader_id, $trx_id, $monthCount);
                    }
                    ?>
                    <script>
                        window.alert('Kwishyura Byagenze neza!');
                        window.location = '<?=base_url();?>Family/kwishyura';
                    </script>
                    <?php
                }
            }
        }
    }
}