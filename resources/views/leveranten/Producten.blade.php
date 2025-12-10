@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jamin - {{ $title }}</title>
</head>

<body>
    <div class="container d-flex justify-content-center">

        <div class="col-md-9">

            <h1>{{ $title }}</h1>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" aria-label="sluiten" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" aria-label="sluiten" data-bs-dismiss="alert"></button>
                </div>
                <meta http-equiv="refresh" content="4;url={{ route('Leverant.Producten', $leverancierId) }}">
            @endif

            @if ($leverancier)
                <div class="mb-4">
                    <div class="">
                                <h5 class="title">Leverancier Informatie</h5>
                        <p><strong>Naam:</strong> {{ $leverancier->Naam }}</p>
                        <p><strong>Contactpersoon:</strong> {{ $leverancier->Contactpersoon }}</p>
                        <p><strong>Leveranciernummer:</strong> {{ $leverancier->Leveranciernummer }}</p>
                        <p><strong>Mobiel:</strong> {{ $leverancier->Mobiel }}</p>
                    </div>
                </div>
            @endif

            <table class="table table-striped table-bordered table-hover mt-4 align-middle shadow-sm">
                <thead>
                    <tr>
                        <th class="text-center">Naam</th>
                        <th class="text-center">Aantal in Magazijn</th>
                        <th class="text-center">Verpakings Eenheid</th>
                        <th class="text-center">Laatste Levering</th>
                        <th class="text-center">Nieuwe Levering</th>
                    </tr>
                </thead>
                <tbody>
                    @if (count($producten) > 0)
                        @foreach ($producten as $product)
                            <tr>
                                <td>{{ $product->Naam }}</td>
                                <td class="text-center">{{ $product->Aantal }}</td>
                                <td class="text-center">{{ $product->VerpakkingsEenheid }}</td>
                                <td class="text-center">{{ $product->DatumLevering }}</td>
                                <td class="text-center">
                                    <a href="{{ route('Leverant.AddLevering', [$leverancierId, $product->ProductId]) }}" 
                                       class="btn btn-sm btn-primary">
                                        <i class="fas fa-plus"></i> +
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Dit bedrijf heeft tot nu toe geen producten geleverd aan Jamin
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>

            <a href="{{ route('Leverant.index') }}" class="btn btn-secondary mt-4">Terug naar Leveranciers</a>
        </div>
    </div>
</body>

</html>