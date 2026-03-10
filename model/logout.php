<?php
// logout.php
include 'connexion.php';
session_destroy();
header('Location: ../vue/login.php');
