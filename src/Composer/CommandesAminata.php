<?php

namespace App\Composer;

class CommandesAminata
{
    public static function makeEntity(): void
    {
        $descriptors = [
            0 => STDIN,
            1 => STDOUT,
            2 => STDERR,
        ];

        $process = proc_open('php bin/console make:entity', $descriptors, $pipes);

        if (is_resource($process)) {
            proc_close($process);
        }
    }
}