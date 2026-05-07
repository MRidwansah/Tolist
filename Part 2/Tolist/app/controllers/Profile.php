<?php

class Profile extends Controller {
    public function index() {
        isLogin();
        $id = $_SESSION['user_id'];
        
        // Mengambil data user
        $data['user'] = $this->model('User_model')->getUserById($id);
        
        // Mengambil data catatan berdasarkan status (Publik dan Draf)
        $data['notes_publik'] = $this->model('Note_model')->getNotesByUserAndStatus($id, 'publik');
        $data['notes_draf']   = $this->model('Note_model')->getNotesByUserAndStatus($id, 'draf');
        
        $data['page'] = 'Profile';

        $this->view('templates/header', $data);
        $this->view('templates/navbar');
        $this->view('templates/sidebar');
        $this->view('profile/index', $data);
        $this->view('templates/footer');
    }

    public function edit() {
        if ($this->model('User_model')->updateProfile($_POST, $_FILES['profile_picture']) > 0) {
            header('Location: ' . BASEURL . 'Profile/index');
            exit;
        } else {
            header('Location: ' . BASEURL . 'Profile/index');
            exit;
        }
    }
}