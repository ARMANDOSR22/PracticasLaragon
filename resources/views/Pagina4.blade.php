@extends('app.layout')

@section('titulo')
    Página 4
@endsection

@section('contenido')
<div class="container mt-4">
    <h3 class="text-center mb-4">Formulario de Registro</h3>

    <form method="POST" action="{{ route('validarForm') }}">
        @csrf

        <!-- Nombre -->
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre completo</label>
            <input type="text" 
                   class="form-control @error('nombre') is-invalid @enderror" 
                   id="nombre" 
                   name="nombre" 
                   value="{{ old('nombre') }}" 
                   required minlength="3">
            @error('nombre')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Correo -->
        <div class="mb-3">
            <label for="correo" class="form-label">Correo electrónico</label>
            <input type="email" 
                   class="form-control @error('correo') is-invalid @enderror" 
                   id="correo" 
                   name="correo" 
                   value="{{ old('correo') }}" 
                   required>
            @error('correo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Teléfono -->
        <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono</label>
            <input type="text" 
                   class="form-control @error('telefono') is-invalid @enderror" 
                   id="telefono" 
                   name="telefono" 
                   value="{{ old('telefono') }}" 
                   required pattern="[0-9]{10}" 
                   title="El teléfono debe tener 10 dígitos">
            @error('telefono')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Sexo -->
        <div class="mb-3">
            <label class="form-label">Sexo</label>
            <select name="sexo" 
                    class="form-select @error('sexo') is-invalid @enderror" 
                    required>
                <option value="">Seleccione...</option>
                <option value="Masculino" {{ old('sexo') == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                <option value="Femenino" {{ old('sexo') == 'Femenino' ? 'selected' : '' }}>Femenino</option>
                <option value="Otro" {{ old('sexo') == 'Otro' ? 'selected' : '' }}>Otro</option>
            </select>
            @error('sexo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Botón -->
        <div class="text-center">
            <button type="submit" class="btn btn-primary">Enviar</button>
        </div>
    </form>
</div>
@endsection
