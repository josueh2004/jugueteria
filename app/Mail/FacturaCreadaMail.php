<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Factura;
use App\Models\Cliente;

class FacturaCreadaMail extends Mailable
{
    use Queueable, SerializesModels;

    public $factura;
    public $cliente;

    public function __construct(Factura $factura, Cliente $cliente)
    {
        $this->factura = $factura;
        $this->cliente = $cliente;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nueva Factura Generada - Juguetería Feliz',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mails.factura_creada',
        );
    }

    public function attachments(): array
    {
        // Generar PDF de la factura
        $pdf = Pdf::loadView('pdfs.factura', ['factura' => $this->factura]);
        
        return [
            Attachment::fromData(fn () => $pdf->output(), 'factura_' . $this->factura->folio . '.pdf')
                ->withMime('application/pdf'),
        ];
    }
} 