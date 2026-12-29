<?php
declare(strict_types=1);

// Name: Vern Arthur
// Student ID: 22465573
// Question 4: Abstraction

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date)
    {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Total records: " . $count . ". " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if (count($rows) === 0) {
            throw new InvalidArgumentException("There are no rows to export.");
        }

        $columns = array_keys($rows[0]);

        $output = $this->formatHeader($columns) . "\n";
        foreach ($rows as $row) {
            $output = $output . $this->formatRow($row) . "\n";
        }
        $output = $output . $this->formatFooter(count($rows)) . "\n";

        return $output;
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", $row);
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $separator = [];
        foreach ($columns as $column) {
            $separator[] = "---";
        }

        return "# " . $this->title . "\n\n"
            . "| " . implode(" | ", $columns) . " |\n"
            . "| " . implode(" | ", $separator) . " |";
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    protected function formatFooter(int $count): string
    {
        // A blank line first, so the footer is not read as part of the table
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir("output")) {
        mkdir("output");
    }

    $path = "output/" . $basename . "." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));

    return $path;
}