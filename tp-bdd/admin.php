<?php

$role = Role::tryFrom((string) $session->get('role')) ?? Role::User;
if ($role !== Role::Admin) {
    http_response_code(403);    #acces interdit 303 est la redirection à la même page pour PRG
    echo '<h1>Accès refusé</h1>';
    exit;
}