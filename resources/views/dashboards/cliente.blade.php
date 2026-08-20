<div class="max-w-4xl mx-auto mt-10 p-6 bg-white rounded-lg shadow-md">
    
    <div class="flex justify-between items-center mb-8 pb-4 border-b">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                ¡Hola, {{ auth()->user()->nombre }} {{ auth()->user()->apellido }}! 🛠️
            </h1>
            <p class="text-gray-600 mt-2">Panel de administración</p>
        </div>
        
        <form method="GET" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
                Cerrar Sesión
            </button>
        </form>
    </div>

    <div class="bg-indigo-50 p-6 rounded-lg border border-indigo-200">
        <h2 class="text-xl font-semibold text-indigo-900 mb-4">Gestión del Sistema</h2>
        <p class="text-gray-700">Desde aquí puedes gestionar usuarios, barberos y configuraciones...</p>
    </div>

</div>
