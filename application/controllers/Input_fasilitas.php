<?php
defined('BASEPATH') OR exit ('no direct script access allowed');

class Input_fasilitas extends CI_Controller{
    public function __construct() 
    {
        parent::__construct();
        $this->load->model('fasilitas_model');
    }
    public function index()
    {
        $data['title']='Input_fasilitas';
        $data['input_fasilitas']= $this->fasilitas_model->get_data('input_fasilitas')->result();
        $this->load->view('template/header',$data); 
        $this->load->view('template/sidebar',$data);
        $this->load->view('input_fasilitas',$data);
        $this->load->view('template/footer');
    }
    public function tambah()
    {
        $data['title']='Tambah fasilitas';
        $this->load->view('template/header',$data); 
        $this->load->view('template/sidebar',$data);
        $this->load->view('tambah_input_fasilitas',$data);
        $this->load->view('template/footer');
    }
    public function tambah_aksi()
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
           $this->tambah();
        } else {
            $data = array(
                'kode_barang' => $this->input->post('kode_barang'),
                'nama_barang' => $this->input->post('nama_barang'),
                'jumlah' => $this->input->post('jumlah'),
                'kondisi_barang' => $this->input->post('kondisi_barang'),
                'kode_kamar' => $this->input->post('kode_kamar'),
            );
            $this->fasilitas_model->insert_data($data,'input_fasilitas');
            $this->session->set_flashdata('pesan','<div class="alert alert-warning alert-dismissible fade show" role="alert">
            Data Berhasil Ditambahkan!<button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
                </button>
                </div>');
                redirect('input_fasilitas');
        }
    }
    public function _rules()
    {
        $this->form_validation->set_rules('kode_barang','Kode Barang','required',array(
            'required'=>'%s harus diisi !!'
        ));
        $this->form_validation->set_rules('nama_barang','Nama Barang','required',array(
            'required'=>'%s harus diisi !!'
        ));
        $this->form_validation->set_rules('jumlah','Jumlah','required',array(
            'required'=>'%s harus diisi !!'
        ));
        $this->form_validation->set_rules('kondisi_barang','Kondisi Barang','required',array(
            'required'=>'%s harus diisi !!'
        ));
        $this->form_validation->set_rules('kode_kamar','Kode kamar','required',array(
            'required'=>'%s harus diisi !!'
        ));
    }
}