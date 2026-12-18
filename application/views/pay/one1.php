<?php

    if ($_SESSION['ref']!="") {
        $result['ref'] = $this->session->userdata('ref');
        $result['trx_id'] = $this->session->userdata('id');
        $this->load->view('pay/calc',$result);
        //redirect(base_url().'family/checkPayment/'.$_SESSION['id'].'/'.$_SESSION['ref']);
    }else{
        ?>
        <script>
            window.alert('Kwishyura ntabwo bikunze, Ongera ugerageze!');
            window.location = '<?=base_url();?>Family/kwishyura';
        </script>
        <?php
    }
