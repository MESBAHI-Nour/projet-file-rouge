<?php
header("Content-Type: application/json; charset=utf-8");

$resource = $_GET["resource"] ?? "";
$method = $_SERVER["REQUEST_METHOD"];
$id = isset($_GET["id"]) ? (int)$_GET["id"] : null;
$action = isset($_GET["action"]) ? $_GET["action"] : null;

switch ($resource) {
    case "styles":
        require_once __DIR__ . "/../services/StyleService.php";
        $service = new StyleService();
        if ($method === "GET") {
            echo json_encode($service->listerStyles($id), JSON_UNESCAPED_UNICODE);
        } else if ($method === "POST") {
            echo json_encode($service->ajouterStyle(), JSON_UNESCAPED_UNICODE);
        } else if ($method === "PUT") {
            if ($id === null) {
                http_response_code(422);
                echo json_encode(["erreur" => "Identifiant du style manquant."], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode($service->modifierStyle($id), JSON_UNESCAPED_UNICODE);
            }
        } else if ($method === "DELETE") {
            if ($id === null) {
                http_response_code(422);
                echo json_encode(["erreur" => "Identifiant du style manquant."], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode($service->supprimerStyle($id), JSON_UNESCAPED_UNICODE);
            }
        } else {
            http_response_code(405);
            echo json_encode(["erreur" => "Méthode non autorisée."], JSON_UNESCAPED_UNICODE);
        }
        break;

    case "images":
        require_once __DIR__ . "/../services/ImageService.php";
        $service = new ImageService();
        if ($method === "GET") {
            echo json_encode($service->listerImages($id), JSON_UNESCAPED_UNICODE);
        } else if ($method === "POST") {
            if ($action === null && $id === null) {
                echo json_encode($service->ajouterImage(), JSON_UNESCAPED_UNICODE);
            } else if ($action === "modifier" && $id !== null) {
                echo json_encode($service->modifierImage($id), JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(405);
                echo json_encode(["erreur" => "Action POST invalide."], JSON_UNESCAPED_UNICODE);
            }
        } else if ($method === "PUT") {
            if ($action === "valider" && $id !== null) {
                echo json_encode($service->validerImage($id), JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(405);
                echo json_encode(["erreur" => "Action PUT invalide."], JSON_UNESCAPED_UNICODE);
            }
        } else if ($method === "DELETE") {
            if ($id === null) {
                http_response_code(422);
                echo json_encode(["erreur" => "Identifiant de l'image manquant."], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode($service->supprimerImage($id), JSON_UNESCAPED_UNICODE);
            }
        } else {
            http_response_code(405);
            echo json_encode(["erreur" => "Méthode non autorisée."], JSON_UNESCAPED_UNICODE);
        }
        break;

    case "photographes":
        require_once __DIR__ . "/../services/PhotographeService.php";
        $service = new PhotographeService();
        if ($method === "GET") {
            echo json_encode($service->listerPhotographes(), JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(405);
            echo json_encode(["erreur" => "Méthode non autorisée."], JSON_UNESCAPED_UNICODE);
        }
        break;

    case "licences":
        require_once __DIR__ . "/../services/LicenceService.php";
        $service = new LicenceService();
        if ($method === "GET") {
            echo json_encode($service->listerLicences(), JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(405);
            echo json_encode(["erreur" => "Méthode non autorisée."], JSON_UNESCAPED_UNICODE);
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(["success" => false, "message" => "Ressource introuvable"], JSON_UNESCAPED_UNICODE);
        break;
}

