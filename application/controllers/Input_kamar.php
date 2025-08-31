<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Input_kamar extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('kamar_model');
    }

    public function index() {
        $data['title'] = 'Input_kamar';
        $data['input_kamar'] = $this->kamar_model->get_data('input_kamar')->result();
        $this->load->view('template/header', $data); 
        $this->load->view('template/sidebar', $data);
        $this->load->view('input_kamar', $data);
        $this->load->view('template/footer');
    }

    public function tambah() {
        $data['title'] = 'Tambah kamar';
        $this->load->view('template/header', $data); 
        $this->load->view('template/sidebar', $data);
        $this->load->view('tambah_input_kamar', $data);
        $this->load->view('template/footer');
    }

    public function tambah_aksi() {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
           $this->tambah();
        } else {
            $data = array(
                'kode_kamar' => $this->input->post('kode_kamar'),
                'jenis_kamar' => $this->input->post('jenis_kamar'),
                'harga_kamar' => $this->input->post('harga_kamar'),
                'kode_hotel' => $this->input->post('kode_hotel'),
            );
            $this->kamar_model->insert_data($data, 'input_kamar');
            $this->session->set_flashdata('pesan', '<div class="alert alert-warning alert-dismissible fade show" role="alert">
            Data Berhasil Ditambahkan!<button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span></button></div>');
            redirect('input_kamar');
        }
    }

    public function edit($id_kamar) {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->index();
        } else {
            $data = array(
                'id_kamar' => $id_kamar,
                'kode_kamar' => $this->input->post('kode_kamar'),
                'jenis_kamar' => $this->input->post('jenis_kamar'),
                'harga_kamar' => $this->input->post('harga_kamar'),
                'kode_hotel' => $this->input->post('kode_hotel'),
            );
            $this->kamar_model->update_data($data, 'input_kamar');
            $this->session->set_flashdata('pesan', '<div class="alert alert-warning alert-dismissible fade show" role="alert">
            Data Berhasil Diubah!<button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span></button></div>');
            redirect('input_kamar');
        }
    }

    public function delete($id) {
        $where = array('id_kamar' => $id);
        $this->kamar_model->delete($where, 'input_kamar');
        $this->session->set_flashdata('pesan', '<div class="alert alert-warning alert-dismissible fade show" role="alert">
        Data Berhasil Dihapus!<button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span></button></div>');
        redirect('input_kamar');
    }

    public function _rules() {
        $this->form_validation->set_rules('kode_kamar', 'Kode Kamar', 'required', array(
            'required' => '%s harus diisi !!'
        ));
        $this->form_validation->set_rules('jenis_kamar', 'Jenis Kamar', 'required', array(
            'required' => '%s harus diisi !!'
        ));
        $this->form_validation->set_rules('harga_kamar', 'Harga Kamar', 'required', array(
            'required' => '%s harus diisi !!'
        ));
        $this->form_validation->set_rules('kode_hotel', 'Kode Hotel', 'required', array(
            'required' => '%s harus diisi !!'
        ));
    }
}
?>
