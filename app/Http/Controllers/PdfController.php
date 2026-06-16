<?php

namespace App\Http\Controllers;

use App\Models\Factura;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    // Generar PDF con todas las facturas
    public function generarFacturas()
    {
        $facturas = Factura::with(['cliente', 'formaPago', 'estado'])->get();
        
        $pdf = Pdf::loadView('pdfs.facturas', compact('facturas'));
        
        return $pdf->download('listado_facturas.pdf');
    }
    
    // Generar PDF de una factura específica
    public function generarFactura($id)
    {
        $factura = Factura::with(['cliente', 'formaPago', 'estado', 'pedido.producto'])->findOrFail($id);
        
        $pdf = Pdf::loadView('pdfs.factura', compact('factura'));
        
        return $pdf->download('factura_' . $factura->folio . '.pdf');
    }
}