<x-mail.rtl-layout :direction="app()->getLocale() === 'ar' ? 'rtl' : 'ltr'">
    <x-slot:header>
        <a href="{{ config('app.url') }}">
            {{ config('app.name') }}
        </a>
    </x-slot:header>

    {{-- Body --}}
    <h1 style="text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};">
        {{ __('emails.lead_notification.subject') }}
    </h1>

    <p style="text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};">
        {{ __('emails.lead_notification.line_1', ['source' => $lead->source]) }}
    </p>

    <div class="panel-content">
        <p>{{ __('emails.lead_notification.line_2') }}</p>
        <p>{{ __('emails.lead_notification.name', ['name' => $lead->name]) }}</p>
        <p>{{ __('emails.lead_notification.email', ['email' => $lead->email]) }}</p>
        @if($lead->phone)
            <p>{{ __('emails.lead_notification.phone', ['phone' => $lead->phone]) }}</p>
        @endif
        @if($lead->interest)
            <p>{{ __('emails.lead_notification.interest', ['interest' => $lead->interest]) }}</p>
        @endif
    </div>

    {{-- Action Button --}}
    <table class="action" align="center" width="100%" cellpadding="0" cellspacing="0" role="presentation">
        <tr>
            <td align="center">
                <table width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation">
                    <tr>
                        <td align="center">
                            <table border="0" cellpadding="0" cellspacing="0" role="presentation">
                                <tr>
                                    <td>
                                        <a href="{{ route('leads.show', $lead->id) }}"
                                           class="button button-primary"
                                           target="_blank"
                                           rel="noopener">
                                            {{ __('emails.lead_notification.action') }}
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <x-slot:footer>
        <p style="text-align: center; color: #6b7280;">
            © {{ date('Y') }} {{ config('app.name') }}. {{ __('emails.common.all_rights') }}
        </p>
    </x-slot:footer>
</x-mail.rtl-layout>
