<?php


namespace App\Helpers;

use App\Models\Configuration;

class ConfigHelper{

    public  static function  getAppname()
    {
      $appName = Configuration::where('type', 'APP_NAME')->value('value');
      return $appName;
    }
}



