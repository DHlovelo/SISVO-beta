<?php
require_once __DIR__ . '/InstitucionController.php';

class SedeController {
    public function index() {
        (new InstitucionController())->index();
    }
}
