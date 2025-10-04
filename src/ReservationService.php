<?php 

namespace App;

use DateTime;

class ReservationService {
    private array $reservations = [];
    public function reserver(User $user, Room $room, DateTime $dateDebut, DateTime $dateFin): bool {
        if (!$this->isAvalaible($room, $dateDebut, $dateFin)) {
            echo("La salle est deja prise");
            echo "<br />";
            return false;
        }
        $reservation = new Reservation($user, $room, $dateDebut, $dateFin);
        $this->reservations[] = $reservation;
        echo "Réservation effectuée pour {$room->getName()} du {$dateDebut->format('Y-m-d H:i')} au {$dateFin->format('Y-m-d H:i')}";
        echo "<br />";
        return true;
    }

    private function isAvalaible(Room $room, DateTime $dateDebut, DateTime $dateFin): bool {
        foreach($this->reservations as $reservation) {
            if ($reservation->getSalle()->getId() === $room->getId()) {
                if ($this->dateOverlap($reservation->getDateDebut(), $reservation->getDateFin(), $dateDebut, $dateFin)) {
                    return false;
                }
            }
        }
        return true;
    }

    private function dateOverlap(DateTime $dateDebut1, DateTime $dateFin1, DateTime $dateDebut2, DateTime $dateFin2): bool {
        return $dateDebut1 <= $dateFin2 && $dateFin1 >= $dateDebut2;
    }

    public function listerReservations(): void {
        echo "\n Liste des réservations : \n";
        foreach ($this->reservations as $reservation) {
            echo "- {$reservation->getSalle()->getName()} du {$reservation->getDateDebut()->format('Y-m-d')} au {$reservation->getDateFin()->format('Y-m-d')} par {$reservation->getUser()->getFullName()}\n";
            echo "<br />";
        }
    }
}