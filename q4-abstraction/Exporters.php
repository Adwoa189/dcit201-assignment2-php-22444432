<?php
// Name: Agyei Christabel Adwoa | Student ID: 22444432 | Question 4
declare(strict_types=1);

interface Exportable                 // what every exporter can do
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable                  // reusable piece of code
{
    public function stamp(string $date): string { return "Generated on $date"; }
}

abstract class ReportExporter implements Exportable   // can't use "new" on it
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date) {}

    abstract protected function formatHeader(array $columns): string;  // children write these
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count. {$this->stamp($this->date)}";
    }

    final public function export(array $rows): string   // same steps for all
    {
        $lines = [];
        if ($rows !== []) {
            $lines[] = $this->formatHeader(array_keys($rows[0]));  // column names
            foreach ($rows as $row) {
                $lines[] = $this->formatRow($row);
            }
        }
        $lines[] = $this->formatFooter(count($rows));
        return implode("\n", $lines) . "\n";            // join with new lines
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string { return implode(',', $columns); }
    protected function formatRow(array $row): string { return implode(',', $row); }
    public function getFileExtension(): string { return 'csv'; }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return "# {$this->title}\n\n" . $this->formatRow($columns) . "\n"
            . str_repeat('| --- ', count($columns)) . '|';
    }
    protected function formatRow(array $row): string { return '| ' . implode(' | ', $row) . ' |'; }
    protected function formatFooter(int $count): string { return "\n" . parent::formatFooter($count); }
    public function getFileExtension(): string { return 'md'; }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir('output')) mkdir('output');             // make folder if missing
    $path = "output/$basename.{$e->getFileExtension()}";
    file_put_contents($path, $e->export($rows));        // write the file
    return $path;
}