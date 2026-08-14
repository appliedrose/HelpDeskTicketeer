<x-guest2-layout>
    <div class="py-20">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 text-center">

            <h1 class="text-6xl sm:text-7xl font-extrabold text-gray-900 dark:text-gray-100 mb-6">
                Bienvenue
            </h1>

            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-gray-100 mb-4">
                Votre espace d'assistance informatique
            </h2>

            <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto mb-10">
                Créez une demande d'assistance, signalez un incident et suivez l'avancement de vos tickets en toute simplicité.
            </p>
            @guest()
                <div class="flex justify-center gap-6 mb-24">
                    <a href="{{ route('register') }}"
                    class="inline-block px-10 py-4 text-lg bg-gray-900 dark:bg-gray-100 text-white dark:text-gray-900 font-semibold rounded-lg hover:bg-gray-700 dark:hover:bg-gray-300 transition">
                        Get Started
                    </a>
                    <a href="{{ route('login') }}"
                    class="inline-block px-10 py-4 text-lg border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-semibold rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                        Log In
                    </a>
                </div>
            @endguest
                

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-10 text-left">
                <div class="p-8 bg-white dark:bg-gray-800 shadow-sm rounded-lg">
                    <h3 class="font-semibold text-lg mb-2 text-gray-900 dark:text-gray-100">Etape 1</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">
                        Vous créez un ticket et donner les détails du problème rencontré
                    </p>
                </div>
                <div class="p-8 bg-white dark:bg-gray-800 shadow-sm rounded-lg">
                    <h3 class="font-semibold text-lg mb-2 text-gray-900 dark:text-gray-100">Etape 2</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">
                        Un technicien professionel écoute vos soucis et essaie de résoudre vos problèmes. <br>
                        Vous communiquez.
                    </p>
                </div>
                <div class="p-8 bg-white dark:bg-gray-800 shadow-sm rounded-lg">
                    <h3 class="font-semibold text-lg mb-2 text-gray-900 dark:text-gray-100">Etape 3</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">
                        Vos problèmes disparaissent et le bon fonctionnement de notre compagnie résume!
                    </p>
                </div>
            </div>

        </div>
    </div>
</x-guest2-layout>