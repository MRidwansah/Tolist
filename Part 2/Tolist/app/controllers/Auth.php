<?php

class Auth extends Controller {

    public function login() {
        $data['page'] = 'Login';

        $this->view('templates/header', $data);
        $this->view('auth/login');
        $this->view('templates/footer');
    }

    public function prosesLogin() {
        // Keamanan: Pastikan fungsi ini hanya bisa diakses lewat form (POST), bukan lewat URL langsung (GET)
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            $user = $this->model('Auth_model')->loginAction();

            if( $user ) {
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['is_logged_in'] = true;
                $_SESSION['seed'] = rand(1, 100);

                session_write_close();

                // Redirect ke Home
                header('Location: ' . BASEURL . '/Home/index');
                exit;
            } else {
                // Redirect kembali ke login jika gagal
                header('Location: ' . BASEURL . '/Auth/login');
                exit;
            }

        } else {
            // Jika diakses langsung dari URL, kembalikan ke halaman login
            header('Location: ' . BASEURL . '/Auth/login');
            exit;
        }
    }

    public function regis() {
        $data['page'] = 'Regis';

        $this->view('templates/header', $data);
        $this->view('auth/regis');
        $this->view('templates/footer');
    }

    public function prosesRegis() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            // Cek apakah model berhasil mengeksekusi query registrasi (biasanya mengembalikan angka > 0)
            if( $this->model('Auth_model')->regisAction() > 0 ) {
                // Jika berhasil registrasi, arahkan user ke halaman login
                header('Location: ' . BASEURL . '/Auth/login');
                exit;
            } else {
                // Jika gagal, kembalikan ke halaman registrasi
                header('Location: ' . BASEURL . '/Auth/regis');
                exit;
            }

        } else {
            header('Location: ' . BASEURL . '/Auth/regis');
            exit;
        }
    }

    public function logout() {
        // Cek apakah session sudah dimulai agar tidak terjadi error Notice dari PHP
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        session_unset();
        session_destroy();
        
        header('Location: ' . BASEURL . '/Auth/login');
        exit;
    }

}