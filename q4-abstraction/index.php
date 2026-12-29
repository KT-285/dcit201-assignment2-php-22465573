<?php
declare(strict_types=1);

// Name: Vern Arthur
// Student ID: 22465573
// Question 4: Abstraction - Test

require_once 'classes.php';

$rows = [
    ["Student ID" => "22465573", "Name" => "Vern Arthur", "Course" => "DCIT 201", "Score" => 85],
    ["Student ID" => "22465574", "Name" => "Ama Mensah", "Course" => "DCIT 201", "Score" => 72],
    ["Student ID" => "22465575", "Name" => "Kofi Boateng", "Course" => "DCIT 201", "Score" => 64],
];

$csv = new CsvExporter("DCIT 201 Lab Scores", "2026-12-28");
$markdown = new MarkdownExporter("DCIT 201 Lab Scores", "2026-12-28");

echo "CSV export:\n";
echo $csv->export($rows) . "\n";

echo "Markdown export:\n";
echo $markdown->export($rows) . "\n";

echo "Saved files:\n";
echo saveReport($csv, $rows, "lab-scores") . "\n";
echo saveReport($markdown, $rows, "lab-scores") . "\n";

echo "\nTrying to create an abstract class:\n";
try {
    $report = new ReportExporter("Test", "2026-12-28");
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}