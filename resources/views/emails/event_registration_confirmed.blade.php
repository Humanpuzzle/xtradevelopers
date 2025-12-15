<h2>Sikeres jelentkezés</h2>

<p>Kedves {{ $user->name }}!</p>

<p>Sikeresen jelentkeztél az alábbi eseményre:</p>

<p><strong>Esemény:</strong> {{ $event->name }}</p>
<p><strong>Időpont:</strong> {{ $event->starts_at->format('Y.m.d H:i') }}</p>