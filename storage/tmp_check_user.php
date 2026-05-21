<?php
$host='127.0.0.1';$port=3306;$user='root';$pass='';$db='db_e_commerce';
try{
 $pdo=new PDO("mysql:host={$host};port={$port};dbname={$db}",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
 $stmt=$pdo->prepare("SELECT id,email,name FROM users WHERE email=?");
 $stmt->execute(['admin@gmail.com']);
 $row=$stmt->fetch(PDO::FETCH_ASSOC);
 if($row) echo "FOUND:".json_encode($row)."\n"; else echo "NOTFOUND\n";
}catch(PDOException $e){ echo "ERROR:".$e->getMessage()."\n"; }
