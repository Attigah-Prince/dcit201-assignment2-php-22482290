<?php
// Name: Attigah Prince Yaw
// Student ID: 22482290
// Question 4
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $names = '| ' . implode(' | ', $columns) . ' |';
        $line = '|' . str_repeat(' --- |', count($columns));

        return "# {$this->title}\n\n$names\n$line";
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        // blank line first, so the footer is not read as part of the table
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
