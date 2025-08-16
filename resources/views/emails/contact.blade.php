<p style="margin-bottom: 2rem !important;">{!! $content !!}</p>
<p style="margin-bottom: 2rem !important;">
    <strong>{{ translate('Name') }}:</strong> {{ $name }}<br>
    <strong>{{ translate('Email') }}:</strong> {{ $email }}<br>
    @if ($phone != null)
    <strong>{{ translate('Phone') }}:</strong> {{ $phone }}<br>
    @endif
    <strong>{{ translate('Topic') }}:</strong> {{ $topic }}
</p>
<a href="{{ env('APP_URL') }}">{{ translate('Go to the website') }}</a>
