<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\PageTranslation;


class PageController extends Controller
{
    public function __construct() {
        // Staff Permission Check
        $this->middleware(['permission:add_website_page'])->only('create');
        $this->middleware(['permission:edit_website_page'])->only('edit');
        $this->middleware(['permission:delete_website_page'])->only('destroy');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.website_settings.pages.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $page = new Page;
        $page->title = $request->title;
        if (Page::where('slug', preg_replace('/[^A-Za-z0-9\-]/', '', str_replace(' ', '-', $request->slug)))->first() == null) {
            $page->slug             = preg_replace('/[^A-Za-z0-9\-]/', '', str_replace(' ', '-', $request->slug));
            $page->type             = "custom_page";
            $page->content          = $request->content;
            $page->meta_title       = $request->meta_title;
            $page->meta_description = $request->meta_description;
            $page->keywords         = $request->keywords;
            $page->meta_image       = $request->meta_image;
            $page->save();

            $page_translation           = PageTranslation::firstOrNew(['lang' => env('DEFAULT_LANGUAGE'), 'page_id' => $page->id]);
            $page_translation->title    = $request->title;
            $page_translation->content  = $request->content;
            $page_translation->save();

            flash(translate('New page has been created successfully'))->success();
            return redirect()->route('website.pages');
        }

        flash(translate('Slug has been used already'))->warning();
        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
   public function edit(Request $request, $id)
   {
        $lang = $request->lang == null ? env("DEFAULT_LANGUAGE") : $request->lang;
        $page_name = $request->page;
        $page = Page::where('slug', $id)->first();
        if($page != null){
            if ($page_name == 'home') {
                return view('backend.website_settings.pages.'.get_setting('homepage_select').'.home_page_edit', compact('page','lang'));
            }
            if ($id == 'contact-us') {
                return view('backend.website_settings.pages.contact_us_page_edit', compact('page','lang'));
            }else if ($id == 'become-a-vendor') {
                return view('backend.website_settings.pages.become_a_vendor_page_edit', compact('page','lang'));
            }
            return view('backend.website_settings.pages.edit', compact('page','lang'));
        }
        abort(404);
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
        $page = Page::findOrFail($id);
        $content = $request->content;
        if($page->type == 'contact_us_page'){
            $data['description'] = $request->description;
            $data['address'] = $request->address;
            $data['phone'] = $request->phone;
            $data['email'] = $request->email;
            $data['topics'] =json_encode($request->topics);
            $content = json_encode($data);
        }else if($page->type == 'become_a_vendor_page'){
            $data['intro_title'] = $request->intro_title;
            $data['intro_subtitle'] = $request->intro_subtitle;
            $data['intro_short_note'] = $request->intro_short_note;

            $data['description_title'] = $request->description_title;
            $data['description_box_1_title'] = $request->description_box_1_title;
            $data['description_box_1_subtitle'] = $request->description_box_1_subtitle;
            $data['description_box_2_title'] = $request->description_box_2_title;
            $data['description_box_2_subtitle'] = $request->description_box_2_subtitle;
            $data['description_box_3_title'] = $request->description_box_3_title;
            $data['description_box_3_subtitle'] = $request->description_box_3_subtitle;

            $data['benifits_banner_image'] = $request->benifits_banner_image;
            $data['benifits_title'] = $request->benifits_title;
            $data['benifits_subtitle'] = $request->benifits_subtitle;
            $data['benifits'] = json_encode($request->benifits);

            $data['category_title'] = $request->category_title;
            $data['category_subtitle'] = $request->category_subtitle;

            $data['faq_title'] = $request->faq_title;
            $data['faq_subtitle'] = $request->faq_subtitle;
            $data['faq_question'] = json_encode($request->faq_question);
            $data['faq_answer'] = json_encode($request->faq_answer);

            $data['support_title'] = $request->support_title;
            $data['support_subtitle'] = $request->support_subtitle;
            $data['support_box_1_title'] = $request->support_box_1_title;
            $data['support_box_1_subtitle'] = $request->support_box_1_subtitle;
            $data['support_box_2_title'] = $request->support_box_2_title;
            $data['support_box_2_subtitle'] = $request->support_box_2_subtitle;
            $data['support_box_3_title'] = $request->support_box_3_title;
            $data['support_box_3_subtitle'] = $request->support_box_3_subtitle;
            $data['support_box_4_title'] = $request->support_box_4_title;
            $data['support_box_4_subtitle'] = $request->support_box_4_subtitle;

            $data['conclusion_title'] = $request->conclusion_title;
            $data['conclusion_subtitle'] = $request->conclusion_subtitle;
            $data['conclusion_short_note'] = $request->conclusion_short_note;

            $content = json_encode($data);
        }
        if (Page::where('id','!=', $id)->where('slug', preg_replace('/[^A-Za-z0-9\-]/', '', str_replace(' ', '-', $request->slug)))->first() == null) {
            if($page->type == 'custom_page'){
              $page->slug           = preg_replace('/[^A-Za-z0-9\-]/', '', str_replace(' ', '-', $request->slug));
            }
            if($request->lang == env("DEFAULT_LANGUAGE")){
              $page->title          = $request->title;
              $page->content        = $content;
            }
            $page->meta_title       = $request->meta_title;
            $page->meta_description = $request->meta_description;
            $page->keywords         = $request->keywords;
            $page->meta_image       = $request->meta_image;
            $page->save();

            $page_translation           = PageTranslation::firstOrNew(['lang' => $request->lang, 'page_id' => $page->id]);
            $page_translation->title    = $request->title;
            $page_translation->content  = $content;
            $page_translation->save();

            flash(translate('Page has been updated successfully'))->success();
            return redirect()->route('website.pages');
        }

      flash(translate('Slug has been used already'))->warning();
      return back();

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $page = Page::findOrFail($id);
        $page->page_translations()->delete();

        if(Page::destroy($id)){
            flash(translate('Page has been deleted successfully'))->success();
            return redirect()->back();
        }
        return back();
    }

    public function show_custom_page($slug){
        $page = Page::where('slug', $slug)->first();
        if($page != null){
            if($page->type == 'contact_us_page'){
                return view('frontend.contact_us_page', compact('page'));
            }
            return view('frontend.custom_page', compact('page'));
        }
        abort(404);
    }
    public function mobile_custom_page($slug){
        $page = Page::where('slug', $slug)->first();
        if($page != null){
            return view('frontend.m_custom_page', compact('page'));
        }
        abort(404);
    }
}
