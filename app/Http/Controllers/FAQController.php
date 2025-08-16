<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\FAQCategory;
use Illuminate\Http\Request;

class FAQController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function all_faq()
    {
        $faqcategories = FAQCategory::with('faqs')->paginate(12);
        $random_faqs = Faq::inRandomOrder()->where('status', 1)->take(4)->get();

        return view('frontend.faq.faq_list', compact('faqcategories','random_faqs'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function faq_category($id)
    {
        $faqcategory = FAQCategory::with('faqs')->find($id);
        $faqcategories = FAQCategory::take(3)->get();
        $allcategories = FAQCategory::all();
        // dd($faqcategories);
        $faqs = $faqcategory->faqs()->paginate(10);
        return view('frontend.faq.faq_category', compact('faqcategory','faqs','faqcategories','allcategories'));
    }

    /**
     * Display faq details.
     *
     * @return \Illuminate\Http\Response
     */

    public function faq_details($id)
    {
        $faq = FAQ::find($id);
        $allcategories = FAQCategory::all();
        $faqs = $faq?->f_a_q_category_id ?  FAQ::where('f_a_q_category_id', $faq?->f_a_q_category_id)->take(5)->get() : [];
        return view('frontend.faq.faq_details', compact('faq','faqs','allcategories'));
    }

    /**
     * Display faq details.
     *
     * @return \Illuminate\Http\Response
     */
    public function faq_search(Request $request)
    {
        $keyword = $request->keyword;
        $allcategories = FAQCategory::all();
        $faqs = FAQ::with('faq_category')->where('question', 'like', '%' . $keyword . '%')->orWhere('answer', 'like', '%' . $keyword . '%')->paginate(15);
        return view('frontend.faq.faq_search', compact('faqs','keyword','allcategories'));

        // $query = $request->input('query');

        // // Modify this query based on your data structure
        // $suggestions = FAQ::where('question', 'like', "%$query%")
        //     ->pluck('question') // Adjust field name based on your database
        //     ->take(5); // Limit to 5 suggestions for simplicity

        // return response()->json($suggestions);

    }

    public function faq_ajax_search(Request $request){
        $keywords = $request->keywords;
        $query = $request->search;
        $search_result = FAQ::with('faq_category')->where('question', 'like', '%' . $keywords . '%')->orWhere('answer', 'like', '%' . $keywords . '%')->get();

        if ( sizeof($search_result) > 0 ) {
            return view('frontend.faq.search', compact('search_result','keywords'));
        }
        return '0';
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $sort_search='';
        $faqs = FAQ::latest();
        if ($request->has('search')){
            $sort_search = $request->search;
            $flash_deals = $faqs->where('question', 'like', '%'.$sort_search.'%')->orWhere('answer', 'like', '%'.$sort_search.'%');
        }
        $faqs = $faqs->paginate(15);

        return view('backend.faq.faq.index', compact('faqs','sort_search'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $faq_categories = FAQCategory::all();
        return view('backend.faq.faq.create', compact('faq_categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $faq = new Faq();
        $faq->f_a_q_category_id = $request->category_id;
        $faq->question = $request->question;
        $faq->answer = $request->answer;
        $faq->save();
        flash(translate('Data has been saved successfully'))->success();
        return redirect()->route('faq.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\FAQ  $fAQ
     * @return \Illuminate\Http\Response
     */
    public function show(FAQ $fAQ)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\FAQ  $fAQ
     * @return \Illuminate\Http\Response
     */
    public function edit(FAQ $fAQ)
    {
        $faq = $fAQ;
        $faq_categories = FAQCategory::all();
        return view('backend.faq.faq.edit', compact('faq_categories','faq'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\FAQ  $fAQ
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, FAQ $fAQ)
    {
        $fAQ->f_a_q_category_id = $request->category_id;
        $fAQ->question = $request->question;
        $fAQ->answer = $request->answer;
        $fAQ->save();
        flash(translate('Data has been updated successfully'))->success();
        return redirect()->route('faq.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\FAQ  $fAQ
     * @return \Illuminate\Http\Response
     */
    public function destroy(FAQ $fAQ)
    {
        $fAQ->delete();
        flash(translate('Data has been deleted successfully'))->success();
        return redirect()->route('faq.index');
    }

    public function update_status(Request $request)
    {
        $fAQ = FAQ::findOrFail($request->id);
        $fAQ->status = $request->status;
        $fAQ->save();

        return 1;
    }
}
