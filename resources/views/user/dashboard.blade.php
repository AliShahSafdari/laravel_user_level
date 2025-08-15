<h2>پنل یوزر</h2>
<p>خوش آمدید {{ auth()->user()->name }}</p>


<br>
<br>
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">خروج</button>
</form>