<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carrito;
use App\Models\Transaccion;
use App\Models\LoteCafe;
use Illuminate\Support\Facades\DB;

class TransaccionController extends Controller
{
    // Agregar al carrito
    public function agregarAlCarrito(Request $request, $loteId)
    {
        $request->validate([
            'cantidad_kg' => 'required|numeric|min:1',
        ]);

        $lote = LoteCafe::findOrFail($loteId);

        if ($request->cantidad_kg > $lote->peso_disponible) {
            return back()->with('error', 'No hay suficiente disponibilidad. Solo quedan ' . $lote->peso_disponible . ' kg.');
        }

        $itemCarrito = Carrito::where('comprador_id', auth()->id())
            ->where('lote_id', $loteId)
            ->first();

        if ($itemCarrito) {
            $itemCarrito->update(['cantidad_kg' => $itemCarrito->cantidad_kg + $request->cantidad_kg]);
            $mensaje = 'Cantidad actualizada en el carrito';
        } else {
            Carrito::create([
                'comprador_id' => auth()->id(),
                'lote_id'      => $loteId,
                'cantidad_kg'  => $request->cantidad_kg,
            ]);
            $mensaje = 'Lote agregado al carrito';
        }

        $lote->decrement('peso_disponible', $request->cantidad_kg);
        $lote->refresh();
        if ($lote->peso_disponible <= 0) {
            $lote->update(['estado' => 'vendido']);
        }

        return back()->with('success', $mensaje);
    }

    // Ver carrito
    public function verCarrito()
    {
        $items = Carrito::where('comprador_id', auth()->id())
            ->with(['lote.caficultor', 'lote.imagenes'])
            ->get();

        $total = $items->sum(function($item) {
            return $item->subtotal;
        });

        return view('comprador.carrito', compact('items', 'total'));
    }

    // Eliminar del carrito
    public function eliminarDelCarrito($id)
    {
        $item = Carrito::where('comprador_id', auth()->id())->with('lote')->findOrFail($id);

        $lote = $item->lote;
        $lote->increment('peso_disponible', $item->cantidad_kg);

        if ($lote->estado === 'vendido') {
            $lote->update(['estado' => 'disponible']);
        }

        $item->delete();

        return back()->with('success', 'Producto eliminado del carrito');
    }

    // Actualizar cantidad en carrito
    public function actualizarCarrito(Request $request, $id)
    {
        $request->validate([
            'cantidad_kg' => 'required|numeric|min:1',
        ]);

        $item = Carrito::where('comprador_id', auth()->id())->with('lote')->findOrFail($id);
        $lote = $item->lote;
        $diff = $request->cantidad_kg - $item->cantidad_kg;

        if ($diff > 0 && $diff > $lote->peso_disponible) {
            return back()->with('error', 'No hay suficiente disponibilidad. Solo quedan ' . $lote->peso_disponible . ' kg adicionales.');
        }

        $item->update(['cantidad_kg' => $request->cantidad_kg]);

        if ($diff > 0) {
            $lote->decrement('peso_disponible', $diff);
            $lote->refresh();
            if ($lote->peso_disponible <= 0) {
                $lote->update(['estado' => 'vendido']);
            }
        } elseif ($diff < 0) {
            $lote->increment('peso_disponible', abs($diff));
            if ($lote->estado === 'vendido') {
                $lote->update(['estado' => 'disponible']);
            }
        }

        return back()->with('success', 'Cantidad actualizada');
    }

    // Procesar checkout
    public function checkout()
    {
        $items = Carrito::where('comprador_id', auth()->id())
            ->with(['lote.caficultor', 'lote.imagenes'])
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('comprador.carrito')->with('error', 'Tu carrito está vacío');
        }

        $subtotal = $items->sum('subtotal');
        $comision = Transaccion::calcularComision($subtotal);
        $total = $subtotal;

        return view('comprador.checkout', compact('items', 'subtotal', 'comision', 'total'));
    }

    // Confirmar compra
    public function confirmarCompra(Request $request)
    {
        $request->validate([
            'metodo_pago'     => 'required|in:nequi,bancolombia,davivienda,pse,efectivo',
            'referencia_pago' => 'required|string|max:100',
            'comprobante'     => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'notas'           => 'nullable|string|max:500',
            'telefono'        => 'required|string|max:20',
            'documento'       => 'required|string|max:30',
            'direccion'       => 'required|string|max:255',
            'departamento'    => 'nullable|string|max:100',
            'municipio'       => 'nullable|string|max:100',
            'nombre_empresa'  => 'nullable|string|max:150',
            'nit'             => 'nullable|string|max:30',
        ]);

        // Actualizar datos del comprador si venían vacíos
        $buyer = auth()->user();
        $buyer->fill(array_filter([
            'telefono'       => $buyer->telefono    ?: $request->telefono,
            'documento'      => $buyer->documento   ?: $request->documento,
            'direccion'      => $buyer->direccion   ?: $request->direccion,
            'departamento'   => $buyer->departamento ?: $request->departamento,
            'municipio'      => $buyer->municipio   ?: $request->municipio,
            'nombre_empresa' => $buyer->nombre_empresa ?: $request->nombre_empresa,
            'nit'            => $buyer->nit         ?: $request->nit,
        ]))->save();

        DB::beginTransaction();

        try {
            $items = Carrito::where('comprador_id', auth()->id())
                ->with('lote')
                ->get();

            if ($items->isEmpty()) {
                return redirect()->route('comprador.carrito')->with('error', 'Tu carrito está vacío');
            }

            $transacciones = [];

            // Guardar comprobante si fue subido (es opcional)
            $comprobantePath = $request->hasFile('comprobante')
                ? $request->file('comprobante')->store('comprobantes', 'public')
                : null;

            foreach ($items as $item) {
                $precioTotal = $item->cantidad_kg * $item->lote->precio_por_kg;
                $comision = Transaccion::calcularComision($precioTotal);

                $transaccion = Transaccion::create([
                    'codigo_transaccion' => Transaccion::generarCodigo(),
                    'comprador_id'       => auth()->id(),
                    'caficultor_id'      => $item->lote->caficultor_id,
                    'lote_id'            => $item->lote_id,
                    'cantidad_kg'        => $item->cantidad_kg,
                    'precio_por_kg'      => $item->lote->precio_por_kg,
                    'precio_total'       => $precioTotal,
                    'comision_plataforma'=> $comision,
                    'total_caficultor'   => $precioTotal - $comision,
                    'estado'             => 'pendiente',
                    'metodo_pago'        => $request->metodo_pago,
                    'referencia_pago'    => $request->referencia_pago,
                    'comprobante_pago'   => $comprobantePath,
                    'notas_comprador'    => $request->notas,
                    'fecha_confirmacion' => now(),
                ]);

                $transacciones[] = $transaccion;

                // El peso_disponible ya fue descontado al agregar al carrito
                $item->delete();
            }

            DB::commit();

            $ids = collect($transacciones)->pluck('id')->implode(',');
            return redirect()->route('comprador.mis-compras')
                ->with('success', '¡Compra realizada! Descarga tu comprobante desde cada transacción.')
                ->with('nuevas_transacciones', $ids);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al procesar la compra: ' . $e->getMessage());
        }
    }

    // Historial de compras del comprador
    public function misCompras()
    {
        $compras = Transaccion::where('comprador_id', auth()->id())
            ->with(['lote', 'caficultor'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('comprador.mis-compras', compact('compras'));
    }

    // Actualizar estado de una venta (caficultor)
    public function actualizarEstado(Request $request, $id)
    {
        $transaccion = Transaccion::where('caficultor_id', auth()->id())->findOrFail($id);

        $request->validate([
            'estado' => 'required|in:confirmada,en_proceso,completada,cancelada',
        ]);

        $transaccion->estado = $request->estado;

        if ($request->estado === 'completada') {
            $transaccion->fecha_entrega = now();
        }

        $transaccion->save();

        return back()->with('success', 'Estado actualizado correctamente.');
    }

    // Descargar comprobante de compra (PDF)
    public function descargarComprobante($id)
    {
        $transaccion = Transaccion::where('comprador_id', auth()->id())
            ->with(['lote', 'caficultor', 'comprador'])
            ->findOrFail($id);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('comprador.comprobante-pdf', compact('transaccion'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('Comprobante-' . $transaccion->codigo_transaccion . '.pdf');
    }

    // Calificar una compra completada (comprador)
    public function calificar(Request $request, $id)
    {
        $transaccion = Transaccion::where('comprador_id', auth()->id())
            ->where('estado', 'completada')
            ->whereNull('calificacion')
            ->findOrFail($id);

        $request->validate([
            'calificacion'           => 'required|integer|min:1|max:5',
            'comentario_calificacion' => 'nullable|string|max:500',
        ]);

        $transaccion->update([
            'calificacion'           => $request->calificacion,
            'comentario_calificacion' => $request->comentario_calificacion,
        ]);

        return back()->with('success', 'Gracias por tu calificacion. Tu opinion ayuda a otros compradores.');
    }

    // Historial de ventas del caficultor
    public function misVentas()
    {
        $ventas = Transaccion::where('caficultor_id', auth()->id())
            ->with(['lote', 'comprador'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('caficultor.mis-ventas', compact('ventas'));
    }
}