<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Property;
use App\Models\Propietario;
use App\Enums\PaymentStatus;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        // Optimización: Usar una sola consulta con agregaciones
        $payments = Payment::with(['property', 'propietario'])->latest()->get();
        
        // Calcular estadísticas en memoria para evitar múltiples consultas
        $pendientesCount = $payments->where('estado', PaymentStatus::PENDIENTE)->count();
        $vencidosCount = $payments->where('estado', PaymentStatus::VENCIDO)->count();
        $pagadosCount = $payments->where('estado', PaymentStatus::PAGADO)->count();
        $totalPendiente = $payments->where('estado', PaymentStatus::PENDIENTE)->sum('valor');
        $totalPagado = $payments->where('estado', PaymentStatus::PAGADO)->sum('valor_pagado');
        
        return view('payments.index', compact(
            'payments',
            'pendientesCount',
            'vencidosCount',
            'pagadosCount',
            'totalPendiente',
            'totalPagado'
        ));
    }

    public function create()
    {
        $propiedades = Property::where('activo', true)->with('propietarios')->get();
        return view('payments.create', compact('propiedades'));
    }

    public function store(Request $request)
    {
        // Verificar token de formulario para prevenir envíos duplicados
        $formToken = $request->input('form_token');
        if ($formToken && session()->has('form_token_' . $formToken)) {
            return redirect()->route('payments.index')->with('info', 'Este formulario ya fue enviado exitosamente. No se realizó ninguna acción adicional.');
        }

        // Convertir cobro_masivo a boolean
        $cobroMasivo = $request->has('cobro_masivo') && $request->cobro_masivo === 'on';
        $generaInteres = $request->has('genera_interes') && $request->genera_interes === 'on';

        $rules = [
            'concepto' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0.01',
            'fecha_vencimiento' => 'required|date|after:today',
        ];

        // Solo validar property_id si no es cobro masivo
        if (!$cobroMasivo) {
            $rules['property_id'] = 'required|exists:properties,id';
        }

        // Validar campos de interés si genera_interes está marcado
        if ($generaInteres) {
            $rules['tipo_interes'] = 'required|in:monto,porcentaje';
            $rules['valor_interes'] = 'required|numeric|min:0';
        }

        $request->validate($rules);

        // Marcar token como usado
        if ($formToken) {
            session()->put('form_token_' . $formToken, time());
        }

        // Verificar si es cobro masivo
        if ($cobroMasivo) {
            // Obtener todas las propiedades activas con propietario
            $propiedades = Property::where('activo', true)->whereHas('propietarios')->with('propietarios')->get();
            
            if ($propiedades->isEmpty()) {
                return redirect()->back()->with('error', 'No hay propiedades activas con propietario para asignar el cobro masivo.')->withInput();
            }

            $count = 0;
            foreach ($propiedades as $property) {
                $propietario = $property->propietarios->first();
                if ($propietario) {
                    Payment::create([
                        'concepto' => $request->concepto,
                        'valor' => $request->valor,
                        'valor_pagado' => 0,
                        'fecha_vencimiento' => $request->fecha_vencimiento,
                        'estado' => PaymentStatus::PENDIENTE,
                        'property_id' => $property->id,
                        'propietario_id' => $propietario->id,
                        'genera_interes' => $generaInteres,
                        'tipo_interes' => $generaInteres ? $request->tipo_interes : null,
                        'valor_interes' => $generaInteres ? $request->valor_interes : null,
                        'interes_acumulado' => 0,
                    ]);
                    $count++;
                }
            }

            return redirect()->route('payments.index')->with('success', "Cobro masivo creado exitosamente para {$count} propiedades.");
        } else {
            // Cobro individual
            $property = Property::findOrFail($request->property_id);
            if (!$property->activo) {
                return redirect()->back()->with('error', 'No se pueden crear cobros sobre propiedades inactivas.')->withInput();
            }

            $propietario = $property->propietarios->first();
            if (!$propietario) {
                return redirect()->back()->with('error', 'La propiedad no tiene propietario asignado.')->withInput();
            }

            Payment::create([
                'concepto' => $request->concepto,
                'valor' => $request->valor,
                'valor_pagado' => 0,
                'fecha_vencimiento' => $request->fecha_vencimiento,
                'estado' => PaymentStatus::PENDIENTE,
                'property_id' => $request->property_id,
                'propietario_id' => $propietario->id,
                'genera_interes' => $generaInteres,
                'tipo_interes' => $generaInteres ? $request->tipo_interes : null,
                'valor_interes' => $generaInteres ? $request->valor_interes : null,
                'interes_acumulado' => 0,
            ]);

            return redirect()->route('payments.index')->with('success', 'Cobro creado exitosamente.');
        }
    }

    public function show(Payment $payment)
    {
        $payment->load(['property', 'propietario']);
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $propiedades = Property::where('activo', true)->with('propietarios')->get();
        return view('payments.edit', compact('payment', 'propiedades'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'concepto' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0.01',
            'fecha_vencimiento' => 'required|date',
            'valor_pagado' => 'nullable|numeric|min:0',
            'estado' => 'required|in:pendiente,parcial,pagado,vencido,anulado',
        ]);

        $payment->update([
            'concepto' => $request->concepto,
            'valor' => $request->valor,
            'valor_pagado' => $request->valor_pagado ?? 0,
            'fecha_vencimiento' => $request->fecha_vencimiento,
            'estado' => $request->estado,
            'fecha_pago' => $request->estado === PaymentStatus::PAGADO ? now() : null,
        ]);

        return redirect()->route('payments.index')->with('success', 'Cobro actualizado exitosamente.');
    }

    public function destroy($id)
    {
        // Verificar token de formulario para prevenir envíos duplicados
        $formToken = request()->input('form_token');
        if ($formToken && session()->has('form_token_' . $formToken)) {
            return redirect()->route('payments.index')->with('info', 'Este formulario ya fue enviado exitosamente. No se realizó ninguna acción adicional.');
        }

        // Marcar token como usado ANTES de procesar
        if ($formToken) {
            session()->put('form_token_' . $formToken, time());
        }

        // Intentar encontrar y eliminar el pago
        $payment = Payment::find($id);
        if (!$payment) {
            return redirect()->route('payments.index')->with('info', 'Este cobro ya fue eliminado anteriormente.');
        }

        $payment->delete();
        return redirect()->route('payments.index')->with('success', 'Cobro eliminado exitosamente.');
    }
}
