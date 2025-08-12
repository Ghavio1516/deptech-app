<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title','Sekolah App')</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">
  <nav class="bg-white shadow p-4 flex gap-4">
    <a href="{{ route('students.index') }}">Siswa</a>
    <a href="{{ route('extracurriculars.index') }}">Ekstrakurikuler</a>
    <a href="{{ route('admin.profile.edit') }}">Profil</a>
    <form method="POST" action="{{ route('logout') }}" class="ml-auto">@csrf <button>Logout</button></form>
  </nav>
  <main class="max-w-5xl mx-auto p-6">
    @if(session('status'))<div class="bg-green-100 p-2 mb-4">{{ session('status') }}</div>@endif
    @yield('content')
  </main>
</body>
</html>
