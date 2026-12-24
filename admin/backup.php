<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/xlsx_export.php';
require_admin();

$type = $_GET['type'] ?? 'db';

if ($type === 'excel_photos') {
    $generators = db()->query("SELECT * FROM generators ORDER BY id ASC")->fetchAll();
    $xlsxBytes = kzm_build_xlsx_with_photos($generators);
    $xlsxName = 'kzm_generators_with_photos_' . date('Y-m-d_His') . '.xlsx';

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $xlsxName . '"');
    header('Content-Length: ' . strlen($xlsxBytes));
    header('Cache-Control: no-store, no-cache, must-revalidate');
    echo $xlsxBytes;
    exit;
}

if (!defined('DB_PATH') || !is_file(DB_PATH)) {
    http_response_code(404);
    exit('Database file not found.');
}

$filename = 'kzm_generators_backup_' . date('Y-m-d_His') . '.db';
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize(DB_PATH));
header('Cache-Control: no-store, no-cache, must-revalidate');
readfile(DB_PATH);
exit;
