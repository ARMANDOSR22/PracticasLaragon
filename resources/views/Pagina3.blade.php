@extends('app.layout')
@section('titulo')
 Pagina 3
@endsection

 
@section('contenido')
<div class="container mt-4">
    <form method="POST" action="{{ route('suma') }}">
@csrf
  @if(session('resultado'))
    <script>
        document.addEventListener('DOMContentLoaded',function(){
        Swal.fire({
        title: "Resultado.",
        text:"Resultado: {{ session('resultado') }}",
        width: 600,
        padding: "3em",
        color: "#716add",
        background: "#fff url(/images/trees.png)",
        backdrop: `
            rgba(0,0,123,0.4)
            url("/images/nyan-cat.gif")
            left top
            no-repeat
            `
            });
        })
        
    </script>
    @endif
  
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h3 class="text-center mb-4">Calculadora</h3>
            
            <!-- Número 1 -->
            <div class="input-group input-group-sm mb-3">
                <span class="input-group-text">Número 1</span>
                <input 
                name='numero1' 
                type="text" 
                id="numero1" 
                placeholder="Ingresa el primer número"
                class="form-control @error('numero1') @enderror"/>
                
                
                
                @error('numero1')
                    <p class ="bg-red-500-text-white my-2 text-center p-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>
            
        
            
            <!-- Número 2 -->
            <div class="input-group input-group-sm mb-3">
                <span class="input-group-text">Número 2</span>
                <input 
                name='numero2' 
                type="text" 
                id="numero2" 
                placeholder="Ingresa el segundo número"
                class="form-control @error('numero2') @enderror"/>
                @error('numero2')
                    <p class ="bg-red-500-text-white my-2 text-center p-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>
            
            <!-- Operación -->
            <div class="input-group input-group-sm mb-3">
                <span class="input-group-text">Operación</span>
                <select name="operacion" class="form-control" required>
                    <option value="+">Suma</option>
                    <option value="-">Resta</option>
                    <option value="*">Multiplicación</option>
                    <option value="/">División</option>
                </select>
            </div>

            <!-- Botón -->
         <div class="d-grid gap-2 mb-3">
             <button class="btn btn-primary" type="submit">Calcular</button>
         </div>
            
            <!-- Resultado -->
            <div class="input-group input-group-sm mb-3">
                <span class="input-group-text">Resultado</span>
                <input type="text" class="form-control" id="resultado" readonly>
            </div>
        </div>
    </div>
</div>
@endsection
