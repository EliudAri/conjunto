<?php

namespace App\Console\Commands;

use App\Models\Payment;
use Illuminate\Console\Command;

class ApplyInterestToOverduePayments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payments:apply-interest';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Aplica intereses por mora a los pagos vencidos que tienen configurada la generación de intereses';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Iniciando aplicación de intereses por mora...');

        // Obtener pagos pendientes que generan intereses y están vencidos
        $payments = Payment::where('genera_interes', true)
            ->where('estado', '!=', \App\Enums\PaymentStatus::PAGADO)
            ->where('fecha_vencimiento', '<', now())
            ->get();

        $count = 0;
        $totalInterest = 0;

        foreach ($payments as $payment) {
            $payment->aplicarInteres();
            $count++;
            $totalInterest += $payment->interes_acumulado;
            
            $this->line("Pago ID {$payment->id}: Interés aplicado - {$payment->interes_acumulado}");
        }

        $this->info("Intereses aplicados a {$count} pagos.");
        $this->info("Total de intereses acumulados: {$totalInterest}");

        return Command::SUCCESS;
    }
}
