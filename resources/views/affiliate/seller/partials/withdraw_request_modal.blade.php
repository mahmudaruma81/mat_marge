<div class="modal fade" id="affiliate_withdraw_modal" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{ translate('Affiliate Withdraw Request') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"></button>
            </div>

            <form class="" action="{{ route('affiliate.seller.withdraw_request.store') }}" method="post">
                @csrf
                <div class="modal-body gry-bg px-3 pt-3">
                    @if(single_price(Auth::user()->shop->affiliate_balance) > 0)
                        <div class="row">
                            <div class="col-md-3">
                                <label>{{ translate('Amount') }} <span class="text-danger">*</span></label>
                            </div>
                            <div class="col-md-9">
                                <input type="number" class="form-control mb-3 rounded-0" name="amount" min="1"
                                    max="{{ Auth::user()->shop->affiliate_balance }}"
                                    placeholder="{{ translate('Amount') }}" required>
                            </div>
                        </div>
                        <div class="form-group text-right">
                            <button type="submit"
                                class="btn btn-sm btn-primary rounded-0 transition-3d-hover mr-1">{{ translate('Confirm') }}</button>
                        </div>
                    @else
                        <p class="text-center">Insufficient Balance to withdraw.</p>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
