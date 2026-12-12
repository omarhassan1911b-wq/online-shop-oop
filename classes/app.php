<?php
require_once __DIR__ . '/../classes/Str.php';
require_once 'Products.php';
require_once 'Image.php';
require_once __DIR__ . '/../classes/Request.php';
require_once __DIR__ . '/Session.php';
require_once __DIR__ . '/Validation.php';
use Requests\Request;
use ClassProducts\Products;
use Sessions\Session;
use Validations\Validation;
$products=new Products();
$request=new Request();
$session=new Session();
$validation=new Validation();
