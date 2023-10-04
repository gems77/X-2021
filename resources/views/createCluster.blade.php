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
    <div class="container" id="container">
        <div class="row" style="border: 2px solid black;width:500px;">
            <h3>Nouveau cluster</h3>
            <form action="{{ route('sendCluster') }}" method="post" class="p-3" id="clusterForm">
                @csrf
                @method('POST')
                <div class="row">
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger" role="alert">
                            <p>{{ session('danger') }}</p>
                        </div>
                    @endif
                </div>
                <div class="row p-3">
                    <div class="col-lg-7">
                        <label for="filiere">Filière</label>
                        <div class="row">
                            <select name="filiere" id="filiereSelect">
                                <option value="">Sélectionner une filière</option>
                                @foreach ($filiere as $fil)
                                    <option value="{{ $fil->idFiliere }}">{{ $fil->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row p-3">
                    <div class="col-lg-3">
                        <label for="departement">Departement</label>
                        <div class="row">
                            <select name="departement" id="departementSelect" >
                                <option value="">Sélectionner un département</option>
                                @foreach ($departement as $dep)
                                    <option value="{{ $dep->idDepartement }}">{{ $dep->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-1"></div>
                    <div class="col-lg-3">
                        <label for="commune">Commune</label>
                        <div class="row">
                            <select name="commune" id="communeSelect">
                                <option value="">Sélectionner une commune</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row p-3">
                    <div class="col-lg-3">
                        <label for="arrondissement">Arrondissement</label>
                        <div class="row">
                            <select name="arrondissement" id="arrondissementSelect">
                                <option value="">Sélectionner un arrondissement</option>
                                @foreach ($arrondissement as $aron)
                                    <option value="{{$aron->idArrondissement}}">{{$aron->nom}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-1"></div>
                    <div class="col-lg-3">
                        <label for="village">Village</label>
                        <div class="row">
                            <select name="village" id="villageSelect">
                                <option value="">Sélectionner un village</option>
                                @foreach ($village as $vil)
                                    <option value="{{$vil->idVillage}}">{{$vil->nom}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row p-3">
                    <div class="col-lg-7">
                        <label for="cluster">Nom du cluster</label>
                        <div class="row">
                            <input type="text" name="nom">
                        </div>
                    </div>
                </div>
                <button type="submit" class="save">Enregistrer</button>&nbsp;
                <button class="annuler">Annuler</button>
            </form>
         
        </div>
    </div>
   
    <script>
        document.getElementById('departementSelect').addEventListener('change', function() {
            var departementId = this.value;
            fetch('/communes/' + departementId)
        .then(response => response.json())
        .then(communes => {
            console.log(communes);
            if (Array.isArray(communes)) {
                var communeSelect = document.getElementById('communeSelect');
                communeSelect.innerHTML = '';
                console.log(communes);
                communes.forEach(function(commune) {
                    var option = document.createElement('option');
                    option.value = commune.id;
                    option.text = commune.nom;
                    communeSelect.appendChild(option);
                });
            } else {
                console.error('La réponse ne contient pas un tableau de communes');
            }
        })
        .catch(error => {
            console.error('Erreur lors de la récupération des communes:', error);
        });

        });

    </script>
 
    <script src="{{url('assets/js/bootstrap.min.js')}}"></script>
    <script src="{{url('assets/js/bootstrap.js')}}"></script>
    <script src="{{url('assets/js/bootstrap.bundle.js')}}"></script>
</body>
</html>