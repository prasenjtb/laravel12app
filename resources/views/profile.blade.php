<div>
    <h1>User Profile</h1>
    
    @if(session('user'))
    <p>Welcome, {{ session('user') }}!</p>
    @endif
    <p>
    @if(session('allData'))
    {{ print_r(session('allData')['user']) }}
    @endif
    </p>
    <!-- If you do not have a consistent goal in life, you can not live it in a consistent way. - Marcus Aurelius -->

    <a href="logout">Logout</a>
</div>
