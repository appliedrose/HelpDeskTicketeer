<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>
<body>
    <h1>Formulaire</h1>
    <form action="{{ url('/formsubmitted') }}" method="post">
    @csrf
        <div class="space-y-12">
            <div class="border-b border-gray-900/10 pb-12">
                <div class="mt-10 space-y-10">
                    <fieldset>
                        <div class="mt-6 space-y-6">
                            <label for="fullname">Nom:</label>
                            <input type="text" name="fullname" id="fullname" placeholder="Nom & Prénom" required
                            class="block text-sm/6 font-medium text-gray-900">

                            <label for="number">Numéro Téléphone:</label><br>
                            <input type="text" name="number" id="number" placeholder="numéro" required
                            class="block text-sm/6 font-medium text-gray-900">

                            <label for="email">Email:</label><br>
                            <input type="text" name="email" id="email" placeholder="email@cpg.tn"
                            class="block  font-medium text-gray-900">

                            <br> Type de probleme: <br>
                            <div class="flex items-center gap-x-3">
                                <input type="radio" name="ticktype" id="technical" value="technical"
                                class="relative size-4 appearance-none rounded-full border border-gray-300 bg-white before:absolute before:inset-1 before:rounded-full before:bg-white not-checked:before:hidden checked:border-indigo-600 checked:bg-indigo-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 disabled:border-gray-300 disabled:bg-gray-100 disabled:before:bg-gray-400 forced-colors:appearance-auto forced-colors:before:hidden">
                                <label for="technical" class="block text-sm/6 font-medium text-gray-900">Technique</label>
                            </div>
                            
                            <div class="flex items-center gap-x-3">
                                <input type="radio" name="ticktype" id="software" value="software"
                                class="relative size-4 appearance-none rounded-full border border-gray-300 bg-white before:absolute before:inset-1 before:rounded-full before:bg-white not-checked:before:hidden checked:border-indigo-600 checked:bg-indigo-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 disabled:border-gray-300 disabled:bg-gray-100 disabled:before:bg-gray-400 forced-colors:appearance-auto forced-colors:before:hidden">
                                <label for="software" class="block text-sm/6 font-medium text-gray-900">Logiciel</label>
                            </div>

                            <div class="flex items-center gap-x-3">
                                <input type="radio" name="ticktype" id="hardware" value="hardware"
                                class="relative size-4 appearance-none rounded-full border border-gray-300 bg-white before:absolute before:inset-1 before:rounded-full before:bg-white not-checked:before:hidden checked:border-indigo-600 checked:bg-indigo-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 disabled:border-gray-300 disabled:bg-gray-100 disabled:before:bg-gray-400 forced-colors:appearance-auto forced-colors:before:hidden">
                                <label for="hardware" class="block text-sm/6 font-medium text-gray-900">Physique</label>
                            </div>

                            <div class="flex items-center gap-x-3">
                                <button type="submit">Submit</button>
                            </div>
                        
                        </div>
                    </fieldset>
                </div>
            </div>
        </div>
    </form>
</body>
</html>