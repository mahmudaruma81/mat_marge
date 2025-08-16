<?php

namespace App\Http\Controllers;

use App\Models\HelpCenterCategory;
use Illuminate\Http\Request;

class HelpCenterCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $help_center_categories = HelpCenterCategory::get();
        return view('backend.website_settings.help_center.categories.index', compact('help_center_categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
        ]);

        $help_center_category = new HelpCenterCategory;
        $help_center_category->name = $request->name;
        $help_center_category->save();

        flash(translate('Help Category has been created successfully'))->success();
        return redirect()->route('website.help-categoreis.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string',
        ]);

        $help_center_category = HelpCenterCategory::findOrFail($id);
        $help_center_category->name = $request->name;
        $help_center_category->save();

        flash(translate('Help Category has been updated successfully'))->success();
        return redirect()->route('website.help-categoreis.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $help_center_category = HelpCenterCategory::findOrFail($id);
        $help_center_category->delete();

        flash(translate('Help Category has been deleted successfully'))->success();
        return redirect()->back();
    }

    public function edit_modal(Request $request)
    {
        $help_center_category = HelpCenterCategory::findOrFail($request->id);
        return view('backend.website_settings.help_center.categories.edit_modal', compact('help_center_category'));
    }
}
