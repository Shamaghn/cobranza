<?php
require_once 'config/database.php';
require_once 'models/EventLog.php';

class SomeController {
    private $db;
    private $eventLog;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->eventLog = new EventLog($this->db);
    }

    public function someAction() {
        // Lógica de tu acción aquí

        // Registrar un evento
        $this->eventLog->event_type = 'INFO';
        $this->eventLog->event_description = 'Descripción del evento que ocurrió';
        $this->eventLog->create();
    }
}
