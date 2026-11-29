{{-- Dark strip under the site header: makes it obvious you are editing, not browsing. --}}
<div class="admin-bar">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">
        <nav class="admin-tabs" aria-label="Administración">
            <a href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>Resumen</a>
            <a href="{{ route('admin.posts.index') }}" @if(request()->routeIs('admin.posts.*')) aria-current="page" @endif>Entradas</a>
            <a href="{{ route('admin.users.index') }}" @if(request()->routeIs('admin.users.*')) aria-current="page" @endif>Usuarios</a>
        </nav>
        @unless(request()->routeIs('admin.posts.create'))
            <a href="{{ route('admin.posts.create') }}" class="btn btn-caption btn-sm">Nueva entrada</a>
        @endunless
    </div>
</div>
