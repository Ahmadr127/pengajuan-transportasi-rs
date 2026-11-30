<?php

namespace App\Console\Commands;

use App\Services\FirebaseMessagingService;
use Illuminate\Console\Command;
use Throwable;

class FcmTest extends Command
{
    protected $signature = 'fcm:test
                            {token? : FCM registration token perangkat}
                            {--token= : FCM registration token (alternatif argumen)}
                            {--topic= : Kirim ke topic (contoh: all)}
                            {--title=Test FCM Sipetrans : Judul notifikasi}
                            {--body= : Isi notifikasi (default: pesan uji coba + waktu)}
                            {--data=* : Data kustom format key=value, bisa diulang}
                            {--channel-id= : Android notification channel ID}
                            {--validate-only : Validasi pesan tanpa benar-benar mengirim}
                            {--json : Tampilkan response mentah FCM dalam JSON}';

    protected $description = 'Kirim notifikasi FCM uji coba ke token perangkat atau topic';

    public function handle(FirebaseMessagingService $fcm): int
    {
        $argToken = $this->argument('token');
        $optToken = $this->option('token');

        if ($argToken && $optToken) {
            $this->components->error('Token cukup diisi sekali: sebagai argumen ATAU lewat --token.');

            return Command::INVALID;
        }

        $token = $argToken ?: $optToken;
        $topic = $this->option('topic');

        if ($token && $topic) {
            $this->components->error('Pilih salah satu: token perangkat ATAU --topic, bukan keduanya.');

            return Command::INVALID;
        }

        if (! $token && ! $topic) {
            if (! $this->input->isInteractive()) {
                $this->showUsage();

                return Command::INVALID;
            }

            if ($this->choice('Kirim notifikasi ke', ['Token perangkat', 'Topic'], 0) === 'Token perangkat') {
                $token = trim((string) $this->ask('Masukkan FCM registration token'));

                if ($token === '') {
                    $this->components->error('Token tidak boleh kosong.');

                    return Command::INVALID;
                }
            } else {
                $topic = trim((string) $this->ask('Nama topic', 'all'));

                if ($topic === '') {
                    $this->components->error('Nama topic tidak boleh kosong.');

                    return Command::INVALID;
                }
            }

            $this->newLine();
        }

        $data = $this->parseData($this->option('data'));

        if ($data === null) {
            return Command::INVALID;
        }

        $title = (string) $this->option('title');
        $body = (string) ($this->option('body') ?: 'Uji coba notifikasi dari '.config('app.name').' pada '.now()->format('d/m/Y H:i:s'));
        $validateOnly = (bool) $this->option('validate-only');
        $channelId = $this->option('channel-id');

        $this->components->info('Project Firebase: <info>'.$fcm->projectId().'</info>');
        $this->line('  Target       : <info>'.($token ? $this->maskToken($token) : 'topic:'.$topic).'</info>');
        $this->line('  Judul        : '.$title);
        $this->line('  Isi          : '.$body);

        if ($data !== []) {
            $this->line('  Data         : '.json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        }

        if ($channelId) {
            $this->line('  Channel ID   : '.$channelId);
        }

        if ($validateOnly) {
            $this->components->warn('Mode validate-only: pesan hanya divalidasi, tidak dikirim.');
        }

        $this->newLine();

        try {
            $result = $token
                ? $fcm->sendToToken($token, $title, $body, $data, $validateOnly, $channelId)
                : $fcm->sendToTopic($topic, $title, $body, $data, $validateOnly, $channelId);
        } catch (Throwable $e) {
            $this->components->error($e->getMessage());

            return Command::FAILURE;
        }

        if ($this->option('json')) {
            $this->line(json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

            return Command::SUCCESS;
        }

        if ($validateOnly) {
            $this->components->info('Pesan valid. Tidak ada notifikasi yang dikirim (validate-only).');

            return Command::SUCCESS;
        }

        $messageId = $result['name'] ?? null;

        $this->components->info('Notifikasi berhasil dikirim.');
        $this->line('  Message ID   : <info>'.($messageId ?: '(tidak dikembalikan FCM)').'</info>');

        return Command::SUCCESS;
    }

    /**
     * @param  array<int, string>  $pairs
     * @return array<string, string>|null
     */
    private function parseData(array $pairs): ?array
    {
        $data = [];

        foreach ($pairs as $pair) {
            if (! str_contains($pair, '=')) {
                $this->components->error("Format --data tidak valid: \"{$pair}\". Gunakan key=value.");

                return null;
            }

            [$key, $value] = explode('=', $pair, 2);

            if ($key === '') {
                $this->components->error("Key pada --data tidak boleh kosong: \"{$pair}\".");

                return null;
            }

            $data[$key] = $value;
        }

        return $data;
    }

    private function showUsage(): void
    {
        $this->components->error('Target notifikasi belum ditentukan.');
        $this->newLine();
        $this->line('  Kirim ke perangkat: <info>php artisan fcm:test {token}</info>');
        $this->line('  Kirim ke topic    : <info>php artisan fcm:test --topic=all</info>');
        $this->newLine();
        $this->line('Opsional: --title="..." --body="..." --data="key=value" --channel-id=... --validate-only');
        $this->newLine();
        $this->line('Token perangkat dapat dilihat di log app saat FCM token diterima.');
    }

    private function maskToken(string $token): string
    {
        if (strlen($token) <= 16) {
            return $token;
        }

        return substr($token, 0, 8).'…'.substr($token, -6);
    }
}
