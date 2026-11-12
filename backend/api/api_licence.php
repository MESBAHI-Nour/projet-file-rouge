<?php
header("Content-Type: application/json; charset=utf-8");
require_once __DIR__ . "/../services/LicenceService.php";

$service = new LicenceService();
$methode = $_SERVER["REQUEST_METHOD"];

if ($methode === "GET") {
    echo json_encode($service->listerLicences(), JSON_UNESCAPED_UNICODE);
} else {
    http_response_code(405);
    echo json_encode(["erreur" => "Méthode non autorisée."], JSON_UNESCAPED_UNICODE);
}
