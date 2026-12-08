<?php
// Sa XAMPP: localhost/root. Online: galing sa environment variables ng host.
$conn = mysqli_connect(
    getenv('DB_HOST') ?: 'localhost',
    getenv('DB_USER') ?: 'root',
    getenv('DB_PASS') ?: '',
    getenv('DB_NAME') ?: 'capstone_db',
    (int)(getenv('DB_PORT') ?: 3306)
);
if (!$conn) {
    error_log('DB error: ' . mysqli_connect_error());
    http_response_code(500);
    exit(json_encode(['error' => 'Database unavailable']));
}
