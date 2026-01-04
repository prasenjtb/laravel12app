@include('common.header')
<x-message-banner msg="User Login Passed" />
<hr />
<h2>::Home blade View::</h2>
<style>
    .success{
        color:white;
        background-color:green;
    }
</style>

<div>
    {{rand()}}
</div>
<div>
<!-- {# {$users[0]} #} -->

    
</div>
@include('common.inner', ['page'=>"this is home page"])

<x-layout>
    <x-slot name="title">Home Page</x-slot>
    <x-slot name="main">
        <div>
            <h1>Home Heading</h1>
            <p>This is the home page content.</p>
        </div>
    </x-slot>
</x-layout>