<?php
$result = mysqli_query($conn, "SELECT * FROM inquiries ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<style>

body{
    font-family: Arial;
    background:#FFF8F0;
    margin:0;
    padding:0;
}

header{
    background:#F8C8DC;
    color:white;
    padding:20px;
    text-align:center;
}

.container{
    width:90%;
    margin:40px auto;
}

.card{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th, td{
    border:1px solid #ddd;
    padding:12px;
    text-align:left;
}

th{
    background:#D4AF37;
    color:white;
}

tr:nth-child(even){
    background:#f9f9f9;
}

.btn-delete{
    background:red;
    color:white;
    padding:8px 12px;
    text-decoration:none;
    border-radius:5px;
}

.logout{
    display:inline-block;
    margin-top:20px;
    background:#D4AF37;
    color:white;
    padding:10px 20px;
    <textarea name="log" id=""></textarea>
}