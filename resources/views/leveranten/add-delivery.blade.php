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

        <div class="col-md-6">

            <h1>{{ $title }}</h1>

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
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

            <div class="mb-4">
                <div class="">
                    <h5 class="">Product: {{ $productNaam }}</h5>
                    @if(!empty($leverancier))
                        <p><strong>Leverancier:</strong> {{ $leverancier->Naam }}</p>
                        <p><strong>Contactpersoon:</strong> {{ $leverancier->Contactpersoon }}</p>
                        <p><strong>Mobiel:</strong> {{ $leverancier->Mobiel }}</p>
                    @endif
                </div>
            </div>

            <form method="POST" action="{{ route('Leverant.StoreLevering') }}">
                @csrf

                <input type="hidden" name="productId" value="{{ $productId }}">
                <input type="hidden" name="leverancierId" value="{{ $leverancierId }}">

                <div class="mb-3">
                    <label for="aantal" class="form-label">Aantal Producteenheden</label>
                    <input type="number" 
                           id="aantal" 
                           name="aantal" 
                           class="form-control @error('aantal') is-invalid @enderror"
                           value="{{ old('aantal') }}" 
                           required 
                           min="1"
                           max="32767">
                    <small class="form-text text-muted">Maximaal 32.767 eenheden per levering</small>
                    @error('aantal')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="datumEerstvolgendeLevering" class="form-label">Datum Eerstvolgende Levering</label>
                    <input type="date" 
                           id="datumEerstvolgendeLevering" 
                           name="datumEerstvolgendeLevering" 
                           class="form-control @error('datumEerstvolgendeLevering') is-invalid @enderror"
                           value="{{ old('datumEerstvolgendeLevering') }}" 
                           min="{{ now()->format('Y-m-d') }}"
                           required>
                    @error('datumEerstvolgendeLevering')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">Sla op</button>
                    <a href="{{ route('Leverant.Producten', $leverancierId) }}" class="btn btn-secondary">Annuleren</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
