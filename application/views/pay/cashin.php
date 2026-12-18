<?php
$this->load->view('huska/vendor/autoload.php');
$this->load->library('session');
use Paypack\Paypack;

$paypack = new  Paypack();

$paypack->config([
'client_id' => '423ae8be-ace1-11ec-8d6b-dead2ba023b5',
'client_secret' => '8705d727211e2949f127e3acf9861d68da39a3ee5e6b4b0d3255bfef95601890afd80709'
]);

$cashin = $paypack->Cashin([
	'phone' => $tel,
	'amount' => $amount
]);


if ($cashin['ref']!="") {

    // $_SESSION['ref'] = $cashin['ref'];
    // $_SESSION['id'] = $trx_ref;
    $session_data = array('ref' => $cashin['ref'],'id' => $trx_ref);
    $this->session->set_userdata($session_data);
	?>    
    <script src="http://code.jquery.com/jquery-latest.js"></script>
    
    <script>
        $(document).ready(function(){
            setInterval(function() {
                $("#latestData").load("<?php echo base_url().'family/loadPayment'; ?>");
            }, 1000);
        });
    
    </script>
    
        <div id = "latestData">
            
        </div>
	<?php
}else {
	echo "no tra";
}
