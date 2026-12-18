<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
    }

    public function index() {
        $this->load->view('mahasiswa/index');
    }

    public function get_mahasiswa($id) {
        if (!ctype_digit((string) $id)) {
            show_404();
        }

        $mahasiswa = $this->Mahasiswa_model->get_by_id($id);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($mahasiswa));
    }

    public function update() {
        $id = $this->input->post('id');
        $nim = $this->input->post('nim');
        $nama = $this->input->post('nama');
        $email = $this->input->post('email');

        if (!$id || !$nim || !$nama || !$email) {
            $response = [
                'status' => false,
                'pesan' => 'Semua data wajib diisi!'
            ];
        } else {
            $data = [
                'nim' => $nim,
                'nama' => $nama,
                'email' => $email
            ];

            $hasil = $this->Mahasiswa_model->update_data($id, $data);

            $response = [
                'status' => $hasil,
                'pesan' => $hasil ? 'Data berhasil diperbarui!' : 'Gagal memperbarui data.'
            ];
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }
}