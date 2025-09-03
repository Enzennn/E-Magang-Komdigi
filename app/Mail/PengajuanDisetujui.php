<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use App\Models\PengajuanMagang;
use Barryvdh\DomPDF\Facade\Pdf;

class PengajuanDisetujui extends Mailable
{
    use Queueable, SerializesModels;

    public $pengajuan;

    /**
     * Create a new message instance.
     */
    public function __construct(PengajuanMagang $pengajuan)
    {
        $this->pengajuan = $pengajuan;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🎉 Selamat! Pengajuan Magang Anda Disetujui - KOMDIGI',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.pengajuan-disetujui',
            with: [
                'pengajuan' => $this->pengajuan,
                'user' => $this->pengajuan->user,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        // Generate PDF surat persetujuan
        $pdf = Pdf::loadView('pdf.surat-persetujuan', ['pengajuan' => $this->pengajuan]);
        $pdfContent = $pdf->output();

        return [
            Attachment::fromData(
                fn() => $pdfContent,
                'Surat_Persetujuan_Magang_' . $this->pengajuan->nama_lengkap . '.pdf'
            )->withMime('application/pdf'),
        ];
    }
}