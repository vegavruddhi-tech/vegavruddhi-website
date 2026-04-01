<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

	function __construct()
	{
		parent::__construct();
		$this->Global = $this->Global_model->getdata();
		$data['modules'] = $this->db->get('modules')->result();
		foreach($data['modules'] as $module)
		{
			$this->Global[$module->table_name] = $this->db->get($module->table_name)->result();
		}
	}

// 	public function form($req)
// 	{
// 		$module = $this->db->get_where('modules', ['table_name' => $req])->row();
// 		if (!$module) show_404();

// 		$fields = json_decode($module->fields);
// 		$data = [];

// 		foreach ($fields as $f) {
// 			$value = trim(strip_tags($this->input->post($f->name)));
// 			if ($f->type == 'file' && !empty($_FILES[$f->name]['name'])) {
// 				$path = './assets/front/images/';
// 				@mkdir($path, 0777, true);
// 				$filename = time().'_'.basename($_FILES[$f->name]['name']);
// 				move_uploaded_file($_FILES[$f->name]['tmp_name'], $path.$filename);
// 				$data[$f->name] = $filename;
// 			} else {
// 				$data[$f->name] = $value;
// 			}
// 		}

// 		$data['status'] = 1;
// 		$this->db->insert($module->table_name, $data);

// 		redirect('thanks');
// 	}

    public function form($req)
    {
    	$module = $this->db->get_where('modules', ['table_name' => $req])->row();
    	if (!$module) show_404();
    
    	$fields = json_decode($module->fields);
    	$data = [];
    	$mail_message = '';
    
    	foreach ($fields as $f) {
    		$value = trim(strip_tags($this->input->post($f->name)));
    
    		if ($f->type == 'file' && !empty($_FILES[$f->name]['name'])) {
    			$path = './assets/front/images/';
    			@mkdir($path, 0777, true);
    			$filename = time().'_'.basename($_FILES[$f->name]['name']);
    			move_uploaded_file($_FILES[$f->name]['tmp_name'], $path.$filename);
    			$data[$f->name] = $filename;
    			$mail_message .= "<br/>".ucfirst($f->name)." - ".$filename;
    		} else {
    			$data[$f->name] = $value;
    			$mail_message .= "<br/>".ucfirst($f->name)." - ".$value;
    		}
    	}
    
    	$data['status'] = 1;
    	$this->db->insert($module->table_name, $data);
    
    	$emailData = [];
    	$emailData['toemail'] = array('lead@gdigitalindia.com', 'gdigitalindialeads@gmail.com', 'vishwasmoorjani02@gmail.com', admin_email);
    	$emailData['subject'] = sitename . " " . ucfirst($module->table_name) . " Enquiry";
    	$emailData['message'] = sitename . " New Enquiry" . $mail_message;
    
    	$this->Global_model->send_mail($emailData);
    
    	redirect('thanks');
    }



	public function index()
	{
		$this->load->view('front/index', $this->Global);
	}
	
	public function about()
	{
		$this->load->view('front/about', $this->Global);
	}
	public function projects()
	{
		$this->load->view('front/projects', $this->Global);
	}
	
	public function services()
	{
		$this->load->view('front/services', $this->Global);
	}

	public function career()
	{
		$this->load->view('front/career', $this->Global);
	}
	
	public function service($slug)
	{
		$this->Global['service'] = $this->db->get_where('services', array('slug' => $slug))->row();
		$this->load->view('front/service-detail', $this->Global);
	}
	
	public function lifewithus()
	{
		$this->load->view('front/life-at-vegavruddhi', $this->Global);
	}
	
	public function lifeat($slug)
	{
		$this->Global['lifeat'] = $this->db->get_where('lifeat', array('slug' => $slug))->row();
		$this->load->view('front/life-at-vegavruddhi-detail', $this->Global);
	}
	
	public function contact()
	{
		$this->load->view('front/contact', $this->Global);
	}
	public function thanks()
	{
		$this->load->view('front/thanks', $this->Global);
	}

	



}
