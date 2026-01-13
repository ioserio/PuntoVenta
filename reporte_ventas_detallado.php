<?php
// reporte_ventas_detallado.php
// Exporta ventas detalladas (incluye productos por comprobante) en un rango de fechas

ini_set('display_errors', '0');
ini_set('zlib.output_compression', '0');
if (ob_get_level() === 0) { ob_start(); }
@set_time_limit(0);

require 'vendor/autoload.php';
require 'conexion.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Settings;
use Psr\SimpleCache\CacheInterface;
use DateInterval;
use DateTimeImmutable;

// Opcional: elevar límite de memoria por si el dataset es muy grande
@ini_set('memory_limit', '1024M');

// Implementación simple de PSR-16 cache en disco para celdas (reduce uso de RAM)
class SimpleFileCache implements CacheInterface {
    private string $dir;
    public function __construct(?string $dir = null) {
        $base = $dir ?: sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'phpss_cache';
        $this->dir = rtrim($base, DIRECTORY_SEPARATOR);
        if (!is_dir($this->dir)) { @mkdir($this->dir, 0777, true); }
    }
    private function path(string $key): string { return $this->dir . DIRECTORY_SEPARATOR . sha1($key) . '.cache'; }
    private function ttlToTs(null|int|DateInterval $ttl): int {
        if ($ttl instanceof DateInterval) {
            $dt = new DateTimeImmutable();
            return $dt->add($ttl)->getTimestamp();
        }
        if (is_int($ttl)) return time() + $ttl;
        return 0; // 0 => sin expiración
    }
    public function get(string $key, mixed $default = null): mixed {
        $p = $this->path($key);
        if (!is_file($p)) return $default;
        $d = @file_get_contents($p);
        if ($d === false) return $default;
        $arr = @unserialize($d);
        if (!is_array($arr)) return $default;
        if (!empty($arr['e']) && $arr['e'] < time()) { @unlink($p); return $default; }
        return $arr['v'];
    }
    public function set(string $key, mixed $value, null|int|DateInterval $ttl = null): bool {
        $p = $this->path($key);
        $e = $this->ttlToTs($ttl);
        $d = serialize(['e' => $e, 'v' => $value]);
        return @file_put_contents($p, $d, LOCK_EX) !== false;
    }
    public function delete(string $key): bool { $p = $this->path($key); return !file_exists($p) || @unlink($p); }
    public function clear(): bool {
        if (!is_dir($this->dir)) return true;
        $ok = true;
        foreach (glob($this->dir . DIRECTORY_SEPARATOR . '*.cache') as $f) { if (!@unlink($f)) $ok = false; }
        return $ok;
    }
    public function getMultiple(iterable $keys, mixed $default = null): iterable {
        $out = [];
        foreach ($keys as $k) { $out[$k] = $this->get((string)$k, $default); }
        return $out;
    }
    public function setMultiple(iterable $values, null|int|DateInterval $ttl = null): bool {
        $ok = true;
        foreach ($values as $k => $v) { if (!$this->set((string)$k, $v, $ttl)) $ok = false; }
        return $ok;
    }
    public function deleteMultiple(iterable $keys): bool {
        $ok = true;
        foreach ($keys as $k) { if (!$this->delete((string)$k)) $ok = false; }
        return $ok;
    }
    public function has(string $key): bool {
        $p = $this->path($key);
        if (!is_file($p)) return false;
        $d = @file_get_contents($p);
        if ($d === false) return false;
        $arr = @unserialize($d);
        if (!is_array($arr)) return false;
        if (!empty($arr['e']) && $arr['e'] < time()) { @unlink($p); return false; }
        return true;
    }
}

// Activar cache de celdas en disco para reducir uso de memoria
Settings::setCache(new SimpleFileCache());

$fecha_inicio = isset($_GET['inicio']) ? $_GET['inicio'] : '';
$fecha_fin    = isset($_GET['fin']) ? $_GET['fin'] : '';
if (empty($fecha_inicio) || empty($fecha_fin)) {
    die("Debe especificar parámetros 'inicio' y 'fin'.");
}

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Ventas detalladas');

$headers = [
    'Fecha', 'Código Cliente', 'Nombre Cliente', 'Tipo', 'N° Comprobante',
    'Código Producto', 'Descripción', 'Cantidad', 'Precio Unitario', 'Subtotal'
];
foreach ($headers as $col => $header) {
    $colLetter = Coordinate::stringFromColumnIndex($col + 1);
    $sheet->setCellValue($colLetter . '1', $header);
}
$sheet->getStyle('A1:J1')->getFont()->setBold(true);
// Evitar estilos masivos que consumen mucha memoria/tiempo
// $sheet->getStyle('G2:G1048576')->getAlignment()->setWrapText(true);
$sheet->freezePane('A2');

// Usar el detalle del comprobante directamente para evitar cargas innecesarias
$sql = "
    SELECT 
        v.id AS comprobante_id,
        DATE(v.fecha) AS fecha,
        cli.codigo AS codigo_cliente,
        cli.nombres AS nombre_cliente,
        v.tipo,
        CONCAT(v.serie, '-', LPAD(v.numero, 8, '0')) AS numero_comprobante,
        dp.producto_id AS codigo_producto,
        p.nombre AS descripcion,
        dp.cantidad,
        dp.precio AS precio_unitario,
        (dp.cantidad * dp.precio) AS subtotal
    FROM comprobantes v
    JOIN clientes cli ON v.cliente_id = cli.id
    JOIN detalle_pedidos dp ON dp.pedido_id = v.pedido_id
    LEFT JOIN productos p ON p.id = dp.producto_id
    WHERE DATE(v.fecha) BETWEEN ? AND ?
    ORDER BY v.fecha DESC, v.id DESC, p.nombre ASC
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die('Error al preparar la consulta.');
}
$stmt->bind_param('ss', $fecha_inicio, $fecha_fin);
$stmt->execute();

// Consumir resultados en streaming para no cargar todo en memoria
$stmt->bind_result(
    $r_comprobante_id,
    $r_fecha,
    $r_codigo_cliente,
    $r_nombre_cliente,
    $r_tipo,
    $r_num_comprobante,
    $r_codigo_producto,
    $r_descripcion,
    $r_cantidad,
    $r_precio_unitario,
    $r_subtotal
);

$rowNum = 2;
while ($stmt->fetch()) {
    $tipo = match ($r_tipo) {
        'boleta'  => 'BV',
        'factura' => 'FV',
        default   => strtoupper((string)$r_tipo)
    };
    $sheet->setCellValue('A' . $rowNum, $r_fecha);
    $sheet->setCellValue('B' . $rowNum, $r_codigo_cliente);
    $sheet->setCellValue('C' . $rowNum, $r_nombre_cliente);
    $sheet->setCellValue('D' . $rowNum, $tipo);
    $sheet->setCellValue('E' . $rowNum, $r_num_comprobante);
    $sheet->setCellValue('F' . $rowNum, (int)$r_codigo_producto);
    $sheet->setCellValue('G' . $rowNum, $r_descripcion);
    $sheet->setCellValue('H' . $rowNum, (float)$r_cantidad);
    $sheet->setCellValue('I' . $rowNum, (float)$r_precio_unitario);
    $sheet->setCellValue('J' . $rowNum, (float)$r_subtotal);
    $rowNum++;
}
$stmt->close();

// Ajuste de columnas
$sheet->getColumnDimension('A')->setWidth(12);
$sheet->getColumnDimension('B')->setWidth(16);
$sheet->getColumnDimension('C')->setWidth(28);
$sheet->getColumnDimension('D')->setWidth(8);
$sheet->getColumnDimension('E')->setWidth(20);
$sheet->getColumnDimension('F')->setWidth(14);
$sheet->getColumnDimension('G')->setWidth(50);
$sheet->getColumnDimension('H')->setWidth(12);
$sheet->getColumnDimension('I')->setWidth(14);
$sheet->getColumnDimension('J')->setWidth(16);
$sheet->getStyle('H2:J' . ($rowNum-1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

$writer = new Xlsx($spreadsheet);
$tmp = fopen('php://temp', 'r+');
$writer->save($tmp);
rewind($tmp);
$contents = stream_get_contents($tmp);
fclose($tmp);
while (ob_get_level() > 0) { @ob_end_clean(); }
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="reporte_ventas_detallado.xlsx"');
header('Content-Length: ' . strlen($contents));
header('Cache-Control: max-age=0');
echo $contents;
exit;
