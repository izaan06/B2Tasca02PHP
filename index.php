<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

require_once "Router.php";

// helpers
require_once "helpers/FlashMessages.php";
require_once "helpers/Validator.php";

// Router
$router = new Router();

// Rutes
$router->get("/", "HomeController@index");
$router->get("/tasques", "TaskController@index");
$router->get("/tasques/create", "TaskController@create");
$router->post("/tasques", "TaskController@store");
$router->get("/tasques/{id}/edit", "TaskController@edit");
$router->post("/tasques/{id}", "TaskController@update");
$router->post("/tasques/{id}/delete", "TaskController@delete");

$router->dispatch();
