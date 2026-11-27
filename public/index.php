<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\MedicineController;
use App\MedicineRepository;
use Symfony\Component\HttpFoundation\Request;

$request = Request::createFromGlobals();
$repository = new MedicineRepository(__DIR__ . '/../data/medicines.json');
$controller = new MedicineController($repository);

$response = $controller->handle($request);
$response->send();
