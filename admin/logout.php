<?php require '_inc.php'; if($_SERVER['REQUEST_METHOD']==='POST'){ check(); $_SESSION=[]; session_destroy(); } go('index.php');
