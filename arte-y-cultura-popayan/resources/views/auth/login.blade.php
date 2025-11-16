@extends('layouts.app')

@section('title', 'Iniciar Sesión - Arte y Cultura Popayán')

@section('content')
<div class="container">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>🔐 Iniciar Sesión</h1>
                <p>Accede a tu cuenta para gestionar eventos y productos</p>
            </div>
            
            <form class="auth-form">
                @csrf
                <div class="form-group">
                    <label for="email">📧 Correo electrónico</label>
                    <input type="email" id="email" name="email" required placeholder="tu@email.com">
                </div>
                
                <div class="form-group">
                    <label for="password">🔒 Contraseña</label>
                    <input type="password" id="password" name="password" required placeholder="••••••••">
                </div>
                
                <div class="form-options">
                    <label class="checkbox">
                        <input type="checkbox" name="remember">
                        <span>Recordar sesión</span>
                    </label>
                    <a href="#" class="forgot-link">¿Olvidaste tu contraseña?</a>
                </div>
                
                <button type="submit" class="btn btn-primary btn-full">Ingresar</button>
            </form>
            
            <div class="auth-footer">
                <p>¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate aquí</a></p>
            </div>
        </div>
    </div>
</div>
@endsection