@extends('layouts.app')

@section('titulo', 'Inicio - Portal Veterinario')

@section('contenido')

    <!--Presentación principal-->
    <section class="container py-5">
        <div class="row align-items-center g-4">

            <!--Texto de presentación-->
            <div class="col-12 col-lg-5">
                <h1 class="display-5 fw-bold mb-4 text-center titulo-portada">
                    La salud de tus mascotas,<br>
                    en un solo lugar
                </h1>

                <p class="lead">
                    Una plataforma que conecta a propietarios y clínicas
                    veterinarias para facilitar la gestión de la salud
                    y el bienestar de las mascotas.
                </p>
            </div>

            <!--Imagen de presentación-->
            <div class="col-12 col-lg-7">
                <img src="{{ asset('assets/img/mascotas-portada.webp') }}"
                     alt="Diferentes mascotas en una clínica veterinaria"
                     class="img-fluid w-100 rounded-4 shadow-sm">
            </div>
        </div>
    </section>

    <!--Servicios del Portal Veterinario-->
    <section id="servicios" class="container py-5">
        <h2 class="text-center mb-4">Nuestros servicios</h2>

        <div class="row g-4">

            <!--Historial clínico-->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card h-100 rounded-4 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-clipboard2-pulse fs-1 text-primary"aria-hidden="true"></i>
                        <h3 class="h5 mt-3">Historial clínico</h3>

                        <p class="card-text">
                            Consulta la información sanitaria y las
                            consultas veterinarias de tus mascotas.
                        </p>
                    </div>
                </div>
            </div>

            <!--Vacunas y tratamientos-->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card h-100 rounded-4 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-vaccine fs-1 text-primary" aria-hidden="true"></i>
                        <h3 class="h5 mt-3">Vacunas y tratamientos</h3>

                        <p class="card-text">
                            Lleva un seguimiento de las vacunas,
                            desparasitaciones y tratamientos.
                        </p>
                    </div>
                </div>
            </div>

            <!--Citas veterinarias-->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card h-100 rounded-4 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-calendar-check fs-1 text-primary" aria-hidden="true"></i>
                        <h3 class="h5 mt-3">Citas veterinarias</h3>

                        <p class="card-text">
                            Organiza las próximas visitas y consulta
                            tus citas veterinarias.
                        </p>
                    </div>
                </div>
            </div>

            <!--Permisos entre clínicas-->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card h-100 rounded-4 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-shield-check fs-1 text-primary" aria-hidden="true"></i>
                        <h3 class="h5 mt-3">Accesos autorizados</h3>

                        <p class="card-text">
                            Gestiona qué clínicas veterinarias pueden
                            acceder a la información de tus mascotas.
                        </p>
                    </div>
                </div>
            </div>

            <!--Notificaciones y recordatorios-->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card h-100 rounded-4 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-bell fs-1 text-primary" aria-hidden="true"></i>
                        <h3 class="h5 mt-3">Notificaciones y recordatorios</h3>

                        <p class="card-text">
                            Recibe avisos sobre próximas citas, vacunas,
                            tratamientos y otros eventos importantes.
                        </p>
                    </div>
                </div>
            </div>

            <!--Tienda veterinaria-->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card h-100 rounded-4 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-cart3 fs-1 text-primary" aria-hidden="true"></i>
                        <h3 class="h5 mt-3">Tienda veterinaria</h3>

                        <p class="card-text">
                            Descubre los productos de las clínicas
                            participantes y consulta tus pedidos.
                        </p>
                    </div>
                </div>
            </div>

            <!--Gestión de mascotas-->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card h-100 rounded-4 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-paw fs-1 text-primary" aria-hidden="true"></i>
                        <h3 class="h5 mt-3">Gestión de mascotas</h3>

                        <p class="card-text">
                            Organiza las fichas y la información
                            de todos tus animales en un mismo lugar.
                        </p>
                    </div>
                </div>
            </div>

            <!--Área personal-->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card h-100 rounded-4 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-person-circle fs-1 text-primary" aria-hidden="true"></i>
                        <h3 class="h5 mt-3">Área personal</h3>

                        <p class="card-text">
                            Personaliza tu perfil, gestiona tus datos
                            personales y configura tus preferencias.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection