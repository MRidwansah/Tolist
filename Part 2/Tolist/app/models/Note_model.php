<?php

class Note_model {
    private $table = 'notes';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllNote () {
        // UPDATE: Hanya ambil catatan dengan status 'publik' agar draf tidak muncul di Home
        $this->db->query("SELECT * FROM " . $this->table . " WHERE status = 'publik' ORDER BY RAND({$_SESSION['seed']})");
        return $this->db->resultSet();
    }

    public function getNote($id) {
        $query = "SELECT notes.*, users.username, courses.course_name 
                  FROM notes
                  JOIN users ON notes.user_id = users.user_id
                  JOIN courses ON notes.course_id = courses.course_id
                  WHERE notes.id = :id";
                  
        $this->db->query($query);
        $this->db->bind('id', $id); 
        return $this->db->single(); 
    }

    // TAMBAHAN: Method baru untuk mengambil catatan berdasarkan user_id dan status (publik/draf)
    public function getNotesByUserAndStatus($user_id, $status) {
        $query = "SELECT notes.*, users.username, courses.course_name 
                  FROM notes
                  JOIN users ON notes.user_id = users.user_id
                  LEFT JOIN courses ON notes.course_id = courses.course_id
                  WHERE notes.user_id = :user_id AND notes.status = :status
                  ORDER BY notes.created_at DESC";
                  
        $this->db->query($query);
        $this->db->bind('user_id', $user_id); 
        $this->db->bind('status', $status); 
        return $this->db->resultSet(); 
    }
}