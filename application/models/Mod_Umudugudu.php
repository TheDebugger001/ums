<?php


class Mod_Umudugudu extends CI_Model
{

	function abaturage()
	{
		$this->db->select('*,TIMESTAMPDIFF (YEAR, ldr_dob, CURDATE()) AS age,TIMESTAMPDIFF (MONTH, ldr_dob, CURDATE()) AS mnth,TIMESTAMPDIFF (DAY, ldr_dob, CURDATE()) AS dy');
		$this->db->from('ums_leaders');
		$this->db->join('ums_category', 'ldr_category_code=cat_cotegory_code');
		$this->db->where('ldr_village_code', $village_id);
		$query = $this->db->get();

		if ($query->num_rows()>0){
			return $query->result();
		}
		else{
			return false;
		}
	}
	function amatangazoAll()
	{
		$this->db->select('*');
		$this->db->from('ums_amatangazo');
		$this->db->order_by('ama_id', 'DESC');
		$query = $this->db->get();

		if ($query->num_rows()>0){
			return $query->result();
		}
		else{
			return false;
		}
	}
	function amatangazoOne($id)
	{
		$this->db->select('*');
		$this->db->from('ums_amatangazo');
		$this->db->join('ums_admin', 'ama_created_by=adm_user_id ');
		$this->db->where('ama_id', $id);
		$query = $this->db->get();

		if ($query->num_rows()>0){
			return $query->result();
		}
		else{
			return false;
		}
	}
	function abashyitsi(){
		$this->db->select('*');
		$this->db->from('ums_guests');
		$this->db->join('ums_leaders', 'gue_ldr_id =ldr_leader_id ');
		$query = $this->db->get();
		$query->num_rows();
		if ($query->num_rows()>0){
			return $query->result();
		}
		else{
			return false;
		}
	}
	function selectIbyaranzwe($id){
		$this->db->select('*');
		$this->db->from('ums_amatangazo');
		$this->db->join('ums_admin', 'ama_created_by=adm_id');
		$this->db->join('ums_isibo', 'ama_isibo =isibo_code');
		$this->db->where('isibo_code', $id);
		$this->db->where('ama_category', 'ayaleta');
		$this->db->order_by('ama_id', 'DESC');

		$query = $this->db->get();

		if ($query->num_rows()>0){
			return $query->result();
		}
		else{
			return false;
		}
	}
	function selectAmatangazo(){
		$this->db->select('*');
		$this->db->from('ums_announcement');
		$this->db->join('ums_leaders', 'ann_leader_id =ldr_leader_id');
		$this->db->order_by('ann_id', 'DESC');

		$query = $this->db->get();

		if ($query->num_rows()>0){
			return $query->result();
		}
		else{
			return false;
		}
	}
	function selectAdmin($village_id){
		$this->db->select('*');
		$this->db->from('ums_admin');
        $this->db->join('ums_users', 'adm_user_id = usr_id');
        $this->db->join('ums_isibo', 'usr_isibo = isibo_code');
        $this->db->join('ums_roles', 'usr_roles_id = roles_id');
        $this->db->where('adm_village_code', $village_id);
		$query = $this->db->get();
		$query->num_rows();
		if ($query->num_rows()>0){
			return $query->result();
		}
		else{
			return false;
		}
	}
	function selectUmuganda(){
		$this->db->select('*');
		$this->db->from('ums_umuganda');
		$query = $this->db->get();
		$query->num_rows();
		if ($query->num_rows()>0){
			return $query->result();
		}
		else{
			return false;
		}
	}
	function itangazo($t, $b, $p, $isibo, $owner){ 
		$data1 = array(
			'ama_id' =>null,
			'ama_title' => $t,
			'ama_desc' => $b,
			'ama_file' => $p,
			'ama_category' => "ayaleta",
			'ama_isibo' => $isibo,
			'ama_created_by' => $owner,
			'ama_created_on' => gmdate("l jFY h:i:s A")
		);

		$this->db->insert('ums_amatangazo', $data1);
	}
	function selectForAnn($id=12){
		$this->db->select('*');
		$this->db->from('ums_admin');
		$this->db->join('ums_users', 'adm_user_id=usr_id');
		$this->db->join('ums_isibo', 'usr_isibo=isibo_code');
		$this->db->where('usr_id', $id);

		$query = $this->db->get();

		if ($query->num_rows()>0){
			return $query;
		}
		else{
			return false;
		}
	}
	function viewAdmin($id){
		$this->db->select('*');
		$this->db->from('ums_admin');
        $this->db->join('ums_users', 'adm_user_id = usr_id');
		$this->db->where('adm_id',$id);
		$query = $this->db->get();
		$query->num_rows();
		if ($query->num_rows()>0){
			return $query->result();
		}
		else{
			return false;
		}
	}
	function insertAdmin($village_id, $firstname, $lastname, $nid, $phone, $isibo){
		$data1 = array(
			'usr_id' =>null,
			'usr_username' => $nid,
			'usr_password' => 123,
            'usr_roles_id' => 3,
			'usr_isibo' => $isibo
		);

		$this->db->insert('ums_users', $data1);

		$last_id = $this->db->insert_id();
		$data = array(
			'adm_id' =>null,
			'adm_firstname' => $firstname,
			'adm_lastname' => $lastname,
			'adm_nid' => $nid,
			'adm_phone' => $phone,
			'adm_village_code'=> intval($village_id),
			'adm_user_id' =>$last_id
		);

		$this->db->insert('ums_admin', $data);
	}
	function insertAkagoroba($village_id, $title, $desc, $participant){
		$data1 = array(
			'pare_title' => $title,
			'pare_descrption' => $desc,
            'pare_participant' => $participant,
			'village_code' => $village_id
		);

		$this->db->insert('ums_parent_evening', $data1);

		
	}
	function insertIsibo($isibo_name, $isibo_code){
		$data = array(
			'isibo_code' =>$isibo_code,
			'isibo_name' => $isibo_name,
			'isibo_village_code' => 1
		);

		$this->db->insert('ums_isibo', $data);
	}
	function insertUmuganda($title, $description,$itariki, $abitabiriye, $abagore, $abagabo, $urubyiruko, $agaciro){
		$data = array(
			'umg_id' =>null,
			'umg_title' => $title,
			'umg_description' => $description,
			'umg_date' => $itariki,
			'umg_participant' => $abitabiriye,
			'umg_abagore' => $abagore,
			'umg_abagabo' => $abagabo,
			'umg_urubyiruko' => $urubyiruko,
			'umg_agaciro' => $agaciro,
			'umg_amafoto' => 1,
			'umg_village' => 1,
		);

		$this->db->insert('ums_umuganda', $data);
	}
	function updateAdmin($firstname, $lastname, $nid, $phone, $id, $isibo, $user){
		$data = array(
			'adm_firstname' => $firstname,
			'adm_lastname' => $lastname,
			'adm_nid' => $nid,
            'adm_phone' => $phone
		);
        $data2 = array('usr_isibo' => $isibo);
		$this->db->where('adm_id', $id);
        $this->db->update('ums_admin', $data);

        $this->db->where('usr_id', $user);
        $this->db->update('ums_users', $data2);
		
		
	}
	function updatePassword($password){
		$data = array(
			'usr_password' => $password,
			'usr_isibo' => 1
		);
       // $this->db->where('usr_id', $user);
        $this->db->update('ums_users', $data);
		
		
	}
	function registerHeader($fn, $ln, $dob, $id,$sex,$ubu, $isano, $insur, $phone, $houseNumber, $uname, $password, $email="none"){
		$data1 = array(
			'usr_id' =>null,
			'usr_username' => $uname,
			'usr_password' => $password,
			'usr_roles_id' => 2
		);

		$this->db->insert('ums_users', $data1);

		$last_id = $this->db->insert_id();
		$data = array(
			'ldr_leader_id' =>null,
			'ldr_firstname' => $fn,
			'ldr_lastname' => $ln,
			'ldr_phone' => $phone,
			'ldr_email'=>$email,
			'ldr_gender' =>$sex,
			'ldr_dob' => $dob,
			'ldr_nid' => $id,
			'ldr_profile' => null,
			'ldr_village_code'=>2,
			'ldr_used_id'=>$last_id,
			'ldr_category_code' => $ubu
		);

		$this->db->insert('ums_leaders', $data);
	}

	function selectCategory(){
		$this->db->select('*');
		$this->db->from('ums_category');
		$query = $this->db->get();
		$query->num_rows();
		if ($query->num_rows()>0){
			return $query->result();
		}
		else{
			return false;
		}
	}

	function selectInsurance(){
		$this->db->select('*');
		$this->db->from('ums_ubwishingizi');
		$query = $this->db->get();
		$query->num_rows();
		if ($query->num_rows()>0){
			return $query->result();
		}
		else{
			return false;
		}
	}

	function selectFamily(){
		$this->db->select('*');
		$this->db->from('ums_leaders');
		$query = $this->db->get();
		$query->num_rows();
		if ($query->num_rows()>0){
			return $query->result();
		}
		else{
			return false;
		}
	}
	function selectAkagoroba(){
		$this->db->select('*');
		$this->db->from('ums_parent_evening');
		$query = $this->db->get();
		$query->num_rows();
		if ($query->num_rows()>0){
			return $query->result();
		}
		else{
			return false;
		}
	}

	function selectFamily1($id){
		$this->db->select('*');
		$this->db->from('ums_leaders');
		$this->db->where('ldr_leader_id', $id);
		$query = $this->db->get();
		$query->num_rows();
		if ($query->num_rows()>0){
			return $query->result();
		}
		else{
			return false;
		}
	}

	function selectFamilyDetails($id){
		$this->db->select('*');
		$this->db->from('ums_members');
		$this->db->join('ums_leaders', 'mbr_leader_id = ldr_leader_id');
		$this->db->where('mbr_leader_id', $id);
		$query = $this->db->get();
		$query->num_rows();
		if ($query->num_rows()>0){
			return $query->result();
		}
		else{
			return false;
		}
	}

	function selectPeople($id){
		$this->db->select('*');
		$this->db->from('ums_leaders');
		$this->db->where('ldr_gender', $id);
		$query = $this->db->get();

		if ($query->num_rows()>0){
			return $query->result();
			return $query->num_rows();
		}
		else{
			return false;
		}
	}

	function selectYouth(){
		$this->db->select('*,TIMESTAMPDIFF (YEAR, ldr_dob, CURDATE()) AS age');
		$this->db->from('ums_leaders');
		$query = $this->db->get();

		if ($query->num_rows()>0){
			return $query->result();
		}
		else{
			return false;
		}
	}

    function selectAmasibo($village_id){
        $this->db->select('*');
        $this->db->from('ums_isibo');
        $this->db->where('isibo_village_code', $village_id);
        $query = $this->db->get();

        if ($query->num_rows()>0){
            return $query;
        }
        else{
            return null;
        }
    }
    /*Function to select payments*/
    function getIgiceriPayed($village_id, $year, $month){

        $this->db->select('*');
        $this->db->from('ums_leaders');
        $this->db->where('ldr_village_code', $village_id);
        $query = $this->db->get();

        $payed = array();
        $notPayed = array();

        foreach ($query->result() as $row){
            $leader_id = $row->ldr_leader_id;
            $this->db->from('ums_igiceri');
            $this->db->join('ums_leaders', 'igiceri_leader_id = ldr_leader_id');
            $this->db->where('igiceri_leader_id', $leader_id);
            $this->db->where('igiceri_year', $year);
            $this->db->like('igiceri_months', $month);

            $res = $this->db->get();
            if ($res->num_rows()>0){
                $payed = $res->result_array();
            }
            else{
                $this->db->select('*');
                $this->db->from('ums_leaders');
                $this->db->where('ldr_leader_id', $leader_id);
                $res2 = $this->db->get();
                $notPayed = $res2->result_array();

            }
        }
        return array($payed, $notPayed);
    }
	function getIsukuPayed($village_id, $year, $month){

        $this->db->select('*');
        $this->db->from('ums_leaders');
        $this->db->where('ldr_village_code', $village_id);
        $query = $this->db->get();

        $payed = array();
        $notPayed = array();

        foreach ($query->result() as $row){
            $leader_id = $row->ldr_leader_id;
            $this->db->from('ums_isuku');
            $this->db->join('ums_leaders', 'isuku_leader_id = ldr_leader_id');
            $this->db->where('isuku_leader_id', $leader_id);
            $this->db->where('isuku_year', $year);
            $this->db->like('isuku_months', $month);

            $res = $this->db->get();
            if ($res->num_rows()>0){
                $payed = $res->result_array();
            }
            else{
                $this->db->select('*');
                $this->db->from('ums_leaders');
                $this->db->where('ldr_leader_id', $leader_id);
                $res2 = $this->db->get();
                $notPayed = $res2->result_array();

            }
        }
        return array($payed, $notPayed);
    }
	function getUmutekanoPayed($village_id, $year, $month){

        $this->db->select('*');
        $this->db->from('ums_leaders');
        $this->db->where('ldr_village_code', $village_id);
        $query = $this->db->get();

        $payed = array();
        $notPayed = array();

        foreach ($query->result() as $row){
            $leader_id = $row->ldr_leader_id;
            $this->db->from('ums_umutekano');
            $this->db->join('ums_leaders', 'umt_leader_id = ldr_leader_id');
            $this->db->where('umt_leader_id', $leader_id);
            $this->db->where('umt_year', $year);
            $this->db->like('umt_months', $month);

            $res = $this->db->get();
            if ($res->num_rows()>0){
                $payed = $res->result_array();
            }
            else{
                $this->db->select('*');
                $this->db->from('ums_leaders');
                $this->db->where('ldr_leader_id', $leader_id);
                $res2 = $this->db->get();
                $notPayed = $res2->result_array();

            }
        }
        return array($payed, $notPayed);
    }

	function saveFile($pic){

		$data = array(
			'id' =>null,
			'file' => $pic
		);

		$this->db->insert('test', $data);

	}
}