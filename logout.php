<?php

//Importa arquivos em /lib e config/db.php
require_once __DIR__ . '/config/init.php';

//Apaga a sessão
session_destroy();

//Redireciona para o login
header('Location: login.php');
