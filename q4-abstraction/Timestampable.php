<?php
// Name: Attigah Prince Yaw
// Student ID: 22482290
// Question 4
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}
