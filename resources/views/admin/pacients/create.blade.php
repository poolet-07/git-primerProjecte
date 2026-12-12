@extends('layouts.admin')

@section('title', 'Alta de pacients')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Alta de pacients</h1>
        </div>
    </div>

    <form action="{{ route('admin.pacients.store') }}" method="POST" class="form">
        @csrf

        <div class="field">
            <label for="fam_id">Família:</label>
            <select id="fam_id" name="fam_id" required>
                <option value="">Tria una família</option>
                @foreach ($families as $familia)
                    <option value="{{ $familia->user_id }}" {{ (string) old('fam_id') === (string) $familia->user_id ? 'selected' : '' }}>
                        {{ $familia->usuari->nom }}
                    </option>
                @endforeach
            </select>
            @error('fam_id')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="nom">Nom:</label>
            <input id="nom" type="text" name="nom" value="{{ old('nom') }}" required maxlength="100">
            @error('nom')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="data_naix">Data de naixement:</label>
            <input id="data_naix" type="date" name="data_naix" value="{{ old('data_naix') }}" required>
            @error('data_naix')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">Enviar</button>
            <a href="{{ route('admin.pacients.index') }}" class="btn btn--secondary">Cancel·lar</a>
        </div>
    </form>
@endsection
