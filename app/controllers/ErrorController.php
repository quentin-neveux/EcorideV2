<?php
class ErrorController
{
    public function notFound(): void
    {
        http_response_code(404);
        $title = "Erreur 404 | EcoRide";
        require __DIR__ . '/../views/404.php';
    }
}
