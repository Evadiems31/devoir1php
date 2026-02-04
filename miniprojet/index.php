<?php

session_start();
$dossierPublic = "http://localhost/miniprojet/public/";
include_once "includes/header.php";
include_once "includes/navbar.php";
include_once "includes/sidebar.php";
require_once "includes/functions.php";

// require_once "traitements/action.php";
// require_once "traitements/add.php";
// require_once "traitements/edit.php";
// require_once "traitements/modifier.php";

// $tasks = getTasks();
// echo "<pre>";
// print_r($tasks);
// echo "</pre>";
$page=isset($_GET['page']) ? $_GET['page'] : 'indexTache';
if(file_exists("pages/$page.php"))
{
    include_once "pages/$page.php";
}
else
{

    include_once "pages/erreur404.php";
}

include_once "includes/footer.php";




?>