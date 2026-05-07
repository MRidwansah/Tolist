<?php

class User_model {
    private $table = 'users';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getUserById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE user_id = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function updateProfile($data, $file) {
        $id = $_SESSION['user_id'];
        $username = htmlspecialchars($data['username']);
        $old_image = $data['old_image'];

        // Cek apakah ada file yang diupload
        if ($file['error'] === 4) {
            $profile_picture = $old_image;
        } else {
            $profile_picture = $this->uploadPhoto($file);
            if (!$profile_picture) return false;
            
            // Hapus foto lama jika bukan default
            if ($old_image != 'default.jpg' && file_exists('img/profile/' . $old_image)) {
                unlink('img/profile/' . $old_image);
            }
        }

        $query = "UPDATE users SET username = :username, profile_picture = :pic WHERE user_id = :id";
        $this->db->query($query);
        $this->db->bind('username', $username);
        $this->db->bind('pic', $profile_picture);
        $this->db->bind('id', $id);

        $this->db->execute();
        
        // Update session username agar langsung berubah di navbar
        $_SESSION['username'] = $username;

        return $this->db->rowCount();
    }

    public function uploadPhoto($file) {
        $namaFile = $file['name'];
        $ukuranFile = $file['size'];
        $tmpName = $file['tmp_name'];

        $ekstensiValid = ['jpg', 'jpeg', 'png'];
        $ekstensiFile = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

        if (!in_array($ekstensiFile, $ekstensiValid)) {
            return false;
        }

        if ($ukuranFile > 2000000) { // Max 2MB
            return false;
        }

        $namaFileBaru = uniqid() . '.' . $ekstensiFile;
        
        // Pastikan folder img/profile sudah ada
        if (!is_dir('img/profile')) {
            mkdir('img/profile', 0777, true);
        }

        move_uploaded_file($tmpName, 'img/profile/' . $namaFileBaru);
        return $namaFileBaru;
    }
}