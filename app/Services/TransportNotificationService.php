<?php

namespace App\Services;

use App\Models\TransportRequest;

/**
 * Komposisi pesan push notification untuk alur pengajuan transportasi.
 */
class TransportNotificationService
{
    public function __construct(private readonly PushNotificationService $push) {}

    public function requestCreated(TransportRequest $tr): void
    {
        $this->push->toAdmins(
            'Pengajuan baru #'.$tr->nomor_pengajuan,
            $this->applicant($tr).' • '.$this->jenisLabel($tr).' • '.$this->schedule($tr),
            $this->data($tr, 'transport_request_created'),
        );
    }

    public function statusChanged(TransportRequest $tr, string $oldStatus): void
    {
        $nomor = $tr->nomor_pengajuan;
        $jenis = $this->jenisLabel($tr);
        $baseData = $this->data($tr, 'transport_request_updated');

        switch ($tr->status) {
            case 'diproses':
                $this->push->toUser(
                    $tr->user,
                    'Pengajuan disetujui',
                    "Pengajuan #{$nomor} ({$jenis}) telah disetujui admin.",
                    $baseData,
                );
                break;

            case 'digunakan':
                $unit = trim(($tr->unit_mobil ?: 'Kendaraan').($tr->plat_nomor ? ' ('.$tr->plat_nomor.')' : ''));
                $driver = $tr->driver?->name ?: '-';

                $this->push->toUser(
                    $tr->user,
                    'Kendaraan ditugaskan',
                    "Pengajuan #{$nomor}: {$unit}, driver {$driver}.",
                    $baseData,
                );

                $this->push->toUser(
                    $tr->driver?->user,
                    'Tugas baru',
                    "Pengajuan #{$nomor} • {$this->applicant($tr)} • {$this->schedule($tr)}",
                    $this->data($tr, 'driver_task_assigned'),
                );
                break;

            case 'tidak_disetujui':
                $reason = $tr->rejection_reason ?: 'Tanpa alasan.';

                $this->push->toUser(
                    $tr->user,
                    $oldStatus === 'diajukan' ? 'Pengajuan ditolak' : 'Pengajuan dibatalkan',
                    "Pengajuan #{$nomor} tidak disetujui. Alasan: {$reason}",
                    $baseData,
                );

                if ($oldStatus === 'digunakan') {
                    $this->push->toUser(
                        $tr->driver?->user,
                        'Tugas dibatalkan',
                        "Pengajuan #{$nomor} dibatalkan. Alasan: {$reason}",
                        $this->data($tr, 'driver_task_cancelled'),
                    );
                }
                break;

            case 'selesai':
                $this->push->toUser(
                    $tr->user,
                    'Perjalanan selesai',
                    "Pengajuan #{$nomor} telah selesai. Terima kasih.",
                    $baseData,
                );
                break;
        }
    }

    public function driverCompleted(TransportRequest $tr): void
    {
        $nomor = $tr->nomor_pengajuan;

        $this->push->toUser(
            $tr->user,
            'Perjalanan selesai',
            "Pengajuan #{$nomor} telah diselesaikan oleh driver.",
            $this->data($tr, 'transport_request_completed'),
        );

        $this->push->toAdmins(
            'Tugas selesai #'.$nomor,
            $this->applicant($tr).' • '.$this->jenisLabel($tr).' telah selesai.',
            $this->data($tr, 'transport_request_completed'),
        );
    }

    public function driverCancelled(TransportRequest $tr): void
    {
        $nomor = $tr->nomor_pengajuan;
        $reason = $tr->rejection_reason ?: 'Tanpa alasan.';

        $this->push->toUser(
            $tr->user,
            'Perjalanan dibatalkan',
            "Pengajuan #{$nomor} dibatalkan oleh driver. Alasan: {$reason}",
            $this->data($tr, 'driver_task_cancelled'),
        );

        $this->push->toAdmins(
            'Tugas dibatalkan #'.$nomor,
            $this->applicant($tr).' • '.$reason,
            $this->data($tr, 'driver_task_cancelled'),
        );
    }

    public function autoRejected(TransportRequest $tr): void
    {
        $this->push->toUser(
            $tr->user,
            'Pengajuan otomatis ditolak',
            "Pengajuan #{$tr->nomor_pengajuan} ditolak otomatis. ".($tr->rejection_reason ?: ''),
            $this->data($tr, 'transport_request_auto_rejected'),
        );
    }

    public function bumped(TransportRequest $tr): void
    {
        $this->push->toUser(
            $tr->user,
            'Pengajuan dialihkan',
            "Pengajuan #{$tr->nomor_pengajuan} dialihkan karena ada pengajuan prioritas.",
            $this->data($tr, 'transport_request_bumped'),
        );
    }

    /**
     * @return array<string, string>
     */
    private function data(TransportRequest $tr, string $type): array
    {
        return [
            'type' => $type,
            'transport_request_id' => (string) $tr->id,
            'nomor_pengajuan' => (string) $tr->nomor_pengajuan,
            'status' => (string) $tr->status,
            'jenis' => (string) $tr->jenis,
        ];
    }

    private function applicant(TransportRequest $tr): string
    {
        return $tr->pemohon_nama
            ?: $tr->user?->full_name
            ?: 'Pemohon';
    }

    private function jenisLabel(TransportRequest $tr): string
    {
        return $tr->jenis === 'ambulance' ? 'Ambulance' : 'Mobil Umum';
    }

    private function schedule(TransportRequest $tr): string
    {
        $tanggal = $tr->tanggal?->format('d/m/Y') ?? '-';
        $jam = $tr->jam ? substr((string) $tr->jam, 0, 5) : '';

        return trim($tanggal.' '.$jam);
    }
}
