@foreach ($category->childrenCategories as $key => $childCategory)
    <h5 class="text-dark my-3">
        <a class="text-reset hov-text-primary" href="{{ route('products.category', $childCategory->slug) }}">
            {{ $childCategory->getTranslation('name') }}
        </a>
    </h5>
    @if($childCategory->childrenCategories->count() > 0)
        <div class="d-flex flex-wrap mb-3">
            @foreach ($childCategory->childrenCategories as $key => $grandChildCategory)
                <div class="text-center overflow-hidden mb-3 mr-4 w-90px" style="">
                    <a class="d-block size-90px overflow-hidden hov-scale-img border mb-2" href="{{ route('products.category', $category->slug) }}" style="border-radius: 50%;">
                        <img src="{{ isset($grandChildCategory->bannerImage->file_name) ? my_asset($grandChildCategory->bannerImage->file_name) : static_asset('assets/img/placeholder.jpg') }}"
                            class="lazyload img-fit h-100 mx-auto has-transition"
                            alt="{{ $grandChildCategory->getTranslation('name') }}"
                            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                    </a>
                    <a class="text-reset hov-text-primary" href="{{ route('products.category', $grandChildCategory->slug) }}">
                        {{ $grandChildCategory->getTranslation('name') }}
                    </a>
                </div>
            @endforeach
        </div>
    @endif
    <hr>
@endforeach