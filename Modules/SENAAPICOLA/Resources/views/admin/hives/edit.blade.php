@extends('senaapicola::layouts.master')

@section('content')
<div class="container pt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Editar Colmena</h5>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('senaapicola.admin.hives.update', $hive->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label>Nombre de la Colmena</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $hive->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label>Apiario</label>
                    <select name="apiary_id" class="form-control @error('apiary_id') is-invalid @enderror" required>
                        <option value="">Seleccione un apiario</option>
                        @foreach($apiaries as $apiary)
                            <option value="{{ $apiary->id }}" {{ old('apiary_id', $hive->apiary_id) == $apiary->id ? 'selected' : '' }}>
                                {{ $apiary->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('apiary_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="{{ route('senaapicola.admin.hives.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection
