@vite(['resources/css/app.css', 'resources/js/app.js']);
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jamin</title>
</head>
<body>
    <div class="container d-flex justify-content-center">

        <div class="col-md-10">

            <h1>{{ $title }}</h1>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" aria-label="sluiten" data-bs-dismiss="alert"></button>
                </div>
                <meta http-equiv="refresh" content="3;url={{ route('allergeen.index') }}">
            @endif
        
            <table class="table table-striped table-bordered align-middle shadow-sm">
                <thead>
                    <th>Naam</th>
                    <th>Contactpersoon</th>
                    <th class="text-center">Leverantie nummer</th>
                    <th class="text-center">Mobiel</th>
                    <th class="text-center">Aantal verschillende producten</th>
                    <th class="">Toon producten</th>
                </thead>
                <tbody>
                    @forelse ($leveranten as $l)
                        <tr>
                            <td>{{ $l->LeverancierNaam }}</td>
                            <td>{{ $l->Contactpersoon }}</td>
                            <td class="text-center">{{ $l->Leveranciernummer }}</td>
                            <td class="text-center">{{ $l->Telefoonnummer }}</td>
                            <td class="text-center">{{ $l->ProductCount }}</td>
                            <td class="item-center"> 
                            <img src="https://img.icons8.com/?size=30&id=391&format=png&color=1847B8" alt="lol no img"/>
                                {{-- <form action="{{ route('Leveranten.idk', $l->Id) }}" method="POST"> 
                                    @csrf
                                    @method('GET')
                                    <button type="submit" class="btn btn-danger btn-sm">Allergenen Info</button>--}}
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr colspan='3'>Geen allergenen bekent</tr>
                    @endforelse
                </tbody>
            </table>
            <a href="/">terug</a>
        </div>
    </div>
</body>
</html>