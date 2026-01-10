<?php

/**
 * @file
 */

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../jpgraph/src/jpgraph.php';
require_once __DIR__ . '/../jpgraph/src/jpgraph_pie.php';
require_once __DIR__ . '/../jpgraph/src/jpgraph_pie3d.php';

try {
  $sql = "SELECT r.type, COUNT(b.id) as total 
            FROM bookings b 
            JOIN rooms r ON b.room_id = r.id 
            GROUP BY r.type";
  $stmt = $pdo->query($sql);
  $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
catch (Exception $e) {
  $results = [];
}

$data = [];
$labels = [];

if (count($results) > 0) {
  foreach ($results as $row) {
    $val = intval($row['total']);
    if ($val > 0) {
      $data[] = $val;
      $labels[] = ucfirst($row['type']);
    }
  }
}

$graph = new PieGraph(1200, 350);
$theme_class = new VividTheme();
$graph->SetTheme($theme_class);
$graph->SetShadow();
$graph->SetBox(TRUE);

$graph->title->Set('Distributia Rezervarilor');
$graph->title->SetFont(FF_FONT1, FS_BOLD);
$p1 = new PiePlot3D($data);
$p1->ExplodeSlice(1);
$p1->SetCenter(0.5);
$p1->SetLegends($labels);
$graph->legend->Pos(.088, 0.9);

$graph->Add(aObj: $p1);


$graph->Stroke();
