<!DOCTYPE html>
<html>
<body style="text-align: center; font-family: sans-serif; border: 6px double #333; padding: 60px;">
    <h1>Sertifikat Jam Kontribusi</h1>
    <p>Diberikan kepada</p>
    <h2>{{ $user->name }}</h2>
    <p>atas kontribusi mengajar selama <strong>{{ $totalJam }} jam</strong> di TukarJam.</p>
    <p>{{ now()->format('d/m/Y') }}</p>
</body>
</html>
