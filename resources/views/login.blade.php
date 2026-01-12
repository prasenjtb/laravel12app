<div>
    <h1>Login</h1>
    @if(session('user'))
    <p>Welcome, {{ session('user') }}!</p>
    @endif
    <x-layout>
        <x-slot name="title">Login Page</x-slot>
        <x-slot name="main">
            <div>
                <h1 id="heading">User Login Heading</h1>
                <p>This is the login page content.</p>
            </div>
        </x-slot>
    </x-layout>
    <form method="post" action="/login">
        @csrf
        <label for="user">Username:</label>
        <input type="text" id="user" name="user" required>
        <!-- <div class="mb-3 row">
            <label for="staticEmail" class="col-sm-2 col-form-label">Email</label>
            <div class="col-sm-10">
            <input type="text" readonly class="form-control-plaintext" id="staticEmail" value="email@example.com">
            </div>
        </div> -->
        <!-- <div class="mb-3 row">
            <label for="inputPassword" class="col-sm-2 col-form-label">Password</label>
            <div class="col-sm-10">
            <input type="password" class="form-control" id="inputPassword">
            </div>
        </div> -->
        <button type="submit" class="btn btn-primary">Login</button>
        <button  type="button" class="btn btn-primary">Click</button>
        <!-- onclick="changeColor()" -->
    </form>
    <!-- It always seems impossible until it is done. - Nelson Mandela -->
</div>
