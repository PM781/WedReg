<?php
// password for the guest list page
const HOST_PASSWORD = 'google_recommended';


function reply($data, $status = 200)
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
