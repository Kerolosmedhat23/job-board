<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
 <h1>Job Listings     </h1>
    @foreach($jobs as $job)
        <div>
                 <h1> {{ $job['id'] }}</h1>
            <h2>{{ $job['title'] }}</h2>
            <p>{{ $job['description'] }}</p>
 

        </div>
    @endforeach
<P>{{ $name }}</P>
        
  
</body>
</html>