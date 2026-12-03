<?php


date_default_timezone_set('America/Sao_Paulo');


const DB_HOST = 'localhost';
const DB_PORT = '3306';
const DB_NAME = 'habitquest';
const DB_USER = 'root';
const DB_PASS = '';


const BASE_URL = '/habitquest';


const XP_POR_HABITO     = 15;   
const MOEDAS_POR_HABITO = 15;   
const XP_POR_NIVEL      = 100;  


function db()
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log('Erro de conexão: ' . $e->getMessage());
            http_response_code(500);
            exit('Não foi possível conectar ao banco. Verifique config/conexao.php e se o script banco/habitquest.sql foi executado.');
        }
    }
    return $pdo;
}
