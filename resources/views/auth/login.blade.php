<x-guest-layout>

<h2>Login Aplikasi</h2>

@if($errors->any())
    <p class="error">Email atau password salah</p>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Login</button>
</form>

</x-guest-layout>