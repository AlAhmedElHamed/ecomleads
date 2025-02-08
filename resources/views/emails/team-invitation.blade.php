<x-mail::message>
# You've been invited to join {{ $teamName }}

You have been invited to join the team at {{ $teamName }}. Click the button below to accept the invitation and join the team.

<x-mail::button :url="$acceptUrl">
Accept Invitation
</x-mail::button>

If you did not expect to receive an invitation to this team, you can ignore this email.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
