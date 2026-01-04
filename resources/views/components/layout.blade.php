<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="js/custom.js"></script>
    <title>{{$title}}</title>
    <style>
    .header{
        position: relative; 
        top: 0; 
        background-color: skyblue; 
        width: 100%; 
        text-align: center; 
        margin: 0;
    }
    .footer{
        position: absolute; 
        bottom: 0; 
        background-color: skyblue; 
        width: 100%; 
        text-align: center; 
        margin: 0;
    }
    ul li{
        display: inline;
    }
    li a{
        text-decoration: none;
    }
</style>
</head>
<body>
<div>
    <div class="header">        
        <ul class="nav">
            <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="/home">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/about#">About</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/contact">Contact</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/login" tabindex="-1" aria-disabled="true">Login</a>
            </li>
        </ul>
    </div>
    <div>
        {{$main}}
    </div>
    
    <div class="footer">
        <p style="footer">
            <p>&copy; 2024 My Website</p>
        </p>
    </div>
</div>

</body>
</html>