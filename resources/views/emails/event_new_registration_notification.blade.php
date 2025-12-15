<h2>Új jelentkező</h2>

<p>Az alábbi eseményre új jelentkezés érkezett:</p>

<p><strong>Esemény:</strong> {{ $event->name }}</p>
<p><strong>Jelentkező:</strong> {{ $user->name }} ({{ $user->email }})</p>
<br>

<p>Összes jelentkező: {{ $event->eventRegistrations()->count() }}</p>