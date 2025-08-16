<section class="mb-4 py-5 bg-light">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="text-dark mb-4">{{ translate('Oh, hey. How can we help?') }}</h1>
                <form action="{{ route('faq.search') }}" method="GET" class="stop-propagation">
                    <div class="search-bar">
                        <input type="text" class="form-control fs-18" placeholder="{{ translate('What are you looking for?') }}" name="keyword" value="{{ isset($keyword) ? $keyword : '' }}" aria-label="Search">
                        <span class="search-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001l3.85 3.85a1 1 0 0 0 1.415-1.415l-3.85-3.85zm-5.442 1.098a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11z"/>
                            </svg>
                        </span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
