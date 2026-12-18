
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
    }

    // REGISTER
    public function register()
    {
        $this->form_validation->set_rules('name', 'Nama', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[6]');
        $this->form_validation->set_rules('passconf', 'Konfirmasi Password', 'required|trim|matches[password]');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/register');
            return;
        }

        $email = $this->input->post('email', TRUE);

        $user = $this->db->get_where('users', array('email' => $email))->row();

        if ($user) {
            $this->session->set_flashdata('error', 'Email sudah terdaftar!');
            redirect('register');
            return;
        }

        $data = array(
            'name'     => $this->input->post('name', TRUE),
            'email'    => $email,
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT)
        );

        $this->db->insert('users', $data);

        $this->session->set_flashdata('success', 'Registrasi berhasil. Silakan login.');
        redirect('login');
    }

    // LOGIN
    public function login()
    {
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/login');
            return;
        }

        $email = $this->input->post('email', TRUE);
        $password = $this->input->post('password');

        $user = $this->db->get_where('users', array('email' => $email))->row();

        if ($user && password_verify($password, $user->password)) {

            $this->session->sess_regenerate(TRUE);

            $this->session->set_userdata(array(
                'user_id'      => $user->id,
                'user_name'    => $user->name,
                'user_email'   => $user->email,
                'is_logged_in' => TRUE
            ));

            redirect('dashboard');
            return;
        }

        $this->session->set_flashdata('error', 'Email atau password salah!');
        redirect('login');
    }

    // FORGOT PASSWORD
    public function forgot_password()
    {
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/forgot_password');
            return;
        }

        $email = $this->input->post('email', TRUE);
        $user = $this->db->get_where('users', array('email' => $email))->row();

        if (!$user) {
            $this->session->set_flashdata('error', 'Email tidak terdaftar!');
            redirect('forgot-password');
            return;
        }

        $token = bin2hex(random_bytes(32));

        $this->db->where('id', $user->id);
        $this->db->update('users', array(
            'reset_token'      => $token,
            'reset_expires_at' => date('Y-m-d H:i:s', time() + 3600)
        ));

        $this->session->set_flashdata(
            'reset_link',
            site_url('reset-password/' . $token)
        );

        redirect('forgot-password');
    }

    // RESET PASSWORD
    public function reset_password($token)
    {
        $user = $this->db->get_where('users', array('reset_token' => $token))->row();

        if (!$user || $user->reset_expires_at < date('Y-m-d H:i:s')) {
            $this->session->set_flashdata('error', 'Token tidak valid atau kedaluwarsa!');
            redirect('forgot-password');
            return;
        }

        $this->form_validation->set_rules('password', 'Password Baru', 'required|trim|min_length[6]');
        $this->form_validation->set_rules('passconf', 'Konfirmasi Password', 'required|trim|matches[password]');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/reset_password');
            return;
        }

        $this->db->where('id', $user->id);
        $this->db->update('users', array(
            'password'         => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
            'reset_token'      => NULL,
            'reset_expires_at' => NULL
        ));

        $this->session->set_flashdata('success', 'Password berhasil diubah, silakan login.');
        redirect('login');
    }

    // LOGOUT
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }
}
