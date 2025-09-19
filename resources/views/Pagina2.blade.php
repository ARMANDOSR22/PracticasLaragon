@extends('app.layout')
@section('titulo')
Pagina 2
@endsection


@section('contenido')

@endsection 
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-lg">
                <!-- Header con gradiente -->
                <div class="card-header text-center text-white" style="background: linear-gradient(45deg, #f82a2a, #9a0d0d);">
                    <div class="rounded-circle border border-white border-3 mb-2 mx-auto bg-primary d-flex align-items-center justify-content-center" 
                        style="width: 100px; height: 100px;">
                       <span class="text-white fs-3">🌮</span>
                   </div>
                    <h4 class="mb-0">Jose Armando Saldaña Ramirez</h4>
                    <small>Diseñador Web Junior</small>
                </div>
                
                <div class="card-body">
                    <p class="text-center text-muted mb-3">
                        "Creando experencia en informatica"
                    </p>
                    
                    <!-- Información de contacto -->
                    <div class="mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <span class="me-2">📧</span>
                            <small>Josearmandosaldanaramirez@gmail.com</small>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <span class="me-2">📱</span>
                            <small>‪+52 33 26 62 12 16 ‬</small>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="me-2">📍</span>
                            <small>El Salto Jal</small>
                        </div>
                    </div>
                    
                    <!-- Botones -->
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary btn-sm">Contactar</button>
                        <button class="btn btn-outline-secondary btn-sm">Ver Portfolio</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>