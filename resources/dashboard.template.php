<?php require __DIR__ . '/partials/header.php'; ?>

<div class="container mx-auto px-4 mt-10 max-w-7xl">
    <h1 class="text-4xl font-bold mb-2">Dashboard de Estadísticas</h1>
    <hr class="mb-8 border-gray-300">
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Tarjeta 1: Total de Links -->
        <div class="bg-blue-500 text-white rounded-lg shadow-lg overflow-hidden">
            <div class="bg-blue-600 px-4 py-3 font-semibold">
                Total de Links
            </div>
            <div class="px-4 py-6">
                <h5 class="text-5xl font-bold mb-2">
                    <?php echo $stats['total_links']; ?>
                </h5>
                <p class="text-blue-100">Links registrados en el sistema.</p>
            </div>
        </div>
        
        <!-- Tarjeta 2: Total de Usuarios -->
        <div class="bg-green-500 text-white rounded-lg shadow-lg overflow-hidden">
            <div class="bg-green-600 px-4 py-3 font-semibold">
                Total de Usuarios
            </div>
            <div class="px-4 py-6">
                <h5 class="text-5xl font-bold mb-2">
                    <?php echo $stats['total_users']; ?>
                </h5>
                <p class="text-green-100">Usuarios registrados en la plataforma.</p>
            </div>
        </div>
        
        <!-- Tarjeta 3: Último Usuario -->
        <div class="bg-gray-100 text-gray-800 rounded-lg shadow-lg overflow-hidden">
            <div class="bg-gray-200 px-4 py-3 font-semibold">
                Último Usuario Registrado
            </div>
            <div class="px-4 py-6">
                <h5 class="text-2xl font-bold mb-2 break-words">
                    <?php echo htmlspecialchars($stats['last_user_email']); ?>
                </h5>
                <p class="text-gray-600">Email del usuario más reciente.</p>
            </div>
        </div>
        
    </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>