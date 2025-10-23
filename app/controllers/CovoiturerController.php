<?php
require_once __DIR__ . '/../models/Trajet.php';

class CovoiturerController
{
    public function index()
    {
        $model = new Trajet();
        $trajets = $model->getAllTrajets();

        require __DIR__ . '/../views/covoiturer.php';
    }
}
