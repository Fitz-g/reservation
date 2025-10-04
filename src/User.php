<?php

namespace App;

class User {
    private string $id;
    private string $fullName;

    public function __construct($id, $fullName) {
        $this->id = $id;
        $this->fullName = $fullName;
    }

    public function getFullName() {
        return $this->fullName;
    }

    public function getId() {
        return $this->id;
    }
}