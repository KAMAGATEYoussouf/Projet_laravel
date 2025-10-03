<?php

namespace App\Http\Controllers;

use App\Models\Configuration;
use App\Models\User;
use App\Models\Employer;
use App\Models\Departement;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AppController extends Controller
{
  public function index()
  {
    $totalDepartements = Departement::all()->count();
    $totalEmployers = Employer::all()->count();
    $totalAdministrateurs = User::all()->count();


    $defaultPaymentDate = null;
    $PaymentNotification = "";
//$appName = Configuration::where('type', 'APP_NAME')->first();

$currentDate = carbon::now()->day;



$defaultPaymentDateQuery = configuration::where('type', 'PAYMENT_DATE')->first();

if ($defaultPaymentDateQuery){
    $defaultPaymentDate = $defaultPaymentDateQuery->value;
   $convertedPaymentDate = intval($defaultPaymentDate);

   if ($currentDate < $convertedPaymentDate){
    $PaymentNotification = "Le paiement doit avoir lieu le " .  $defaultPaymentDate . " de ce mois";
   }else{
    $nextMonth = carbon::now()->addMonth();
    $nextMonthName = $nextMonth->format('F');

    $PaymentNotification = "Le paiement doit avoir lieu le ". $defaultPaymentDate . " du mois de " . $nextMonthName;
   }
}

    return view('dashboard', compact('totalDepartements', 'totalEmployers', 'totalAdministrateurs', 'PaymentNotification'));

  }
}
