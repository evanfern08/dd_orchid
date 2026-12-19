<?php 

/**
 * SharedController Controller
 * @category  Controller / Model
 */
class SharedController extends BaseController{
	
	/**
     * users_Nama_value_exist Model Action
     * @return array
     */
	function users_Nama_value_exist($val){
		$db = $this->GetModel();
		$db->where("Nama", $val);
		$exist = $db->has("users");
		return $exist;
	}

	/**
     * users_Email_value_exist Model Action
     * @return array
     */
	function users_Email_value_exist($val){
		$db = $this->GetModel();
		$db->where("Email", $val);
		$exist = $db->has("users");
		return $exist;
	}

}
