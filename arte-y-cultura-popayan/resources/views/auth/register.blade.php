@extends('layouts.app')

@section('title', 'Registrarse - Arte y Cultura Popayán')

@section('content')
<div class="container">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>👤 Crear Cuenta</h1>
                <p>Únete a nuestra comunidad cultural</p>
            </div>
            
            <form class="auth-form">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">👤 Nombre completo</label>
                        <input type="text" id="name" name="name" required placeholder="Tu nombre completo">
                    </div>
                    <div class="form-group">
                        <label for="username">@ Nombre de usuario</label>
                        <input type="text" id="username" name="username" required placeholder="usuario">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">📧 Correo electrónico</label>
                    <input type="email" id="email" name="email" required placeholder="tu@email.com">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="password">🔒 Contraseña</label>
                        <input type="password" id="password" name="password" required placeholder="••••••••">
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">🔒 Confirmar contraseña</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="••••••••">
                    </div>
                </div>
                
                <div class="form-options">
                    <label class="checkbox">
                        <input type="checkbox" name="terms" required>
                        <span>Acepto los <a href="{{ route('terms') }}">términos</a> y <a href="{{ route('privacy') }}">privacidad</a></span>
                    </label>
                </div>
                
                <button type="submit" class="btn btn-primary btn-full">Crear Cuenta</button>
            </form>
            
            <div class="auth-footer">
                <p>¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión aquí</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
