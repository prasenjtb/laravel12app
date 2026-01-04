<div>
    <h1>User Information</h1>
    {{-- print_r($data) --}}
    <!-- An unexamined life is not worth living. - Socrates -->

    <ul>
        <li>Name: {{$data['name']}}</li>
        <li>Username: {{$data['username']}}</li>
        <li>Email: {{$data['email']}}</li>
        <li>Phone: {{$data['phone']}}</li>
        <li>Website: {{$data['website']}}</li>
    </ul>
</div>
@php
    // PHP comment
    /* Multi-line PHP comment */
@endphp