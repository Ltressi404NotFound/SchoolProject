<?php
    if(isset($_GET['page']) && !empty($_GET['page'])){
        $page = trim($_GET['page']);
    }else{
        $page = 'homes';
    }

    $allpages=scandir('controller/');

    if(in_array($page.'_c.php',$allpages)){
        include_once 'controller/'.$page.'_c.php';
        include_once 'view/'.$page.'_v.php';
    }else{
        echo 'ERROR: 404 PAGE NOT FOUND!';
    }