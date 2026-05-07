<?php

class Bookmarked_model {
    private $db;

    public function __construct() {
        $this->db = new Database(); 
    }

    // 1. Fungsi untuk menyimpan bookmark baru
    public function tambahBookmark($id_user, $id_catatan) {
        $this->db->query("SELECT * FROM bookmarks WHERE user_id = :user_id AND catatan_id = :catatan_id");
        $this->db->bind('user_id', $id_user);
        $this->db->bind('catatan_id', $id_catatan);
        $this->db->execute();

        if ($this->db->rowCount() > 0) {
            return 0; 
        }

        $this->db->query("INSERT INTO bookmarks (user_id, catatan_id) VALUES (:user_id, :catatan_id)");
        $this->db->bind('user_id', $id_user);
        $this->db->bind('catatan_id', $id_catatan);
        
        $this->db->execute();
        return $this->db->rowCount();
    }

    // 2. Fungsi untuk mengambil data yang sudah dibookmark
    public function getBookmarkedNotes($id_user) {
        $query = "SELECT notes.* FROM bookmarks 
                  JOIN notes ON bookmarks.catatan_id = notes.id 
                  WHERE bookmarks.user_id = :user_id";
                  
        $this->db->query($query);
        $this->db->bind('user_id', $id_user);
        
        return $this->db->resultSet(); 
    }

    // 3. Fungsi untuk menghapus bookmark (Batal Bookmark)
    public function hapusBookmark($id_user, $id_catatan) {
        $query = "DELETE FROM bookmarks WHERE user_id = :user_id AND catatan_id = :catatan_id";
        
        $this->db->query($query);
        $this->db->bind('user_id', $id_user);
        $this->db->bind('catatan_id', $id_catatan);

        $this->db->execute();
        return $this->db->rowCount();
    }
}
?>