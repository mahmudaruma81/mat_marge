<form action="{{ route('website.help-categoreis.update', $help_center_category->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="form-group mb-3">
        <label for="name">{{translate('Name')}}</label>
        <input type="text" placeholder="{{translate('Name')}}" name="name" value="{{ $help_center_category->name }}" class="form-control" required>
    </div>
    <div class="form-group mb-3 text-right">
        <button type="submit" class="btn btn-primary">{{translate('Update')}}</button>
    </div>
</form>
