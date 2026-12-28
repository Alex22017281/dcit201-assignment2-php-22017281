<?php
declare(strict_types=1);

// Name: Alexander Yaw Amofah
// Student ID: 22017281
// Question 4: Abstraction (Exportable interface)

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
