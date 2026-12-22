<?php declare(strict_types=1);
// Okley Bless Odai | 22440288 | Question 4

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return $count . ' records - ' . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = $rows === [] ? [] : array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));
        return implode(PHP_EOL, $lines);
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map('strval', array_values($row)));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return '# ' . $this->title . PHP_EOL . $header . PHP_EOL . $separator;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            static fn (mixed $value): string => str_replace('|', '\\|', str_replace("\n", ' ', (string) $value)),
            array_values($row)
        );

        return '| ' . implode(' | ', $values) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}

$rows = [
    ['Student' => 'Ama Mensah', 'Score' => 82],
    ['Student' => 'Kojo Asare', 'Score' => 74],
];

foreach ([new CsvExporter('Lab Scores', '2026-12-22'), new MarkdownExporter('Lab Scores', '2026-12-22')] as $exporter) {
    echo strtoupper($exporter->getFileExtension()) . ' export:' . PHP_EOL;
    echo $exporter->export($rows) . PHP_EOL . PHP_EOL;
}
