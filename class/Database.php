<?php
class Database {
 private mysqli $conn;
 public function __construct() {
  $c=require __DIR__.'/../config.php';
  mysqli_report(MYSQLI_REPORT_ERROR|MYSQLI_REPORT_STRICT);
  $this->conn=new mysqli($c['host'],$c['username'],$c['password'],$c['db_name']);
  $this->conn->set_charset('utf8mb4');
 }
 public function getConnection(): mysqli { return $this->conn; }
 public function getAllArticles(): array {
  return $this->conn->query("SELECT id,judul,kategori,isi,status,created_at FROM artikel ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
 }
 public function getArticle(int $id): ?array {
  $q=$this->conn->prepare("SELECT * FROM artikel WHERE id=?"); $q->bind_param("i",$id); $q->execute();
  $r=$q->get_result()->fetch_assoc(); return $r?:null;
 }
 public function insertArticle(string $j,string $k,string $i,string $s): bool {
  $q=$this->conn->prepare("INSERT INTO artikel(judul,kategori,isi,status) VALUES(?,?,?,?)");
  $q->bind_param("ssss",$j,$k,$i,$s); return $q->execute();
 }
 public function updateArticle(int $id,string $j,string $k,string $i,string $s): bool {
  $q=$this->conn->prepare("UPDATE artikel SET judul=?,kategori=?,isi=?,status=? WHERE id=?");
  $q->bind_param("ssssi",$j,$k,$i,$s,$id); return $q->execute();
 }
 public function deleteArticle(int $id): bool {
  $q=$this->conn->prepare("DELETE FROM artikel WHERE id=?"); $q->bind_param("i",$id); return $q->execute();
 }
 public function findUserByEmail(string $email): ?array {
  $q=$this->conn->prepare("SELECT id,nama,email,password_hash,role FROM users WHERE email=? LIMIT 1");
  $q->bind_param("s",$email); $q->execute(); $r=$q->get_result()->fetch_assoc(); return $r?:null;
 }
 public function registerUser(string $nama,string $email,string $hash): bool {
  $role="user"; $q=$this->conn->prepare("INSERT INTO users(nama,email,password_hash,role) VALUES(?,?,?,?)");
  $q->bind_param("ssss",$nama,$email,$hash,$role); return $q->execute();
 }
 public function getAllUsers(): array {
  return $this->conn->query("SELECT id,nama,email,role,created_at FROM users ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
 }
 public function close(): void { $this->conn->close(); }
}
