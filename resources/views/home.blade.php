<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>hehe</title>
</head>

    <body>

    @auth

    <p>congrats you are logged in. </p>   
    

    <div style="border: 3px solid black">
        create a new post

        <form action="/create-post" method="POST">
        <input type="text" name="title" placeholder="title">
        <textarea type="text" name="body" placeholder="body area...."></textarea>
        <button >Save Post</button>
        </form>
    </div>

    <form action="/logout" method="POST">
        <button type="submit">Logout</button>
    </form>
        
    {{-- <h2>All Post</h2>
    @foreach ($posts as $post )
    <div style="background-color: gray; padding: 10px; margin: 10px;">
        <h3>{{ $post->title }}</h3>
        <p>{{ $post->body }}</p>

    </div>
    
    @endforeach --}}

</div>    

    @else

    <div style="border: 3px solid black ">
        <h2>Register here:</h2>
    <form action="/register" method="POST">
        
        <input type="text" name="name" placeholder="Name">
        <input type="email" name="email" placeholder="Email">
        <input type="password" name="password" placeholder="Password">
        <button type="submit" value="">Register </button>

    </form>


    </div>

    <div style="border: 3px solid black">
    <h2>Login here:</h2>
    <form action="/login" method="POST">
        
        <input type="text" name="loginname" placeholder=" Name">
        <input type="password" name="loginpassword" placeholder=" Password">
        <button type="submit" value="">Login </button>

    </form>
    </div>
    
    
    @endauth
    
</body> 
</html>