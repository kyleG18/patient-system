<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prescription;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\PrescriptionItem;
use Illuminate\Support\Facades\Http;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

class PrescriptionController extends Controller
{
    public function index()
    {
        $prescriptions = Prescription::with(['patient', 'doctor', 'items'])->latest()->get();
        $patients = Patient::all();
        $doctors = Doctor::all();
        return view('prescriptions.index', compact('prescriptions', 'patients', 'doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required',
            'doctor_id' => 'required',
            'medicines' => 'required|array',
            'medicines.*' => 'required|string',
            'quantities' => 'required|array',
            'quantities.*' => 'required|numeric',
            'instructions' => 'nullable|array',
            'instructions.*' => 'nullable|string'
        ]);

        $prescription = Prescription::create([
            'patient_id' => $request->patient_id,
            'doctor_id' => $request->doctor_id,
            'status' => 'Pending'
        ]);

        $items = [];
        foreach ($request->medicines as $index => $medicineName) {
            if(!empty($medicineName)) {
                $item = PrescriptionItem::create([
                    'prescription_id' => $prescription->id,
                    'medicine_name' => $medicineName,
                    'quantity' => $request->quantities[$index] ?? 1,
                    'instruction' => $request->instructions[$index] ?? null
                ]);
                $items[] = [
                    'medicine_name' => $item->medicine_name,
                    'quantity' => $item->quantity,
                    'instruction' => $item->instruction
                ];
            }
        }

        $prescription->update(['status' => 'Sent']);

        // Send to RabbitMQ
        $this->publishToRabbitMQ($prescription, $items);

        return redirect()->back()->with('success', 'Prescription created and sent to Pharmacy!');
    }

    private function publishToRabbitMQ($prescription, $items)
    {
        try {
            $connection = new AMQPStreamConnection(
                env('RABBITMQ_HOST', 'cougar.rmq.cloudamqp.com'),
                env('RABBITMQ_PORT', 5672),
                env('RABBITMQ_USER', 'efiuducx'),
                env('RABBITMQ_PASSWORD', 'qXoY9_gpoAtSS0VTc7yAJKqc5ZRjtbJU'),
                env('RABBITMQ_VHOST', 'efiuducx')
            );
            $channel = $connection->channel();
            
            $channel->queue_declare('prescription_queue', false, true, false, false);
            
            $data = [
                'hospital_prescription_id' => $prescription->id,
                'patient_name' => $prescription->patient->firstname . ' ' . $prescription->patient->lastname,
                'items' => $items
            ];
            
            $msg = new AMQPMessage(json_encode($data));
            $channel->basic_publish($msg, '', 'prescription_queue');
            
            $channel->close();
            $connection->close();
        } catch (\Exception $e) {
            \Log::error('RabbitMQ Publish Error: ' . $e->getMessage());
        }
    }
}
