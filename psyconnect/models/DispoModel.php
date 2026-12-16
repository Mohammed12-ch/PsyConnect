<?php

class DispoModel {

    private $pdo;

    public function __construct() {
        $this->pdo = getDB();
    }

    // Ajouter un créneau
    public function ajouter($idPsy, $jour, $heureDebut, $heureFin) {
        $stmt = $this->pdo->prepare(
            "INSERT INTO disponibilite (idPsy, jour, heure_debut, heure_fin) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$idPsy, $jour, $heureDebut, $heureFin]);
    }

    // Supprimer un créneau
    // On vérifie aussi idPsy pour que le psy ne puisse pas supprimer le créneau d'un autre
    public function supprimer($idDispo, $idPsy) {
        $stmt = $this->pdo->prepare(
            "DELETE FROM disponibilite WHERE idDispo = ? AND idPsy = ?"
        );
        $stmt->execute([$idDispo, $idPsy]);
    }

    // Tous les créneaux d'un psy, triés dans l'ordre de la semaine
    // Si aucun créneau → retourne [] (tableau vide)
    // C'est utilisé à la fois dans la page "Disponibilités" du psy
    // et dans la page "Découvrir" du patient
    public function getDisposDuPsy($idPsy) {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM disponibilite
             WHERE idPsy = ?
             ORDER BY FIELD(jour, 'Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche'),
                      heure_debut"
        );
        $stmt->execute([$idPsy]);
        return $stmt->fetchAll(); // Tableau vide [] si aucune dispo
    }
}
