<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tuto 2021</title>
    <link rel="stylesheet" href="{{url('assets/css/bootstrap.css')}}">
    <link rel="stylesheet" href="{{url('assets/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{url('style.css')}}">
</head>
<body>

    <div class="container p-4">
        <div class="row">
            <table class="table  bg-dark">
                <thead>
                  <tr>
                    <th scope="col">Nom</th>
                    <th scope="col">Filiere</th>
                    <th scope="col">village</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach ($clusters as $cluster)
                    <tr>
                        <td>{{$cluster->nom}}</td>
                        <td>{{$cluster->filiere->nom}}</td>
                        <td>{{$cluster->village->nom}}</td>
                    </tr>
                    @endforeach
                </tbody>
              </table>
        </div>    </div>   
      <script src="{{url('assets/js/bootstrap.min.js')}}"></script>
    <script src="{{url('assets/js/bootstrap.js')}}"></script>
    <script src="{{url('assets/js/bootstrap.bundle.js')}}"></script>
</body>
</html>