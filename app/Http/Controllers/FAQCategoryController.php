<?php

namespace App\Http\Controllers;

use App\Models\FAQCategory;
use Illuminate\Http\Request;
use Str;

class FAQCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index(Request $request)
    {
        $sort_search = null;
        $faq_categories = FAQCategory::orderBy('id', 'desc');
        if ($request->has('search')) {
            $sort_search = $request->search;
            $categories = $faq_categories->where('name', 'like', '%' . $sort_search . '%');
        }
        $faq_categories = $faq_categories->paginate(15);
        return view('backend.faq.categories.index', compact('faq_categories', 'sort_search'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.faq.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $faq_cat = new FAQCategory();
        $faq_cat->name = $request->name;
        $faq_cat->slug = Str::slug($request->name);
        $faq_cat->image = $request->image;
        $faq_cat->save();
        flash(translate('Data has been saved successfully'))->success();
        return redirect()->route('faq-category.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\FAQCategory  $fAQCategory
     * @return \Illuminate\Http\Response
     */
    public function show(FAQCategory $fAQCategory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\FAQCategory  $fAQCategory
     * @return \Illuminate\Http\Response
     */
    public function edit(FAQCategory $fAQCategory)
    {
        return view('backend.faq.categories.edit', compact('fAQCategory'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\FAQCategory  $fAQCategory
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, FAQCategory $fAQCategory)
    {
        $faq_cat = $fAQCategory;
        $faq_cat->name = $request->name;
        $faq_cat->image = $request->image;
        $faq_cat->save();
        flash(translate('Data has been updated successfully'))->success();
        return redirect()->route('faq-category.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\FAQCategory  $fAQCategory
     * @return \Illuminate\Http\Response
     */
    public function destroy(FAQCategory $fAQCategory)
    {
        //
    }
    public function delete(FAQCategory $fAQCategory)
    {
        $fAQCategory->faqs()->delete();
        $fAQCategory->delete();
        flash(translate('Data has been deleted successfully'))->success();
        return redirect()->route('faq-category.index');
    }
}
