<div>
 <h2>Add New User form</h2>
    <!-- Because you are alive, everything is possible. - Thich Nhat Hanh -->
 <!-- {{print_r($errors->all())}}   -->
previous url : {{URL::previous()}}<br />
 current url : {{URL::current()}}<br />
 Full Url : {{URL::full()}}<br />

 <a href="{{url()->previous()}}">Go Back</a> | 
 <a href="{{URL::to('about')}}">About Page</a> | 
 <a href="{{URL::to('user-home')}}">Home Page</a> | 
 
 @if($errors->any())
 @foreach($errors->all() as $error)
 <div class="alert alert-danger" role="alert">
    {{$error}}
 </div>
 @endforeach
 @endif


 <form action="adduser" method="post">
        @csrf
        <div class="input-wrapper">
        <label for="name">UserName:</label><br>
        <input type="text" id="username" name="username" value="{{old('username')}}">
        <span>* {{$errors->first('username')}}</span>
        <span>* @error('username'){{$message}}@enderror</span>
        </div>
        <div class="input-wrapper">
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="{{old('email')}}">
        <span>* @error('email'){{$message}}@enderror</span>
        </div>
        <div class="input-wrapper">
        <label for="City">City:</label><br>
        <input type="text" id="city" name="city" value="{{old('city')}}">
        <span>* @error('city'){{$message}}@enderror</span>
        </div>
        <div class="input-wrapper"> 

        </div>
        <!-- <input type="submit" value="Submit"> -->
        <div class="input-wrapper">  
        <button>Add New User</button>
        </div>
    </form>
</div>
<style>
    input{
        border: orange 2px solid;
        width: 200px;
        border-radius: 2px;
        color: orange;
    }
    .input-wrapper{
        margin: 10px;
    }
    button{        
        height: 35px;
        width: 200px;
        color: fff;
        border: none;
        padding: 10px;
        border-radius: 2px;
        background-color: orange;
        cursor: pointer;
    }
</style>
