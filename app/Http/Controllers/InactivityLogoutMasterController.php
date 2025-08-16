<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BusinessSetting;
use Artisan;

class InactivityLogoutMasterController extends Controller
{
    public function __construct() {
        // Staff Permission Check
        // Uncomment and implement permission check if needed
        // $this->middleware('permission:manage-inactivity-logout');
    }

    /**
     * Show the configuration view for the Inactivity Logout Master.
     *
     * @return \Illuminate\View\View
     */
    public function config()
    {
        return view('inactivity_logout_master.config');
    }

    /**
     * Save the configuration settings for Inactivity Logout Master.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function save(Request $request)
    {
        // Update or create business settings
        $this->updateBusinessSettings($request->except('_token'));

        // Clear the cache after updating settings
        Artisan::call('cache:clear');

        flash(translate("Inactivity Logout Master has been updated successfully"))->success();
        return back();
    }

    /**
     * Update or create business settings.
     *
     * @param  array  $params
     * @return void
     */
    protected function updateBusinessSettings(array $params)
    {
        foreach ($params as $key => $setting) {
            $business_settings = BusinessSetting::where('type', $key)->first();

            if ($business_settings !== null) {
                // Update existing setting
                $business_settings->value = $setting;
                $business_settings->save();
            } else {
                // Create new setting
                $business_settings = new BusinessSetting;
                $business_settings->type = $key;
                $business_settings->value = $setting;
                $business_settings->save();
            }
        }
    }
}
