<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Umudugudu extends CI_Controller {
	public function __construct()
	{
		//call CodeIgniter's default Constructor
		parent::__construct();

		//load database libray manually
		$this->load->database();

		//load Model
		$this->load->model('fm');
        $this->load->model('Mod_Umudugudu');
        $this->load->model('LoginModel');

		$this->load->helper(array('form', 'url'));
		
	}
	public function index(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		//$result['data'] = $this->Mod_Umudugudu->selectPeople($a);
		//$result['gabo'] = $this->Mod_Umudugudu->selectPeople($a);
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/index');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}

	public function abashyitsi(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$result['data'] = $this->Mod_Umudugudu->abashyitsi();
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/abashyitsi', $result);
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function ibyibwe(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/ibyibwe');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function abaturage(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$result['data'] = $this->Mod_Umudugudu->abaturage();
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/abaturage', $result);
	}else {
		redirect(base_url() . 'Login');
	}
	
	}
	public function citizen(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/citizen');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function umuganda(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$result['data'] = $this->Mod_Umudugudu->selectUmuganda();
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/umuganda', $result);
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function umutekano(){
		$sessionData=$this->session->userdata('userid');
        if($sessionData!="") {
            $village_id = $this->session->userdata('umudugudu');
            if ($this->input->post('find')){
                $year = $this->input->post('year');
                $month = $this->input->post('month');
                $selected = $this->Mod_Umudugudu->getIsukuPayed($village_id, $year, $month);
                $data['payed'] = $selected[0];
                $data['notPayed'] = $selected[1];
                $data['year_payed'] = $year;
                $data['month_payed'] = $month;

                $this->load->view('umudugudu/header');
                $this->load->view('umudugudu/sidebar');
                $this->load->view('umudugudu/isuku', $data);
                $this->load->view('umudugudu/footer');
            } else{
                $this->load->view('umudugudu/header');
                $this->load->view('umudugudu/sidebar');
                $this->load->view('umudugudu/isuku');
                $this->load->view('umudugudu/footer');
            }
        }else {
            redirect(base_url() . 'Login');
        }
	}
	public function invoice(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/invoice');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}

	public function ayaleta(){
		$sessionData=$this->session->userdata('userid');
		if($sessionData!="") {
			$result['amatangazo'] = $this->Mod_Umudugudu->amatangazoAll();
			$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/ayaleta', $result);
		$this->load->view('umudugudu/footer');
		}else {
			redirect(base_url() . 'Login');
		}
	}
	public function amafoto(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/amafoto');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function amatangazo(){
		$sessionData=$this->session->userdata('userid');
		if($sessionData!="") {
			$result['amatangazo'] = $this->Mod_Umudugudu->amatangazoAll();
			$result['data'] = $this->Mod_Umudugudu->selectAmatangazo();
			$this->load->view('umudugudu/header');
			$this->load->view('umudugudu/sidebar');
			$this->load->view('umudugudu/amatangazo',$result);
			$this->load->view('umudugudu/footer');
		}else {
			redirect(base_url() . 'Login');
		}
	}
	public function ibyaranzwe(){
		$sessionData=$this->session->userdata('userid');
		if($sessionData!="") {
			$sessionData=$this->session->userdata('userid');
			$result1 = $this->Mod_Umudugudu->selectForAnn($sessionData);
			$row = $result1->row();
			$isibo = $row->isibo_code;

			$result['amatangazo'] = $this->Mod_Umudugudu->amatangazoAll();
			$result['data'] = $this->Mod_Umudugudu->selectIbyaranzwe($isibo);
			$this->load->view('umudugudu/header');
			$this->load->view('umudugudu/sidebar');
			$this->load->view('umudugudu/ibyaranzwe',$result);
			$this->load->view('umudugudu/footer');
		}else {
			redirect(base_url() . 'Login');
		}
	}
	public function ongeramo_umuryango(){
		$sessionData=$this->session->userdata('userid');
		if($sessionData!="") {
			$result['data'] = $this->Mod_Umudugudu->selectCategory();
			$result['insurance'] = $this->Mod_Umudugudu->selectInsurance();
			$this->load->view('umudugudu/header');
			$this->load->view('umudugudu/sidebar');
			$this->load->view('umudugudu/ongeramo_umuryango',$result);
			if ($this->input->post('save')){
				$fname = $this->input->post('fname');
				$lname = $this->input->post('lname');
				$BOD = $this->input->post('birthday');
				$id = $this->input->post('id');
				$sex = $this->input->post('sex');
				$ubudehe = $this->input->post('ubudehe');
				$isano = $this->input->post('isano');
				$insurance = $this->input->post('insurance');
				$phone = $this->input->post('tel');
				$houseNumber = $this->input->post('houseNumber');
				$uname = $this->input->post('uname');
				$password = $this->input->post('password');
				$email = $this->input->post('email');
				$this->Mod_Umudugudu->registerHeader($fname, $lname, $BOD, $id,$sex,$ubudehe, $isano, $insurance, $phone, $houseNumber, $uname, $password, $email);
				redirect('Umudugudu/index');
			}
		}else {
			redirect(base_url() . 'Login');
		}
	}
	public function imiryango(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$result['data'] = $this->Mod_Umudugudu->selectFamily();
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/imiryango', $result);
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function abagabo($a="male"){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$result['data'] = $this->Mod_Umudugudu->selectPeople($a);
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/abagabo', $result);
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function urubyiruko(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$result['data'] = $this->Mod_Umudugudu->selectYouth();
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/urubyiruko', $result);
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function ibicanwa(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/ibicanwa');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function abanyeshuri(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/abanyeshuri');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function abakozi(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/abakozi');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function kwandika_umuyobozi(){
		$sessionData=$this->session->userdata('userid');
        if($sessionData!="") {
            $village_id = $this->session->userdata('umudugudu');
            $data['amasibo'] = $this->Mod_Umudugudu->selectAmasibo($village_id);
            $this->load->view('umudugudu/header');
            $this->load->view('umudugudu/sidebar');
            $this->load->view('umudugudu/kwandika_umuyobozi', $data);
            if ($this->input->post('send')){
                $firstname = $this->input->post('firstname');
                $lastname = $this->input->post('lastname');
                $nid = $this->input->post('nid');
                $phone = $this->input->post('phone');
                $isibo = $this->input->post('isibo');
                $this->Mod_Umudugudu->insertAdmin($village_id, $firstname, $lastname, $nid, $phone, $isibo);

                redirect('umudugudu/abagize_komite');
            }
        }else {
            redirect(base_url() . 'Login');
        }
	}
	public function add_akagoroba(){
		$sessionData=$this->session->userdata('userid');
        if($sessionData!="") {
            $village_id = $this->session->userdata('umudugudu');
            $data['amasibo'] = $this->Mod_Umudugudu->selectAmasibo($village_id);
            $this->load->view('umudugudu/header');
            $this->load->view('umudugudu/sidebar');
            $this->load->view('umudugudu/add_akagoroba', $data);
            if ($this->input->post('send')){
                $title = $this->input->post('title');
                $desc = $this->input->post('desc');
                $participant = $this->input->post('participant');
                $this->Mod_Umudugudu->insertAkagoroba($village_id, $title, $desc, $participant);

                redirect('umudugudu/akagoroba');
            }
        }else {
            redirect(base_url() . 'Login');
        }
	}
	public function do_upload_ikira(){
        $config['upload_path']          = './assets/uploads/umudugudu';
        $config['allowed_types']        = 'pdf';
        $config['max_size']             = 0;
     
        $this->load->library('upload', $config);
     
        if ( ! $this->upload->do_upload('ufile'))
        {
			$sessionData=$this->session->userdata('userid');
			$result = $this->Mod_Umudugudu->selectForAnn($sessionData);
			$row = $result->row();
			$isibo = $row->isibo_code;
			$owner = $sessionData;
			$title = $this->input->post('title');
			$body = $this->input->post('myTextarea');
			$pic = "";
			$this->Mod_Umudugudu->itangazo($title, $body, $pic, $isibo, $owner);

			redirect('Umudugudu/ibyaranzwe');
        }
        elseif ($this->upload->do_upload('ufile'))
        {
			$sessionData=$this->session->userdata('userid');
			$result = $this->Mod_Umudugudu->selectForAnn($sessionData);
			$row = $result->row();
			$isibo = $row->isibo_code;
			$owner = $sessionData;
            $datav = $this->upload->data();
			$title = $this->input->post('title');
			$body = $this->input->post('myTextarea');
			$pic = "assets/uploads/umudugudu".$datav['file_name'];
			$this->Mod_Umudugudu->itangazo($title, $body, $pic, $isibo, $owner);

			redirect('Umudugudu/ibyaranzwe');
        }
    }

    public function edit_umuyobozi($id){
        $sessionData=$this->session->userdata('userid');
        if($sessionData!="") {
            $village_id = $this->session->userdata('umudugudu');
            $result['admin'] = $this->Mod_Umudugudu->viewAdmin($id);
            $result['amasibo'] = $this->Mod_Umudugudu->selectAmasibo($village_id);
            $this->load->view('umudugudu/header');
            $this->load->view('umudugudu/sidebar');
            $this->load->view('umudugudu/edit_umuyobozi',$result);
            $this->load->view('umudugudu/footer');
            if ($this->input->post('update')){
                $firstname = $this->input->post('firstname');
                $lastname = $this->input->post('lastname');
                $nid = $this->input->post('nid');
                $phone = $this->input->post('phone');
                $user = $this->input->post('user_id');
                $isibo = $this->input->post('isibo');

                $this->Mod_Umudugudu->updateAdmin($firstname, $lastname, $nid, $phone, $id, $isibo, $user);

                redirect('umudugudu/abagize_komite');
            }
        }else {
            redirect(base_url() . 'Login');
        }
    }
	public function guhindura_umwirondoro($id){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/guhindura_umwirondoro');
		if ($this->input->post('send')){
			$password = $this->input->post('password');
			$this->Mod_Umudugudu->updatePassword($password);

			redirect('umudugudu/index');
		}
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function kongeramo_isibo(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/kongeramo_isibo');
		if ($this->input->post('send')){
			$isibo_name = $this->input->post('isibo_name');
			$isibo_code = $this->input->post('isibo_code');
			$this->Mod_Umudugudu->insertIsibo($isibo_name, $isibo_code);

			redirect('umudugudu/index');
		}
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function kuzuza_umuganda(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$result['data'] = $this->LoginModel->selectAdminByUserId($sessionData);
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/kuzuza_umuganda',$result);
		if ($this->input->post('send')){
			$title = $this->input->post('title');
			$description = $this->input->post('description');
			$itariki = $this->input->post('itariki');
			$abitabiriye = $this->input->post('abitabiriye');
			$abagore = $this->input->post('abagore');
			$abagabo = $this->input->post('abagabo');
			$urubyiruko = $this->input->post('urubyiruko');
			$agaciro = $this->input->post('agaciro');
			$this->Mod_Umudugudu->insertUmuganda($title, $description,$itariki, $abitabiriye, $abagore, $abagabo, $urubyiruko, $agaciro);

			redirect('umudugudu/index');
		}
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function agatanda(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/agatanda');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function akarima(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/akarima');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function abana(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$result['data'] = $this->Mod_Umudugudu->selectYouth();
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/abana', $result);
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function girinka(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/girinka');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function abagore($a='female'){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$result['data'] = $this->Mod_Umudugudu->selectPeople($a);
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/abagore', $result);
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function akagoroba(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$result['data'] = $this->Mod_Umudugudu->selectAkagoroba();
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/akagoroba', $result);
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function chat(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/chat');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function igiceri(){
		$sessionData=$this->session->userdata('userid');
        if($sessionData!="") {
            $village_id = $this->session->userdata('umudugudu');
            if ($this->input->post('find')){
                $year = $this->input->post('year');
                $month = $this->input->post('month');
                $selected = $this->Mod_Umudugudu->getIgiceriPayed($village_id, $year, $month);
                $data['payed'] = $selected[0];
                $data['notPayed'] = $selected[1];
                $data['year_payed'] = $year;
                $data['month_payed'] = $month;

                $this->load->view('umudugudu/header');
                $this->load->view('umudugudu/sidebar');
                $this->load->view('umudugudu/igiceri', $data);
                $this->load->view('umudugudu/footer');
            } else{
                $this->load->view('umudugudu/header');
                $this->load->view('umudugudu/sidebar');
                $this->load->view('umudugudu/igiceri');
                $this->load->view('umudugudu/footer');
            }
        }else {
            redirect(base_url() . 'Login');
        }
	}
	public function isuku(){
		$sessionData=$this->session->userdata('userid');
        if($sessionData!="") {
            $village_id = $this->session->userdata('umudugudu');
            if ($this->input->post('find')){
                $year = $this->input->post('year');
                $month = $this->input->post('month');
                $selected = $this->Mod_Umudugudu->getIsukuPayed($village_id, $year, $month);
                $data['payed'] = $selected[0];
                $data['notPayed'] = $selected[1];
                $data['year_payed'] = $year;
                $data['month_payed'] = $month;

                $this->load->view('umudugudu/header');
                $this->load->view('umudugudu/sidebar');
                $this->load->view('umudugudu/isuku', $data);
                $this->load->view('umudugudu/footer');
            } else{
                $this->load->view('umudugudu/header');
                $this->load->view('umudugudu/sidebar');
                $this->load->view('umudugudu/isuku');
                $this->load->view('umudugudu/footer');
            }
        }else {
            redirect(base_url() . 'Login');
        }
	}
	public function imihigo(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/imihigo');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function kureba_umuryango($userId){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$result['family'] = $this->Mod_Umudugudu->selectFamily1($userId);
		$result['data'] = $this->Mod_Umudugudu->selectFamilyDetails($userId);
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/kureba_umuryango', $result);
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}

	public function amaduka(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/amaduka');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function ibikorwaremezo(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/ibikorwaremezo');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
 
	public function umwirondoro(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/umwirondoro');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function amashuri(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/amashuri');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function amavuriro(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/amavuriro');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function pharmacy(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/pharmacy');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function restaurent(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/restaurent');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function utubari(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/utubari');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function inganda(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/inganda');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function amasoko(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/amasoko');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function cooperative(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/cooperative');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function salon_de_coiffure(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/salon_de_coiffure');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function amabanki(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/amabanki');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function insengero(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/insengero');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function hoteli(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/hoteli');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function abagize_komite(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
        $village_id = $this->session->userdata('umudugudu');
		$result['admin'] = $this->Mod_Umudugudu->selectAdmin($village_id);
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/abagize_komite', $result);
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function ongeramo_umuyobozi(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/ongeramo_umuyobozi');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function ongeramo_isibo(){
		$sessionData=$this->session->userdata('userid');
	if($sessionData!="") {
		$this->load->view('umudugudu/header');
		$this->load->view('umudugudu/sidebar');
		$this->load->view('umudugudu/ongeramo_isibo');
		$this->load->view('umudugudu/footer');
	}else {
		redirect(base_url() . 'Login');
	}
	}
	public function soma($id){
		$sessionData=$this->session->userdata('userid');
		if($sessionData!="") {
			$result['amatangazo'] = $this->Mod_Umudugudu->amatangazoAll();
			$result['data'] = $this->Mod_Umudugudu->amatangazoOne($id);
			$this->load->view('umudugudu/header');
			$this->load->view('umudugudu/sidebar');
			$this->load->view('umudugudu/somamatangazo',$result);
			$this->load->view('umudugudu/footer');
		}else {
			redirect(base_url() . 'Login');
		}
	}
	public function read($a){
		$sessionData=$this->session->userdata('userid');
		if($sessionData!="") {
			$result = $this->Mod_Umudugudu->soma($a);
			$row = $result->row();
			$results['data'] = $row->ama_file;
			$this->load->view('umudugudu/soma',$results);
		}else {
			redirect(base_url() . 'Login');
		}
	}

	public function do_upload(){
		$number_of_files_uploaded = count($_FILES['files']['name']);
		$imagePath = realpath(APPPATH . '../assets/uploads/umuganda/');
		for ($i = 0; $i < $number_of_files_uploaded; $i++) {
			$_FILES['userfile']['name'] = $_FILES['files']['name'][$i];
			$_FILES['userfile']['type'] = $_FILES['files']['type'][$i];
			$_FILES['userfile']['tmp_name'] = $_FILES['files']['tmp_name'][$i];
			$_FILES['userfile']['error'] = $_FILES['files']['error'][$i];
			$_FILES['userfile']['size'] = $_FILES['files']['size'][$i];

			$config = array(
				'file_name' => time().uniqid(),
				'allowed_types' => 'jpg|jpeg|png|gif',
				'max_size' => 0,
				'overwrite' => FALSE,
				'upload_path'
				=>$imagePath
				);
				$this->load->library('upload', $config);
				if ($this->upload->do_upload())
				{
				    $datav = $this->upload->data();
					$pic = 'assets/uploads/umuganda/'.$datav['file_name'];

					if ($file=="") {
						@$file = $pic;
					}else {
						@$file = $file.",".$pic;
					}
				}
		}
		$this->Mod_Umudugudu->saveFile($file);
		
		
		redirect('umudugudu/');
		
    }
}
