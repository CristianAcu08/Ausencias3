<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Control de Ausencias')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo_colegio.jpg') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @vite(['resources/css/estilo.css', 'resources/js/app.js'])
</head>
<body>
    @hasSection('auth-layout')
        @yield('content')
    @else
        <div class="app-container" style="display: flex;">
            <!-- Sidebar Backdrop Overlay for Mobile -->
            <div class="sidebar-overlay" id="sidebarOverlay"></div>

            <!-- Sidebar -->
            <aside class="sidebar" id="appSidebar">
                <!-- Close Button for Mobile Sidebar -->
                <button type="button" class="btn-close-sidebar" id="btnCloseSidebar" aria-label="Cerrar menú">&times;</button>
                <div class="sidebar-header" style="display: flex; flex-direction: column; align-items: center; text-align: center; gap: 0.75rem; padding: 2rem 1rem;">
                    <img src="{{ asset('images/logo_colegio.jpg') }}" alt="Logo Colegial" style="width: 160px; height: auto; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.25); margin-bottom: 0.5rem; flex-shrink: 0;">
                    <div class="sidebar-title" style="display: flex; flex-direction: column; align-items: center;">
                        <h2 style="font-size: 1.25rem; font-weight: 700; color: white; line-height: 1.2; margin: 0;" title="Liceo Nicolás">Liceo Nicolás</h2>
                        <span style="font-size: 0.85rem; color: var(--sidebar-text); line-height: 1.2; margin-top: 0.2rem;" title="Aguilar Murillo">Aguilar Murillo</span>
                    </div>
                </div>

                <nav class="sidebar-nav">
                    @auth
                        {{-- Administrador (id_rol = 1) u Orientador (id_rol = 3) ven el Dashboard --}}
                        @if(Auth::user()->id_rol == 1 || Auth::user()->id_rol == 3)
                            <a href="{{ route('dashboard') }}" class="nav-item {{ Route::is('dashboard') ? 'active' : '' }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
                                Dashboard
                            </a>
                        @endif

                        {{-- Solo Administrador (id_rol = 1) ve Estudiantes, Profesores, Secciones, Asignaciones, Usuarios --}}
                        @if(Auth::user()->id_rol == 1)
                            <a href="{{ route('estudiantes.index') }}" class="nav-item {{ Route::is('estudiantes.index') ? 'active' : '' }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                Estudiantes
                            </a>

                            <a href="{{ route('profesores.index') }}" class="nav-item {{ Route::is('profesores.index') ? 'active' : '' }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                Profesores
                            </a>

                            <a href="{{ route('secciones.index') }}" class="nav-item {{ Route::is('secciones.index') ? 'active' : '' }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                                Secciones
                            </a>

                            <a href="{{ route('materias.index') }}" class="nav-item {{ Route::is('materias.index') ? 'active' : '' }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/><path d="M6 6h10M6 10h10"/></svg>
                                Materias
                            </a>

                            <a href="{{ route('asignaciones.index') }}" class="nav-item {{ Route::is('asignaciones.index') ? 'active' : '' }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/></svg>
                                Asignaciones
                            </a>

                            <a href="{{ route('periodos.index') }}" class="nav-item {{ Route::is('periodos.index') ? 'active' : '' }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                Años Lectivos
                            </a>

                            <a href="{{ route('usuarios.index') }}" class="nav-item {{ Route::is('usuarios.index') ? 'active' : '' }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                Usuarios
                            </a>
                        @endif

                        {{-- Solo Profesor (id_rol = 2) ve el apartado de Asistencia (Secciones) --}}
                        @if(Auth::user()->id_rol == 2)
                            <a href="{{ route('asistencia.secciones') }}" class="nav-item {{ Route::is('asistencia.secciones') || Route::is('asistencia.control') ? 'active' : '' }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                Secciones
                            </a>
                        @endif

                        {{-- Administrador (id_rol = 1) u Orientador (id_rol = 3) ven Reportes --}}
                        @if(Auth::user()->id_rol == 1 || Auth::user()->id_rol == 3)
                            <a href="{{ route('reportes.index') }}" class="nav-item {{ Route::is('reportes.index') ? 'active' : '' }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                                Reportes
                            </a>
                        @endif
                    @endauth
                </nav>

                <div class="sidebar-footer">
                    @auth
                    <div class="profile-card">
                        <div class="profile-avatar">
                            {{ strtoupper(substr(Auth::user()->nombre ?? Auth::user()->nombre_usuario, 0, 2)) }}
                        </div>
                        <div class="profile-info">
                            <div class="profile-name">{{ Auth::user()->nombre ?? Auth::user()->nombre_usuario }}</div>
                            <div class="profile-role">{{ Auth::user()->rol->nombre_rol ?? 'Usuario' }}</div>
                        </div>
                        <form action="{{ route('logout') }}" method="POST" style="margin: 0; display: inline;">
                            @csrf
                            <button type="submit" class="btn-logout" title="Cerrar Sesión">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            </button>
                        </form>
                    </div>
                    @endauth
                </div>
            </aside>

            <!-- Main Content Area -->
            <main class="main-content">
                <header class="topbar">
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <button type="button" class="btn-hamburger" id="btnHamburger" aria-label="Abrir menú">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                        </button>
                        <div class="page-title">
                            <h1>@yield('page-title')</h1>
                        </div>
                    </div>
                    <div class="topbar-actions">
                        @yield('topbar-actions')
                    </div>
                </header>

                <div class="view-container">
                    @yield('content')
                </div>
            </main>
        </div>
    @endif
    <!-- SweetAlert2 Global Styling & Flash Messages -->
    <style>
        .swal2-popup {
            font-family: var(--font-heading), var(--font-body), sans-serif !important;
            border-radius: var(--border-radius-lg) !important;
            box-shadow: var(--shadow-main) !important;
        }
    </style>

    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: '¡Completado!',
                    text: {!! json_encode(session('success')) !!},
                    confirmButtonColor: 'var(--accent-primary)',
                    timer: 3500,
                    timerProgressBar: true
                });
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: {!! json_encode(session('error')) !!},
                    confirmButtonColor: 'var(--accent-primary)'
                });
            });
        </script>
    @endif

    @if(session('status'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'info',
                    title: 'Información',
                    text: {!! json_encode(session('status')) !!},
                    confirmButtonColor: 'var(--accent-primary)'
                });
            });
        </script>
    @endif

    @if($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                let errorHtml = '<ul style="text-align: left; margin: 0; padding-left: 1.5rem; font-size: 0.95rem; line-height: 1.5;">';
                @foreach($errors->all() as $error)
                    errorHtml += '<li>' + {!! json_encode($error) !!} + '</li>';
                @endforeach
                errorHtml += '</ul>';

                Swal.fire({
                    icon: 'warning',
                    title: 'Verifique los datos',
                    html: errorHtml,
                    confirmButtonColor: 'var(--accent-primary)'
                });
            });
        </script>
    @endif
</body>
</html>
