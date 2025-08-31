<?php
defined('BASEPATH') OR exit ('no direct script access allowed');

class Input_hotel extends CI_Controller{
    public function __construct() 
    {
        parent::__construct();
        $this->load->model('hotel_model');
    }
    public function index()
    {
        $data['title']='Input_hotel';
        $data['input_hotel']= $this->hotel_model->get_data('input_hotel')->result();
        $this->load->view('template/header',$data); 
        $this->load->view('template/sidebar',$data);
        $this->load->view('input_hotel',$data);
        $this->load->view('template/footer');
    }
    public function tambah()
    {
        $data['title']='Tambah hotel';
        $this->load->view('template/header',$data); 
        $this->load->view('template/sidebar',$data);
        $this->load->view('tambah_input_hotel',$data);
        $this->load->view('template/footer');
    }
    public function tambah_aksi()
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
           $this->tambah();
        } else {
            $data = array(
                'kode_hotel' => $this->input->post('kode_hotel'),
                'nama_hotel' => $this->input->post('nama_hotel'),
                'alamat_hotel' => $this->input->post('alamat_hotel'),
            );
            $this->hotel_model->insert_data($data,'input_hotel');
            $this->session->set_flashdata('pesan','<div class="alert alert-warning alert-dismissible fade show" role="alert">
            Data Berhasil Ditambahkan!<button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
                </button>
                </div>');
                redirect('input_hotel');
        }
    }
    public function _rules()
    {
        $this->form_validation->set_rules('kode_hotel','Kode Hotel','required',array(
            'required'=>'%s harus diisi !!'
        ));
        $this->form_validation->set_rules('nama_hotel','Nama Hotel','required',array(
            'required'=>'%s harus diisi !!'
        ));
        $this->form_validation->set_rules('alamat_hotel','Alamat Hotel','required',array(
            'required'=>'%s harus diisi !!'
        ));
    }
    public function delete($id) {
        $where = array('id_hotel' => $id);
        // Memastikan model sudah terdefinisi
        $this->Hotel_model->delete($where, 'input_hotel');
        
        $this->session->set_flashdata('pesan', '<div class="alert alert-warning alert-dismissible fade show" role="alert">
            Data Sukses Dihapus!<button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        </div>');
        
        redirect('input_hotel');
    }
}