<?php

namespace App\Http\Controllers;

use App\Models\HelpCenter;
use App\Models\HelpCenterCategory;
use App\Models\HelpCenterLink;
use Illuminate\Http\Request;

class HelpCenterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $help_centers = HelpCenter::orderBy('id', 'desc')->paginate(15);
        return view('backend.website_settings.help_center.questions.index', compact('help_centers'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function help_center(Request $request)
    {
        $query = $request->search;
        if ($query != null) {
            $help_centers = HelpCenter::query();
            $help_centers->where(function ($q) use ($query) {
                foreach (explode(' ', trim($query)) as $word) {
                    $q->where('title', 'like', '%' . $word . '%');
                }
            });
            $help_centers = $help_centers->orderBy('created_at', 'desc')->get();
            return view('frontend.help_center', compact('help_centers', 'query'));
        }
        $help_center_links = HelpCenterLink::get();
        $top_help_centers = HelpCenter::where('is_top', 1)->orderBy('created_at', 'desc')->get();
        $help_center_categories = HelpCenterCategory::get();
        return view('frontend.help_center', compact('help_center_links', 'top_help_centers', 'help_center_categories', 'query'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $help_center_categories = HelpCenterCategory::get();
        return view('backend.website_settings.help_center.questions.create', compact('help_center_categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'help_center_category_id' => 'required|numeric',
            'title' => 'required|string',
            'details' => 'required'
        ]);

        $help_center = new HelpCenter;
        $help_center->help_center_category_id = $request->help_center_category_id;
        $help_center->title = $request->title;
        $help_center->details = $request->details;
        $help_center->save();

        flash(translate('Helps has been created successfully'))->success();
        return redirect()->route('website.help-center.index');
    }

    public function help_center_list(Request $request, $id)
    {
        $query = $request->search;
        $help_center_category = HelpCenterCategory::findOrFail(decrypt($id));
        $help_center_categories = HelpCenterCategory::orderBy('id', 'desc')->where('id', '!=', decrypt($id))->get();
        return view('frontend.help_center_list', compact('help_center_category', 'help_center_categories', 'query'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        $query = $request->search;
        $help_center = HelpCenter::findOrFail(decrypt($id));
        $related_articles = HelpCenter::where('help_center_category_id', $help_center->help_center_category_id)->where('id', '!=', decrypt($id))->get();
        return view('frontend.help_center_details', compact('help_center', 'related_articles', 'query'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $help_center = HelpCenter::findOrFail($id);
        $help_center_categories = HelpCenterCategory::get();
        return view('backend.website_settings.help_center.questions.edit', compact('help_center','help_center_categories'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'help_center_category_id' => 'required|numeric',
            'title' => 'required|string',
            'details' => 'required'
        ]);

        $help_center = HelpCenter::findOrFail($id);
        $help_center->help_center_category_id = $request->help_center_category_id;
        $help_center->title = $request->title;
        $help_center->details = $request->details;
        $help_center->save();

        flash(translate('Helps has been updated successfully'))->success();
        return redirect()->route('website.help-center.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $help_center = HelpCenter::findOrFail($id);
        $help_center->delete();

        flash(translate('Helps has been deleted successfully'))->success();
        return redirect()->back();
    }

    public function details(Request $request)
    {
        $help_center = HelpCenter::findOrFail($request->id);
        return $help_center->details;
    }

    public function update_status(Request $request)
    {
        $help_center = HelpCenter::findOrFail($request->id);
        $help_center->is_top = $request->status;
        $help_center->save();

        return 1;
    }

    public function help_links()
    {
        $help_center_links = HelpCenterLink::get();
        return view('backend.website_settings.help_center.help_links', compact('help_center_links'));
    }

    public function help_links_store(Request $request)
    {
        $request->validate([
            'title' => 'required|array',
            'subtitle' => 'required|array',
            'icon' => 'required|array',
            'url' => 'required|array'
        ]);

        $help_center_links = HelpCenterLink::get();
        if (count($request->title)>5) {
            flash(translate('Maximum 5 elements can be stored'))->error();
            return redirect()->back();
        }
        foreach ($help_center_links as $key => $help_center_link) {
            $help_center_link->delete();
        }
        foreach ($request->title as $key => $title) {
            HelpCenterLink::create([
                'title' => $title,
                'subtitle' => $request->subtitle[$key],
                'icon' => $request->icon[$key],
                'url' => $request->url[$key]
            ]);
        }

        flash(translate('Help Links has been stored successfully'))->success();
        return redirect()->back();
    }
}
