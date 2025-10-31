<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SSO Simulasi</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="flex items-center justify-center min-h-screen bg-gray-100">

  <div class="w-full max-w-sm bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-xl font-bold mb-4 text-center">Login SSO Simulasi</h2>

    <form method="POST" action="/login">
      @csrf

      <div class="mb-4">
        <label class="block text-gray-700">Email</label>
        <input type="email" name="email" class="w-full border rounded px-3 py-2" required>
      </div>

      <div class="mb-6">
        <label class="block text-gray-700">Password</label>
        <input type="password" name="password" class="w-full border rounded px-3 py-2" required>
      </div>

      <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
        Login
      </button>
    </form>
  </div>

</body>
</html>
