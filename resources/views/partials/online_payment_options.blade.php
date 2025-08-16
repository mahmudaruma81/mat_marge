@foreach (get_activate_payment_methods() as $payment_method)
    @if($payment_method->name == 'multicaixa')
        <option value="{{ $payment_method->name }}">{{ translate('MCX Express') }}</option>
    @elseif($payment_method->name == 'proxypay')
        <option value="{{ $payment_method->name }}">{{ translate('MCX ProxyPay') }}</option>
    @else
        <option value="{{ $payment_method->name }}">{{ ucfirst(translate($payment_method->name)) }}</option>
    @endif
@endforeach
