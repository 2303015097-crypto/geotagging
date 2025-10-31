<!DOCTYPE html>
<html>
<head>
    <title>Simulasi Halaman Authorize SSO</title>
</head>
<body>
    <h2>Authorize Dummy</h2>
    <p>Misalnya ini halaman login/authorize dari SSO.</p>

    <form action="/callback" method="GET">
        {{-- Biasanya SSO return ?code=... --}}
        <input type="hidden" name="code" value="dummy-auth-code-123">
        <button type="submit">Izinkan Akses</button>
    </form>
</body>
</html>
