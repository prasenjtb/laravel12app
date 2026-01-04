<div>
    <h1>User Profile</h1>
    
    @if(session('user'))
    <p>Welcome, {{ session('user') }}!</p>
    @endif
    <p>
    {{ print_r(session('allData')['user']) }}
    </p>
    <!-- If you do not have a consistent goal in life, you can not live it in a consistent way. - Marcus Aurelius -->

    <a href="logout">Logout</a>
</div>
