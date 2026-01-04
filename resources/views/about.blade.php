 
<hi>About </hi>

<div>
<a href="/">welcome page</a><br />
<a href="/about/">About page. User name is {{-- $user --}}</a>
{{rand()}}  
@include('common.inner', ['page'=>"this is home page"])


</div>
<br />
<x-layout>
    <x-slot name="title">About Page</x-slot>
    <x-slot name="main">
        <div>
            <h1>About Us Heading</h1>
            <p>This is the about page content.</p>
        </div>
    </x-slot>
</x-layout>

<!-- The best way to take care of the future is to take care of the present moment.