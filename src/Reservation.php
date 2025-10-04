<?php 

namespace App;

use DateTime;

class Reservation {
    private User $user;
    private Room $room;
    private DateTime $dateDebut;
    private DateTime $dateFin;

    public function __construct(User $user, Room $room, DateTime $dateDebut, DateTime $dateFin) {
        $this->user = $user;
        $this->room = $room;
        $this->dateDebut = $dateDebut;
        $this->dateFin = $dateFin;
    }

    public function getSalle() {
        return $this->room;
    }

    public function getDateDebut() {
        return $this->dateDebut;
    }

    public function getDateFin() {
        return $this->dateFin;
    }

    public function getUser() {
        return $this->user;
    }
}