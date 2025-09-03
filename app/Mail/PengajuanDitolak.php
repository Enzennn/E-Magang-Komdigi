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

class PengajuanDitolak extends Mailable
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
            subject: 'Pemberitahuan Status Pengajuan Magang - KOMDIGI',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.pengajuan-ditolak',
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
        // Generate PDF surat penolakan
        $pdf = Pdf::loadView('pdf.surat-penolakan', ['pengajuan' => $this->pengajuan]);
        $pdfContent = $pdf->output();

        return [
            Attachment::fromData(
                fn() => $pdfContent,
                'Surat_Penolakan_Magang_' . $this->pengajuan->nama_lengkap . '.pdf'
            )->withMime('application/pdf'),
        ];
    }
}