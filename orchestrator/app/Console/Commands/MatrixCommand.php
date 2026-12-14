<?php

namespace App\Console\Commands;

use App\Maestro;
use Illuminate\Console\Command;

class MatrixCommand extends Command
{
    protected $signature = 'kits:matrix';

    protected $description = 'Print the kits as a GitHub Actions matrix';

    public function handle(Maestro $maestro): int
    {
        $this->line(json_encode(collect($maestro->kits())->map(fn (array $kit, string $handle) => [
            'kit' => $handle,
            'name' => $kit['name'],
            'repository' => $kit['repository'],
            // The branches the kit is pushed to, separated by spaces. kits.json takes one branch or a list.
            'branches' => implode(' ', (array) $kit['branches']),
            'craft' => $kit['craft'],
            // The database the kit runs on in Tests and craft:update: pgsql unless kits.json says mysql.
            'database' => $kit['database'] ?? 'pgsql',
            // Where the Craft project sits in the build: the folder its skeleton layer is copied into.
            'root' => $maestro->layers($handle)[0]['into'],
            // A database dump the kit is installed from instead of `craft install`, relative to its root.
            'seed' => $kit['seed']['file'] ?? '',
            // Shell commands, run from the root of the build, that build the assets the kit ships.
            'build' => implode(' && ', $kit['build']['commands'] ?? []),
        ])->values()));

        return self::SUCCESS;
    }
}
