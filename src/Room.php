<?php 

namespace App;

class Room {
    private $id;
    private $capacity;
    private $name;

    public function __construct($id, $capacity, $name) {
        $this->id = $id;
        $this->capacity = $capacity;
        $this->name = $name;
    }

    public function getName() {
        return $this->name;
    }

    public function getId() {
        return $this->id;
    }
}