<?php

namespace App\Http\Controllers\Admin;

use App\Models\VendorPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Cache;

class VendorPageController extends Controller
{
    public function index() {
        $lang = 'pt';

        return view('backend.website_settings.vendor_page_edit',compact('lang'));
    }

    public function store(Request $request)
    {
        $data = new VendorPage();
        $data->title = $request->title;
        $data->sub_title = $request->sub_title;
        $data->type = $request->type;
        if ($request->button_text) {
            $data->button_text = $request->button_text;
            $data->button_link = $request->button_link;
        }
        if ($request->image) {
            $data->image = $request->image;
        }

        $data->save();

        flash(translate('Vendor Page info Stored successfully'))->success();
        return back();
    }
    public function edit( $id){
      
        $data = VendorPage::find($id);
        return view('admin.vendor.page_edit',compact('data'));
    }
    // public function update(Request $request, $id)
    // {
    //     $data = VendorPage::find($id);
    //     $data->title = $request->title;
    //     $data->sub_title = $request->sub_title;
    //     $data->type = $request->type;
    //     if ($request->button_text) {
    //         $data->button_text = $request->button_text;
    //         $data->button_link = $request->button_link;
    //     }
    //     if ($request->image) {
    //         $data->image = $request->image;
    //     }

    //     $data->save();
    //     flash(translate('Vendor Page info Stored successfully'))->success();
    //     return back();
    // }


    public function update(Request $request)
    {
        foreach ($request->types as $key => $type) {

                $lang = null;
                if (gettype($type) == 'array') {
                    $lang = array_key_first($type);
                    $type = $type[$lang];
                    $vendor_page_data = VendorPage::where('type', $type)->where('lang', $lang)->first();
                } else {
                    $vendor_page_data = VendorPage::where('type', $type)->first();
                }

                if ($vendor_page_data != null) {
                    if (gettype($request[$type]) == 'array') {
                        $vendor_page_data->value = json_encode($request[$type]);
                    } else {
                        $vendor_page_data->value = $request[$type];
                    }
                    $vendor_page_data->lang = $lang;
                    $vendor_page_data->save();
                } else {
                    $vendor_page_data = new VendorPage;
                    $vendor_page_data->type = $type;
                    if (gettype($request[$type]) == 'array') {
                        $vendor_page_data->value = json_encode($request[$type]);
                    } else {
                        $vendor_page_data->value = $request[$type];
                    }
                    $vendor_page_data->lang = $lang;
                    $vendor_page_data->save();
                }

        }

        Cache::forget('vendor_config');

        flash(translate("Vendor Page Data updated successfully"))->success();
        // If the request from a tabs with tab input
        if ($request->has('tab')) {
            return Redirect::to(URL::previous() . "#" . $request->tab);
        }
        return redirect()->back();
    }

}
