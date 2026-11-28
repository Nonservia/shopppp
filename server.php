<?php

header('Content-Type: application/json; charset=utf-8');
http_response_code(410);

echo json_encode([
    'success' => false,
    'message' => 'Sifariş vermək üçün checkout.php səhifəsindən istifadə edin.',
], JSON_UNESCAPED_UNICODE);
