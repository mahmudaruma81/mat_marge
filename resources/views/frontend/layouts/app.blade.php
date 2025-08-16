@if(get_setting('homepage_select') == 'custom')
    @include('frontend.layouts.custom')
@elseif(get_setting('homepage_select') == 'matendes_classic')
    @include('frontend.layouts.matendes_classic')
@elseif(get_setting('homepage_select') == 'matendes_mart')
    @include('frontend.layouts.matendes_mart')
@elseif(get_setting('homepage_select') == 'matendes_ordinary')
    @include('frontend.layouts.matendes_ordinary')
@else
    @include('frontend.layouts.apps')
@endif
