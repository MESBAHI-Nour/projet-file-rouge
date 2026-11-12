<?php
require_once __DIR__ . "/BaseService.php";
require_once __DIR__ . "/../dao/PhotographeDAO.php";

class PhotographeService extends BaseService {
    private PhotographeDAO $photographeDao;

    public function __construct() {
        $this->photographeDao = new PhotographeDAO();
    }

    public function listerPhotographes(): array {
        $items = $this->photographeDao->AfficherTous();
        $data = [];
        foreach ($items as $item) {
            $data[] = $item->toArray();
        }
        http_response_code(200);
        return $data;
    }
}

