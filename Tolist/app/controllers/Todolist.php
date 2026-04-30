<?php

class Todolist extends Controller {

    public function index() {
        $data['judul'] = 'To-Do List - ToList';
        $data['page']  = 'to-do list'; 

        if (session_status() === PHP_SESSION_NONE) session_start();
        $id_user = $_SESSION['user_id'] ?? 0;

        // Ambil SEMUA todo dari database
        $semua_todo = $this->model('Todo_model')->getTodos($id_user);

        // Siapkan 3 keranjang (array) kosong
        $data['todo'] = [];
        $data['in_progress'] = [];
        $data['done'] = [];

        // Pilah todo sesuai statusnya
        if ($semua_todo) {
            foreach ($semua_todo as $t) {
                if ($t['status'] == 'todo') {
                    $data['todo'][] = $t;
                } elseif ($t['status'] == 'in_progress') {
                    $data['in_progress'][] = $t;
                } elseif ($t['status'] == 'done') {
                    $data['done'][] = $t;
                }
            }
        }

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('todolist/index', $data); 
        $this->view('templates/footer');
    }

    // Menyimpan task baru
    public function tambah() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $id_user = $_SESSION['user_id'];

        if ($this->model('Todo_model')->tambahTodo($_POST, $id_user) > 0) {
            header('Location: ' . BASEURL . 'Todolist/index');
            exit;
        } else {
            header('Location: ' . BASEURL . 'Todolist/index');
            exit;
        }
    }

    // Memindahkan task
    public function pindah($id, $status_baru) {
        if ($this->model('Todo_model')->pindahStatus($id, $status_baru) > 0) {
            header('Location: ' . BASEURL . 'Todolist/index');
            exit;
        } else {
            header('Location: ' . BASEURL . 'Todolist/index');
            exit;
        }
    }

    // Menghapus task
    public function hapus($id) {
        if ($this->model('Todo_model')->hapusTodo($id) > 0) {
            header('Location: ' . BASEURL . 'Todolist/index');
            exit;
        } else {
            header('Location: ' . BASEURL . 'Todolist/index');
            exit;
        }
    }
}
?>