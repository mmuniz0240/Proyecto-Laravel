@extends('layouts.access')

@section('content')
    <div class="position-fixed top-0 start-0 w-100 h-100 bg-black" id="videoWrapper" style="z-index: 9999;">

        <video id="playerVideo" class="w-100 h-100" style="object-fit: cover;" autoplay muted loop controls>
            <source src="https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4" type="video/mp4">
        </video>

        <div id="uiLayer" class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-between pointer-events-none">
            
            <div class="p-4 w-100 pointer-events-auto">
                <a href="#" class="btn bg-transparent border border-white text-white rounded-0 px-4 py-2 text-uppercase d-inline-flex align-items-center hover-effect">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-arrow-left me-2" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                    </svg>
                    Volver
                </a>
            </div>

            <div class="p-5 w-100 pointer-events-auto" style="background: linear-gradient(to top, rgba(0,0,0,1) 0%, rgba(0,0,0,0.6) 50%, transparent 100%);">
                <div class="container-fluid px-0" style="max-width: 90%;">
                    
                    <h1 class="display-1 text-white fw-light text-uppercase mb-3" style="text-shadow: 2px 2px 4px black;">
                        INTERSTELLAR
                    </h1>

                    <div class="d-flex align-items-center gap-3 mb-4 text-white">
                        <span class="fs-5 fw-bold text-success">98% de coincidencia</span>
                        <span class="fs-5 opacity-75">2014</span>
                        <span class="border border-white px-2 py-1 rounded-0 small">+13</span>
                        <span class="fs-5 opacity-75">2h 49m</span>
                        <span class="border border-white px-2 py-1 rounded-0 small text-uppercase">HD</span>
                    </div>

                    <div class="row">
                        <div class="col-md-6 col-lg-5">
                            <p class="text-white fs-5 fw-light opacity-75" style="line-height: 1.6; text-shadow: 1px 1px 2px black;">
                                Un equipo de exploradores viaja a través de un agujero de gusano en el espacio en un intento de asegurar la supervivencia de la humanidad. Una misión que pondrá a prueba los límites del amor y la ciencia.
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-3">
                        <button class="btn bg-white text-black rounded-0 px-4 py-2 fw-bold text-uppercase d-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-play-fill me-2" viewBox="0 0 16 16">
                                <path d="m11.596 8.697-6.363 3.692c-.54.313-1.233-.066-1.233-.697V4.308c0-.63.692-1.01 1.233-.696l6.363 3.692a.802.802 0 0 1 0 1.393z"/>
                            </svg>
                            Reanudar
                        </button>
                        <button class="btn bg-transparent border border-white text-white rounded-0 px-4 py-2 fw-light text-uppercase hover-effect">
                            + Mi Lista
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <style>
        /* Clases auxiliares para controlar la interacción */
        .pointer-events-none {
            pointer-events: none;
        }
        .pointer-events-auto {
            pointer-events: auto;
        }

        /* Efecto Hover estilo tu Login */
        .hover-effect:hover {
            background-color: rgba(255, 255, 255, 0.2) !important;
            border-color: #fff !important;
        }

        /* Transición de opacidad para ocultar la UI */
        #uiLayer {
            transition: opacity 0.5s ease-in-out;
        }
        .ui-hidden {
            opacity: 0;
        }
        .hide-cursor {
            cursor: none;
        }
    </style>

    <script>
        // Script simple para efecto "Cine": Ocultar interfaz si no mueves el mouse
        const wrapper = document.getElementById('videoWrapper');
        const uiLayer = document.getElementById('uiLayer');
        let timer;

        function showUI() {
            uiLayer.classList.remove('ui-hidden');
            wrapper.classList.remove('hide-cursor');
            clearTimeout(timer);
            
            // Ocultar después de 3 segundos
            timer = setTimeout(() => {
                uiLayer.classList.add('ui-hidden');
                wrapper.classList.add('hide-cursor');
            }, 3000);
        }

        wrapper.addEventListener('mousemove', showUI);
        wrapper.addEventListener('click', showUI);
        showUI(); // Iniciar visible
    </script>
@endsection