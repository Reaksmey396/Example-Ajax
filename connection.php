<?php
    try{
        $conn = mysqli_connect('127.0.0.1', 'root', '', 'db_ajax_11_12');
    }catch(Exception $th){
        echo $th->getMessage();
    }
?>