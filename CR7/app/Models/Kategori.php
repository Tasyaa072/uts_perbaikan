<?php
class Kategori {
    private $db;

    public function __construct($koneksi) {
        $this->db = $koneksi;
    }

    public function all() {
        return $this->db->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
    }

    public function find($id) {
        return $this->db->query("SELECT * FROM kategori WHERE id = $id");
    }

    public function store($nama) {
        return $this->db->query("INSERT INTO kategori (nama_kategori) VALUES ('$nama')");
    }

    public function update($id, $nama) {
        return $this->db->query("UPDATE kategori SET nama_kategori = '$nama' WHERE id = $id");
    }

    public function delete($id) {
        return $this->db->query("DELETE FROM kategori WHERE id = $id");
    }
}
