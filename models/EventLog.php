<?php
class EventLog {
    private $conn;
    private $table_name = "event_logs";

    public $id;
    public $event_type;
    public $event_description;
    public $event_time;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET event_type=:event_type, event_description=:event_description";

        $stmt = $this->conn->prepare($query);

        $this->event_type = htmlspecialchars(strip_tags($this->event_type));
        $this->event_description = htmlspecialchars(strip_tags($this->event_description));

        $stmt->bindParam(":event_type", $this->event_type);
        $stmt->bindParam(":event_description", $this->event_description);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }
}
