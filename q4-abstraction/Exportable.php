<?php
declare(strict_types=1);
// Name: Kingsley Basoah Sarpong | Student ID: 22470783 | Question 4
<?php

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}