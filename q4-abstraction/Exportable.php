<?php
// Name: Attigah Prince Yaw
// Student ID: 22482290
// Question 4
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
