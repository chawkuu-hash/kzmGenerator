<?php
require_once __DIR__ . '/../includes/db.php';
require_admin();

$type = $_GET['type'] ?? 'db';

/**
 * Build a ZIP binary in pure PHP (works with or without ext-zip).
 */
function build_zip_bytes(array $files): string
{
    if (class_exists('ZipArchive')) {
        $tmpZip = tempnam(sys_get_temp_dir(), 'kzmzip_');
        $zip = new ZipArchive();
        if ($zip->open($tmpZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            foreach ($files as $name => $content) {
                $zip->addFromString($name, $content);
            }
            $zip->close();
            $bytes = file_get_contents($tmpZip);
            @unlink($tmpZip);
            if ($bytes !== false) {
                return $bytes;
            }
        }
    }

    $localData = '';
    $centralDir = '';
    $offset = 0;
    $count = 0;

    foreach ($files as $name => $data) {
        $name = str_replace('\\', '/', $name);
        $uncLen = strlen($data);
        $crc = crc32($data);
        $hasDeflate = function_exists('gzdeflate');
        $zData = $hasDeflate ? gzdeflate($data, 6) : $data;
        $method = $hasDeflate ? 8 : 0;
        $compLen = strlen($zData);
        $nameLen = strlen($name);

        $localHeader = pack(
            'VvvvvvVVVvv',
            0x04034b50, 20, 0x0800, $method, 0, 0, $crc, $compLen, $uncLen, $nameLen, 0
        ) . $name;

        $localData .= $localHeader . $zData;

        $centralHeader = pack(
            'VvvvvvvVVVvvvvvVV',
            0x02014b50, 20, 20, 0x0800, $method, 0, 0, $crc, $compLen, $uncLen,
            $nameLen, 0, 0, 0, 0, 0, $offset
        ) . $name;

        $centralDir .= $centralHeader;
        $offset += strlen($localHeader) + $compLen;
        $count++;
    }

    $eocd = pack('VvvvvVVv', 0x06054b50, 0, 0, $count, $count, strlen($centralDir), $offset, 0);
    return $localData . $centralDir . $eocd;
}

/**
 * Convert column index (0-based) to Excel column letters (A, B, ..., AA).
 */
function xlsx_col_letter(int $idx): string
{
    $letter = '';
    $idx++;
    while ($idx > 0) {
        $mod = ($idx - 1) % 26;
        $letter = chr(65 + $mod) . $letter;
        $idx = intdiv($idx - 1, 26);
    }
    return $letter;
}

/**
 * Escape string for XML text node.
 */
function xml_esc(?string $s): string
{
    $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $s ?? '');
    return htmlspecialchars($clean, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

/**
 * Build a real .xlsx file with embedded generator photos inside cells.
 */
function build_xlsx_with_photos(array $generators): string
{
    $headers = [
        'Photo', 'ID', 'KZM No', 'Status', 'Listing Type', 'Brand', 'Country', 'Model', 'Serial No',
        'Rated KVA', 'Rated KW', 'Phase', 'Rated Current', 'Frequency',
        'Engine Brand', 'Engine Model', 'HP', 'RPM', 'Fuel Tank', 'Fuel Consumption',
        'Price', 'Rental/Day', 'Rental/Month',
        'Aircon 1HP', 'Aircon 1.5HP', 'Aircon 2HP', 'Aircon 2.5HP', 'Aircon 3HP',
        'Motor 1HP', 'Motor 1.5HP', 'Motor 2HP', 'Motor 2.5HP', 'Motor 3HP',
        'Appliances'
    ];

    $files = [];
    $mediaExts = [];
    $drawingAnchors = [];
    $drawingRels = [];
    $imgIndex = 0;

    // Build worksheet rows
    $rowsXml = '';
    // Header row (Row 1)
    $rowsXml .= '<row r="1" ht="28" customHeight="1">';
    foreach ($headers as $cIdx => $hd) {
        $ref = xlsx_col_letter($cIdx) . '1';
        $rowsXml .= '<c r="' . $ref . '" t="inlineStr" s="1"><is><t>' . xml_esc($hd) . '</t></is></c>';
    }
    $rowsXml .= '</row>';

    $rowNum = 2;
    foreach ($generators as $g) {
        $gid = (int)$g['id'];
        $coverRel = trim($g['image_path'] ?? '');
        $hasImg = false;

        if ($coverRel !== '') {
            $diskPath = __DIR__ . '/../' . $coverRel;
            if (is_file($diskPath)) {
                $ext = strtolower(pathinfo($diskPath, PATHINFO_EXTENSION));
                $imgBytes = null;
                if ($ext === 'webp' && function_exists('imagecreatefromwebp') && function_exists('imagejpeg')) {
                    $im = @imagecreatefromwebp($diskPath);
                    if ($im) {
                        ob_start();
                        imagejpeg($im, null, 85);
                        $imgBytes = ob_get_clean();
                        imagedestroy($im);
                        $ext = 'jpg';
                    }
                } elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'], true)) {
                    if ($ext === 'jpeg') $ext = 'jpg';
                    $imgBytes = @file_get_contents($diskPath);
                }

                if ($imgBytes !== null && $imgBytes !== false && $imgBytes !== '') {
                    $imgIndex++;
                    $mediaName = 'image' . $imgIndex . '.' . $ext;
                    $files['xl/media/' . $mediaName] = $imgBytes;
                    $mediaExts[$ext] = true;

                    $rId = 'rId' . $imgIndex;
                    $drawingRels[] = '<Relationship Id="' . $rId . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="../media/' . $mediaName . '"/>';

                    $r0 = $rowNum - 1; // 0-based row index for drawing anchor
                    $drawingAnchors[] =
                        '<xdr:twoCellAnchor editAs="oneCell">' .
                          '<xdr:from><xdr:col>0</xdr:col><xdr:colOff>38100</xdr:colOff><xdr:row>' . $r0 . '</xdr:row><xdr:rowOff>38100</xdr:rowOff></xdr:from>' .
                          '<xdr:to><xdr:col>1</xdr:col><xdr:colOff>-38100</xdr:colOff><xdr:row>' . ($r0 + 1) . '</xdr:row><xdr:rowOff>-38100</xdr:rowOff></xdr:to>' .
                          '<xdr:pic>' .
                            '<xdr:nvPicPr>' .
                              '<xdr:cNvPr id="' . $imgIndex . '" name="Gen_' . $gid . '"/>' .
                              '<xdr:cNvPicPr><a:picLocks noChangeAspect="1"/></xdr:cNvPicPr>' .
                            '</xdr:nvPicPr>' .
                            '<xdr:blipFill>' .
                              '<a:blip r:embed="' . $rId . '"/>' .
                              '<a:stretch><a:fillRect/></a:stretch>' .
                            '</xdr:blipFill>' .
                            '<xdr:spPr>' .
                              '<a:xfrm><a:off x="0" y="0"/><a:ext cx="1143000" cy="857250"/></a:xfrm>' .
                              '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom>' .
                            '</xdr:spPr>' .
                          '</xdr:pic>' .
                          '<xdr:clientData/>' .
                        '</xdr:twoCellAnchor>';
                    $hasImg = true;
                }
            }
        }

        $rowHeight = $hasImg ? '78' : '24';
        $rowsXml .= '<row r="' . $rowNum . '" ht="' . $rowHeight . '" customHeight="1">';

        $cells = [
            '', // Col A: embedded photo
            (string)$gid,
            $g['kzm_no'] ?? '',
            $g['status'] ?? '',
            $g['listing_type'] ?? '',
            $g['gen_brand'] ?? '',
            $g['gen_country_make'] ?? '',
            $g['gen_model'] ?? '',
            $g['gen_serial_no'] ?? '',
            $g['rated_kva'] ?? '',
            $g['rated_kw'] ?? '',
            $g['phase_type'] ?? '',
            $g['rated_current'] ?? '',
            $g['frequency'] ?? '',
            $g['eng_brand'] ?? '',
            $g['eng_model'] ?? '',
            $g['eng_horse_power'] ?? '',
            $g['eng_rpm'] ?? '',
            $g['fuel_tank_capacity'] ?? '',
            $g['fuel_consumption'] ?? '',
            $g['price'] ?? '',
            $g['rental_rate_day'] ?? '',
            $g['rental_rate_month'] ?? '',
            $g['aircon_1hp'] ?? '',
            $g['aircon_1_5hp'] ?? '',
            $g['aircon_2hp'] ?? '',
            $g['aircon_2_5hp'] ?? '',
            $g['aircon_3hp'] ?? '',
            $g['motor_1hp'] ?? '',
            $g['motor_1_5hp'] ?? '',
            $g['motor_2hp'] ?? '',
            $g['motor_2_5hp'] ?? '',
            $g['motor_3hp'] ?? '',
            $g['appliances'] ?? '',
        ];

        foreach ($cells as $cIdx => $val) {
            $ref = xlsx_col_letter($cIdx) . $rowNum;
            $rowsXml .= '<c r="' . $ref . '" t="inlineStr" s="2"><is><t>' . xml_esc((string)$val) . '</t></is></c>';
        }
        $rowsXml .= '</row>';
        $rowNum++;
    }

    // Column widths (Col A wide enough for photo)
    $colsXml = '<cols><col min="1" max="1" width="18" customWidth="1"/><col min="2" max="5" width="14" customWidth="1"/><col min="6" max="34" width="16" customWidth="1"/></cols>';

    $drawingTag = $imgIndex > 0 ? '<drawing r:id="rId1"/>' : '';

    $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
        . '<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
        . $colsXml
        . '<sheetData>' . $rowsXml . '</sheetData>'
        . $drawingTag
        . '</worksheet>';

    $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
        . '<fonts count="2">'
        .   '<font><sz val="11"/><name val="Calibri"/></font>'
        .   '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
        . '</fonts>'
        . '<fills count="3">'
        .   '<fill><patternFill patternType="none"/></fill>'
        .   '<fill><patternFill patternType="gray125"/></fill>'
        .   '<fill><patternFill patternType="solid"><fgColor rgb="FF0F2540"/></patternFill></fill>'
        . '</fills>'
        . '<borders count="2">'
        .   '<border><left/><right/><top/><bottom/><diagonal/></border>'
        .   '<border><left style="thin"><color rgb="FFE2E8F0"/></left><right style="thin"><color rgb="FFE2E8F0"/></right><top style="thin"><color rgb="FFE2E8F0"/></top><bottom style="thin"><color rgb="FFE2E8F0"/></bottom></border>'
        . '</borders>'
        . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
        . '<cellXfs count="3">'
        .   '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
        .   '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
        .   '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="center" wrapText="1"/></xf>'
        . '</cellXfs>'
        . '</styleSheet>';

    $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
        . '<sheets><sheet name="Generators" sheetId="1" r:id="rId1"/></sheets>'
        . '</workbook>';

    $workbookRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
        . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
        . '</Relationships>';

    $rootRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
        . '</Relationships>';

    $mimeMap = [
        'jpg'  => 'image/jpeg',
        'png'  => 'image/png',
        'gif'  => 'image/gif',
    ];
    $imgDefaults = '';
    foreach (array_keys($mediaExts) as $ext) {
        if (isset($mimeMap[$ext])) {
            $imgDefaults .= '<Default Extension="' . $ext . '" ContentType="' . $mimeMap[$ext] . '"/>';
        }
    }

    $drawingOverride = $imgIndex > 0
        ? '<Override PartName="/xl/drawings/drawing1.xml" ContentType="application/vnd.openxmlformats-officedocument.drawing+xml"/>'
        : '';

    $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
        . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
        . '<Default Extension="xml" ContentType="application/xml"/>'
        . $imgDefaults
        . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
        . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
        . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
        . $drawingOverride
        . '</Types>';

    $files['[Content_Types].xml'] = $contentTypes;
    $files['_rels/.rels'] = $rootRels;
    $files['xl/workbook.xml'] = $workbookXml;
    $files['xl/_rels/workbook.xml.rels'] = $workbookRels;
    $files['xl/styles.xml'] = $stylesXml;
    $files['xl/worksheets/sheet1.xml'] = $sheetXml;

    if ($imgIndex > 0) {
        $files['xl/worksheets/_rels/sheet1.xml.rels'] = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/drawing" Target="../drawings/drawing1.xml"/>'
            . '</Relationships>';

        $files['xl/drawings/drawing1.xml'] = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<xdr:wsDr xmlns:xdr="http://schemas.openxmlformats.org/drawingml/2006/spreadsheetDrawing" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . implode('', $drawingAnchors)
            . '</xdr:wsDr>';

        $files['xl/drawings/_rels/drawing1.xml.rels'] = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . implode('', $drawingRels)
            . '</Relationships>';
    }

    return build_zip_bytes($files);
}

if ($type === 'excel_photos') {
    $generators = db()->query("SELECT * FROM generators ORDER BY id ASC")->fetchAll();
    $xlsxBytes = build_xlsx_with_photos($generators);
    $xlsxName = 'kzm_generators_with_photos_' . date('Y-m-d_His') . '.xlsx';

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $xlsxName . '"');
    header('Content-Length: ' . strlen($xlsxBytes));
    header('Cache-Control: no-store, no-cache, must-revalidate');
    echo $xlsxBytes;
    exit;
}

// Default: raw SQLite DB backup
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
