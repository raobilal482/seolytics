<?php

namespace App\Http\Controllers\Admin\General;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
  public function settings(Request $request)
  {

    if ($request->isMethod('GET')) {
      return view('content.admin.general.settings');
    }
    if ($request->isMethod('POST')) {
      $input = $request->settings;
      // dd($input);

      foreach ($input as $setting_key => $setting_value) {

        // If setting value is empty then for saving it from saving 'null' as a string, deleting it.
        if (empty($setting_value)) {

          $setting = Setting::where('setting_name', $setting_key)->first();

          if ($setting)
            $setting->delete();
        } else {
          Setting::setSetting($setting_key, $setting_value);
        }
      }

      return redirect()->route('authenticated.admin.general.settings')->with('success', 'Settings updated successfully');
    }
  }
}
