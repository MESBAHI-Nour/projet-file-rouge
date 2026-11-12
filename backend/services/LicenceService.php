<?php
require_once __DIR__ . "/BaseService.php";
require_once __DIR__ . "/../dao/LicenceDAO.php";

class LicenceService extends BaseService {
    private LicenceDAO $licenceDao;

    public function __construct() {
        $this->licenceDao = new LicenceDAO();
    }

    public function listerLicences(): array {
        $items = $this->licenceDao->AfficherTous();
        $data = [];
        foreach ($items as $item) {
            $data[] = $item->toArray();
        }
        http_response_code(200);
        return $data;
    }
}

