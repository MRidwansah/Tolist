<?php

class Todo_model {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // Mengambil semua To-Do berdasarkan ID User
    public function getTodos($id_user) {
        $this->db->query("SELECT * FROM todos WHERE user_id = :user_id");
        $this->db->bind('user_id', $id_user);
        return $this->db->resultSet();
    }

    // Menambah To-Do baru
    public function tambahTodo($data, $id_user) {
        $this->db->query("INSERT INTO todos (user_id, task, status) VALUES (:user_id, :task, :status)");
        $this->db->bind('user_id', $id_user);
        $this->db->bind('task', $data['task']);
        $this->db->bind('status', $data['status']); // Akan otomatis terisi 'todo', 'in_progress', atau 'done'
        $this->db->execute();
        return $this->db->rowCount();
    }

    // Memindahkan status (misal dari 'todo' ke 'in_progress')
    public function pindahStatus($id, $status_baru) {
        $this->db->query("UPDATE todos SET status = :status WHERE id = :id");
        $this->db->bind('status', $status_baru);
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    // Menghapus To-Do
    public function hapusTodo($id) {
        $this->db->query("DELETE FROM todos WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}
?>