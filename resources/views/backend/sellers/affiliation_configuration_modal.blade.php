<form action="{{ route('affiliate.configuration-store') }}" method="POST">
    @csrf
    <input type="hidden" name="shop_id" value="{{ $shop->id }}">
    <div class="modal-header">
    	<h5 class="modal-title h6">{{translate('Affiliation Amount Configuration')}}</h5>
    	<button type="button" class="close" data-dismiss="modal"></button>
    </div>
    <div class="modal-body">
        <div class="form-group row">
            <label class="col-md-3 col-from-label" for="affiliate_amount">{{translate('Affiliate Amount')}}</label>
            <div class="col-md-9">
                <input type="number" lang="en" min="0" step="0.01" name="affiliate_amount" id="affiliate_amount" value="{{ abs($shop->affiliate_amount) }}" class="form-control" required>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-light" data-dismiss="modal">{{translate('Cancel')}}</button>
        <button type="submit" class="btn btn-primary">{{translate('Save')}}</button>
    </div>
</form>
