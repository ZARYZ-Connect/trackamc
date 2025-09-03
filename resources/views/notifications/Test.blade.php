@if ($setupCompleted = \App\Models\Setting::setupCompleted())
@component('mail::message')
@endif

{{ trans('mail.test_mail_text') }}

Thanks,
ZARYZ_Asset_Manager
@if ($setupCompleted)
@endcomponent
@endif
