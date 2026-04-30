<?php

class Bookmarked extends Controller {

    public function index() {
        $data['judul'] = 'Bookmarked - ToList';
        $data['page']  = 'bookmarked'; 

        // AMBIL DATA DARI DATABASE:
        if (session_status() === PHP_SESSION_NONE) session_start();
        $id_user = $_SESSION['user_id'] ?? 0;

        // Panggil model untuk mengambil daftar catatan yang dibookmark
        $data['catatan_bookmarked'] = $this->model('Bookmarked_model')->getBookmarkedNotes($id_user);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('bookmarked/index', $data);
        $this->view('templates/footer');
    }

    // Method untuk menangani saat tombol bookmark diklik (Simpan Bookmark)
    public function tambah($id_catatan) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        $id_user = $_SESSION['user_id']; 

        if ($this->model('Bookmarked_model')->tambahBookmark($id_user, $id_catatan) > 0) {
            header('Location: ' . BASEURL . 'Home/index');
            exit;
        } else {
            header('Location: ' . BASEURL . 'Home/index');
            exit;
        }
    }

    // Method untuk menangani penghapusan bookmark (Un-Bookmark)
    public function hapus($id_catatan) {
        
        // Baris "die()" sudah dihapus agar kodingan di bawah ini bisa dieksekusi

        if (session_status() === PHP_SESSION_NONE) session_start();
        
        $id_user = $_SESSION['user_id']; 

        // Memanggil fungsi hapusBookmark dari Model
        if ($this->model('Bookmarked_model')->hapusBookmark($id_user, $id_catatan) > 0) {
            // Jika berhasil dihapus, refresh halaman Bookmarked
            header('Location: ' . BASEURL . 'Bookmarked/index');
            exit;
        } else {
            // Jika gagal (misal data tidak ditemukan), tetap kembalikan ke halaman Bookmarked
            header('Location: ' . BASEURL . 'Bookmarked/index');
            exit;
        }
    }
}