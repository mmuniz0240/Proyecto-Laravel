@extends('layouts.home')

@section('content')
    <div class="container py-5 text-white">
        <h1 class="text-center mb-5">Elige tu Plan</h1>

        <form action="{{ route('payment_store') }}" method="POST" id="paymentForm">
            @csrf

            <!-- Hidden Input for selected plan -->
            <input type="hidden" name="plan" id="selectedPlan" required>

            <div class="row row-cols-1 row-cols-md-3 mb-5 text-center">
                <!-- Basic Plan -->
                <div class="col">
                    <div class="card mb-4 rounded-3 shadow-sm bg-dark border-secondary h-100 plan-card"
                        onclick="selectPlan('basic', this)">
                        <div class="card-header py-3 border-secondary">
                            <h4 class="my-0 fw-normal text-white">Básico</h4>
                        </div>
                        <div class="card-body">
                            <h1 class="card-title pricing-card-title text-white">€9<small
                                    class="text-white-50 fw-light">/mes</small></h1>
                            <ul class="list-unstyled mt-3 mb-4 text-white-50">
                                <li>1 Dispositivo</li>
                                <li>Calidad HD</li>
                                <li>Sin publicidad</li>
                                <li>Acceso ilimitado</li>
                            </ul>
                            <div class="selection-indicator text-secondary">
                                <i class="far fa-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Standard Plan -->
                <div class="col">
                    <div class="card mb-4 rounded-3 shadow-sm bg-dark border-secondary h-100 plan-card"
                        onclick="selectPlan('standard', this)">
                        <div class="card-header py-3 border-secondary">
                            <h4 class="my-0 fw-normal text-white">Estándar</h4>
                        </div>
                        <div class="card-body">
                            <h1 class="card-title pricing-card-title text-white">€14<small
                                    class="text-white-50 fw-light">/mes</small></h1>
                            <ul class="list-unstyled mt-3 mb-4 text-white-50">
                                <li>2 Dispositivos</li>
                                <li>Calidad Full HD</li>
                                <li>Sin publicidad</li>
                                <li>Descargas offline</li>
                            </ul>
                            <div class="selection-indicator text-secondary">
                                <i class="far fa-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Premium Plan -->
                <div class="col">
                    <div class="card mb-4 rounded-3 shadow-sm bg-dark border-secondary h-100 plan-card"
                        onclick="selectPlan('premium', this)">
                        <div class="card-header py-3 border-secondary">
                            <h4 class="my-0 fw-normal text-white">Premium</h4>
                        </div>
                        <div class="card-body">
                            <h1 class="card-title pricing-card-title text-white">€19<small
                                    class="text-white-50 fw-light">/mes</small></h1>
                            <ul class="list-unstyled mt-3 mb-4 text-white-50">
                                <li>4 Dispositivos</li>
                                <li>Calidad 4K HDR</li>
                                <li>Audio Dolby Atmos</li>
                                <li>Descargas ilimitadas</li>
                            </ul>
                            <div class="selection-indicator text-secondary">
                                <i class="far fa-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-5 border-secondary">

            <div class="row justify-content-center">
                <div class="col-md-8">
                    <h3 class="mb-4">Método de Pago</h3>
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="bg-dark p-4 rounded border border-secondary">
                        <div class="mb-3">
                            <label for="cardName" class="form-label text-white">Titular de la tarjeta</label>
                            <input type="text" class="form-control bg-dark text-white border-secondary" id="cardName"
                                name="card_name" placeholder="Nombre como aparece en la tarjeta" required>
                        </div>
                        <div class="mb-3">
                            <label for="cardNumber" class="form-label text-white">Número de tarjeta</label>
                            <input type="text" class="form-control bg-dark text-white border-secondary" id="cardNumber"
                                name="card_number" placeholder="0000 0000 0000 0000" maxlength="19" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="expiration" class="form-label text-white">Fecha de expiración</label>
                                <input type="text" class="form-control bg-dark text-white border-secondary" id="expiration"
                                    name="card_expiration" placeholder="MM/YY" maxlength="5" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="cvv" class="form-label text-white">CVV</label>
                                <input type="text" class="form-control bg-dark text-white border-secondary" id="cvv"
                                    name="card_cvv" placeholder="123" maxlength="3" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success w-100 btn-lg mt-3" id="payButton" disabled>Seleccionar
                            un Plan</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

@endsection