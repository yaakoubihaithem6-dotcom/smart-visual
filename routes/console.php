<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command(
    'serve:lan {--port=8000 : Port HTTP (identique au QR / navigateur)}',
    function () {
        $port = (string) $this->option('port');
        if (! ctype_digit($port) || (int) $port < 1 || (int) $port > 65535) {
            $this->error('Port invalide : '.$port);

            return 1;
        }

        $this->newLine();
        $this->line('  <fg=white;bg=blue> INFO </> Serveur joignable sur le <fg=green>réseau local</> (PC + téléphone / QR).');
        $this->line('  <fg=yellow>→</> Sur ce PC : <fg=cyan>http://127.0.0.1:'.$port.'</>');
        $this->line('  <fg=yellow>→</> Sur le téléphone (même Wi‑Fi) : <fg=cyan>http://VOTRE_IP_WIFI:'.$port.'</>');
        $this->line('  <fg=yellow>→</> Arrêter : <fg=gray>Ctrl+C</>');
        $this->newLine();

        return $this->call('serve', [
            '--host' => '0.0.0.0',
            '--port' => $port,
        ]);
    }
)->purpose('Démarre le serveur de dev sur 0.0.0.0 (téléphone + QR, port 8000 par défaut)');
