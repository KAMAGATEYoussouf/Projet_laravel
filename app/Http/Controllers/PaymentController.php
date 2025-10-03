<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Payment;
use App\Models\Employer;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Configuration;
use Exception;
use PDF;

class PaymentController extends Controller
{
    public function index(){

        $defaultPaymentDateQuery = Configuration::where('type', 'PAYMENT_DATE')->first();
        $defaultPaymentDate = $defaultPaymentDateQuery->value;
        $convertedPaymentDate = intval($defaultPaymentDate);
        $today = date('d');

        $isPaymentDay = false;
        if($today == $convertedPaymentDate){
            $isPaymentDay = true;
        }

        $payments = Payment::latest()->orderBy('id','desc')->paginate(10);
        return view('paiements.index', compact('payments', 'isPaymentDay'));
    }
    public function initPayment(){
    $monthMapping = [ 'JANUARY' => 'JANVIER',
    'FEBRUARY'=>'FEVRIER',
    'MARCH'=> 'MARS',
    'APRIL'=>  'AVRIL',
     'MAY'=> 'MAI',
    'JUNE'=>  'JUIN',
    'JULY'=>  'JUILLET',
     'AUGUST'=> 'AOUT',
     'SEPTEMBER'=> 'SEPTEMBRE',
    'OCTOBER'=>  'OCTOBRE',
    'NOVEMBER'=>  'NOVEMBRE',
    'DECEMBER'=>  'DECEMBRE'];

    $currenMonth = strtoupper(Carbon::now()->formatlocalized('%B'));
//Mois en cour en français
    $currenMonthINFrench = $monthMapping[$currenMonth] ?? '';
//Année en cours

$currenyear = Carbon::now()->format('Y');

//Simuler des paiements pour tous les dans le mois en cour.
//Les paiements concerne les employers qui n'ont pas encore été payer dans le moi actuel


//Recuperer la liste des employers qui n'ont pas èté payer pour le mois en cours
$employers = Employer::whereDoesntHave('payments', function($query) use ($currenMonthINFrench, $currenyear){
$query->where('month', '=', $currenMonthINFrench)->where('year', '=', $currenyear);
})->get();

if($employers->count() ==0){
    return redirect()->back()->with('error_message', 'Tous vos employer ont été payés pour ce mois de ' . $currenMonthINFrench);
}

//Faire les paiements pour ces employers

foreach($employers as $employer){
    $aEtePayer = $employer->payments()->where('month', '=', $currenMonthINFrench)->where('year', '=', $currenyear)->exists();

    if(!$aEtePayer){
        $salaire = $employer->montant_jounalier*31;

        $payment = new Payment([
            'reference'=> strtoupper(Str::random(10)),
            'employer_id'=> $employer->id,
            'amount' =>$salaire,
            'launch_date' =>now(),
            'done_time' => now(),
            'status' => 'SUCCESS',
            'month' =>$currenMonthINFrench,
            'year' => $currenyear
        ]);
        $payment->save();
    }
}

//Rediriger

return redirect()->back()->with('success_message', 'Paiement des employers effectuer pour le mois de ' . $currenMonthINFrench);

    }

    public function downloadInvoice(Payment $payment){
        try {
            $fullPaymentInfo = Payment::with('employer')->find($payment->id);



            
//Generer le PDF

//return view('paiements.facture', compact('fullPaymentInfo'));
$pdf = PDF::loadView('paiements.facture',  compact('fullPaymentInfo'));
return $pdf->download('facture_' . $fullPaymentInfo->employer->nom . '.PDF');
        } catch (Exception $e) {

            throw new Exception("Une erreur est survenue lors du téléchargement de la facture");
        }
    }
}
